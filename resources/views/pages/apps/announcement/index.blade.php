<x-default-layout>
    @section('title')
        Announcement
    @endsection
    <style>
        /* Wrap text for Departments column (adjust nth-child index based on your column order) */
        #AnnouncementTable td:nth-child(5),
        #AnnouncementTable td:nth-child(6) {
            white-space: normal !important;
            word-break: break-word;
        }

        /* Optional: wrap headers too, if needed */
        #AnnouncementTable th:nth-child(5),
        #AnnouncementTable th:nth-child(6) {
            white-space: normal !important;
        }
    </style>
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
    <div class="add-button  col-11  col-lg-3 mt-2 text-md-start">
        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
            data-bs-target="#addNewAnnouncement">
            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
            Add New Announcement
        </button>
    </div>
    <div class="row mt-2">
        <div class="col ms-0 searchCol">
            {{-- <div class="d-flex align-items-center position-relative my-1">
                <input type="text" id="search-input" class="input rounded py-2 w-250px ps-4" placeholder="Search">
            </div> --}}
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
        <table class="table dataTable no-footer mt-4 tableStandard" id="AnnouncementTable">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Title</th>
                    <th class="text-center align-middle text-nowrap px-5">Announcement</th>
                    <th class="text-center align-middle text-nowrap px-5">Station</th>
                    <th class="text-center align-middle text-nowrap px-5">Department</th>
                    <th class="text-center align-middle text-nowrap px-5">Position</th>
                    <th class="text-center align-middle text-nowrap px-5">End Date</th>
                    <th class="text-center align-middle text-nowrap px-5">Action</th>
                </tr>
            </thead>
            <tbody>
                {{-- <tr>
                    <td>1</td>
                    <td>Holiday Notice</td>
                    <td>Office will be closed for Eid holidays</td>
                    <td>FRA</td>
                    <td>HR</td>
                    <td>HR Manager</td>
                    <td>2025-04-10</td>
                    <td>2025-04-14</td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="editBtn rounded-start w-45px h-20px">Edit</button>
                            <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                        </div>
                    </td>
                </tr> --}}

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
                                <label class="w-175px">Title</label>
                                <div class="input-group">
                                    <input required="" name="title" id="title" type="text"
                                        autocomplete="off" class="input rounded" value="">
                                    <span></span>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Announcement</label>
                                <div class="input-group">
                                    <textarea required="" name="announcement" id="announcement" type="text" autocomplete="off"
                                        class="input rounded" rows="2" value=""></textarea>
                                    <span></span>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Station</label>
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
                                <label class="w-175px">Department</label>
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
                                <label class="w-175px">Position</label>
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
                                <label class="w-175px">End date</label>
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


            // $('#station_id').select2({
            //     dropdownParent: $('#addNewAnnouncement'),
            // })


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
            $('#AnnouncementTable').DataTable({
                processing: true,
                serverSide: true,
                dom: "lfrtip",
                scrollX: true,
                autoWidth: true, // 🔥 helps with sizing

                ajax: '{{ route('announcement.getAnnouncementData') }}',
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
                        orderable: false,
                        searchable: false
                    }
                ]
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




        // $(document).ready(function() {

        //     $('#airport').select2({
        //         dropdownAutoWidth: true,
        //         templateResult: formatAirportOption,
        //         templateSelection: formatAirportSelection,
        //         closeOnSelect: false
        //     });

        //     function formatAirportOption(option) {
        //         if (!option.id) {
        //             return option.text;
        //         }
        //         if (option.text === "Select All") {
        //             return $('<div class="airport-option">Select All</div>');
        //         } else {
        //             return $(
        //                 '<div class="airport-option">' +
        //                 '<span class="airport-option-iata">' + (option.element.dataset.iata || ' ') +
        //                 '</span> | ' +
        //                 '<span class="airport-option-icao">' + option.element.dataset.icao + '</span>' +
        //                 '</div>'
        //             );
        //         }
        //     }


        //     function formatAirportSelection(option) {
        //         if (!option.id) {
        //             return option.text;
        //         }
        //         if (option.text === "Select All") {
        //             return "Select All";
        //         } else {
        //             return option.element.dataset.iata + ' | ' + option.element.dataset.icao; // Display ICAO | IATA
        //         }
        //     }


        //     $('#airport').on('select2:select', function(e) {
        //         const selectedValue = e.params.data.id;
        //         const $select = $(this);
        //         if (selectedValue === "select-all") {

        //             $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
        //                 true);
        //             $select.trigger('change');
        //             $select.select2("close");
        //         }
        //     });



        // });
    </script>
    {{-- <select class="input rounded h-25px" id="airport" name="airport_iata_code[]" data-close-on-select="false"
        data-placeholder="Select Airport" data-allow-clear="true" multiple="multiple">
        <option value="select-all">Select All</option>
        @foreach ($handling as $codes)
            <option value="{{ $codes->iata_code }}" data-icao="{{ $codes->icao_code }}"
                data-iata="{{ $codes->iata_code }}">
                {{ $codes->icao_code }} | {{ $codes->iata_code }}
            </option>
        @endforeach
    </select> --}}
</x-default-layout>
