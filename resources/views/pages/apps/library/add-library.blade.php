<x-default-layout>

    @section('title')
        Add Document
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!}
        <!-- Initial message rendering if available -->
    </div>
    @push('styles')
        <style>
            .input:focus~label,
            input:valid~label,
            select:valid~label,
            textarea:valid~label {
                transform: translateY(0%) scale(0.8);
            }

            div.ms-options-wrap {
                width: 200px !important;
            }

            .select2-results__option {
                font-size: 12px
            }

            .select2-container .select2-selection--single .select2-selection__rendered {
                margin-top: 2px !important;
                padding-left: 3px !important;
            }

            .ms-options-wrap {
                display: flex;
                justify-content: center
            }

            #tabreports .select2-container--bootstrap5 .select2-selection__clear {
                right: 1rem !important;
            }
        </style>
        <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
    @endpush

    <div class=" d-flex align-items-start mb-3">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="{{ url('/Library') }}" aria-current="page">Library</a></li>
                <li><a href="#" class="w-175px"> Add Document</a></li>
            </ul>
        </div>
    </div>
    <div class="container-fluid">
        <form id="assignForm" class="w-100">
            <div class="row">

                <div class="col-lg-8 col-sm-6 d-flex mt-6">
                    <label class="w-150px">Location</label>
                    <div class="input-group w-200px">
                        {{-- <select name="locations[]" multiple id="locations" class="multiselect w-100">
                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}"><span
                                        class=" mb-0 w-35px">{{ $location->iata_code }} </span> | <span
                                        class=" mb-0 w-30px ms-2"> {{ $location->icao_code }}</span></option>
                            @endforeach
                        </select> --}}
                        <select class="input rounded h-25px" id="locations" name="locations[]"
                            data-close-on-select="false" data-placeholder="Select" data-allow-clear="true"
                            multiple="multiple">
                            <option value="select-all">Select All</option>
                            @foreach ($locations as $codes)
                                <option value="{{ $codes->id }}" data-icao="{{ $codes->icao_code }}"
                                    data-iata="{{ $codes->iata_code }}">
                                    {{ $codes->iata_code }} | {{ $codes->icao_code }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-lg-4 col-sm-6 d-flex ps-0 justify-content-end">
                    <button onclick="library_save()"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center me-0">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>


                <div class="col-lg-8 col-sm-6 d-flex mt-6" id="nameDiv">
                    <label class="w-150px">Name</label>
                    <div class="input-group w-200px">
                        <input type="text" name="text" autocomplete="off" class="input rounded w-200px"
                            value="" id="name">
                    </div>
                </div>

                <div class="col-lg-8 col-sm-6 d-flex mt-6">
                    <label class=" w-150px">Abbr</label>
                    <div class="input-group w-200px">
                        <input type="text" name="text" autocomplete="off" class="input rounded w-200px"
                            value="" id="abbr">
                    </div>

                </div>
                <div class="col-sm-12 col-sm-6 d-flex mt-6">
                    <label class=" w-150px">Folder</label>
                    <div class="input-group me-6 w-200px">
                        <select type="text" class="input rounded w-200px" data-control="select2" id="folder_id"
                            name="folder_id">
                            <option value="" selected>Select Folder</option>
                            @foreach ($folders as $folder)
                                @if ($folder->parent_id === null)
                                    <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                                    @foreach ($folder->subfolders as $subfolder)
                                        <option value="{{ $subfolder->id }}">-- {{ $subfolder->name }}</option>

                                        @foreach ($subfolder->subfolders as $subsubfolder)
                                            <option value="{{ $subsubfolder->id }}">---{{ $subsubfolder->name }}
                                            </option>
                                        @endforeach
                                    @endforeach
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <label class=" w-150px">New Folder</label>
                    <div class="input-group w-200px">
                        <input type="text" name="text" autocomplete="off" class="input rounded w-200px"
                            value="" id="new_folder">
                    </div>
                </div>

                <div class="col-lg-8 col-sm-6 d-flex mt-6">
                    <label class=" w-150px">Type</label>
                    <div class="input-group w-200px">
                        <input type="text" name="text" autocomplete="off" class="input rounded w-200px"
                            value="" id="type">
                    </div>

                </div>

                <div class="col-lg-8 col-sm-6 d-flex mt-6">
                    <label class=" w-150px">Issue Date</label>
                    <div class="input-group w-200px">
                        <input type="text" name="text" autocomplete="off" class="input rounded w-200px datepicker"
                            value="" id="issue_date">
                    </div>

                </div>

                <div class="col-lg-8 col-sm-6 d-flex mt-6">
                    <label class=" w-150px">Effective Date</label>
                    <div class="input-group w-200px">
                        <input type="text" name="text" autocomplete="off" class="input rounded w-200px datepicker"
                            value="" id="effective_date">
                    </div>

                </div>
                <div class="col-lg-8 col-sm-6 d-flex mt-6">
                    <label class=" w-150px">Read & Sign</label>
                    <div class="input-group ms-1 w-25px">
                        <input type="checkbox" id="toggleInputButton" name="text" autocomplete="off"
                            class="input rounded w-20px h-20px" value="">
                    </div>

                </div>
                <div class="col-lg-8 col-sm-6 d-flex mt-6">
                    <label class=" w-150px">Edition No</label>
                    <div class="input-group w-200px">
                        <input type="text" name="text" autocomplete="off" class="input rounded w-200px"
                            value="" id="edition">
                    </div>

                </div>

                <div class="col-lg-8 col-sm-6 d-flex mt-6">
                    <label class=" w-150px">Details / Notes</label>
                    <div class="input-group w-200px">
                        <textarea name="text" autocomplete="off" class="input rounded w-200px" id="details"></textarea>
                    </div>

                </div>
                <input type="hidden" id="assigned_by" value="{{ Auth::user()->id }}">

            </div>

            <div class="modal fade" id="readAndsignModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header darkbluebg text-white px-2 py-0">
                            <h5 class="modal-title fs-6 text-white fw-bold">
                                <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}"
                                    height="35px">
                                Assign Document
                            </h5>
                            <button type="button"
                                class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                                data-bs-dismiss="modal" aria-label="Close">
                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body pt-2">


                            <div class="col-12 d-flex mt-3">
                                <label class="w-150px" for="departmentSelect">Department</label>
                                <select class="input rounded h-25px" id="departmentSelect" name="departmentSelect[]"
                                    data-close-on-select="false" data-placeholder="Select Departments"
                                    data-allow-clear="true" multiple="multiple">
                                    {{-- <select class="input rounded" id="departmentSelect"> --}}
                                    <option value="select-all">Select All</option>
                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}">
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 d-flex mt-7">
                                <label class="w-150px" for="positionSelect">Position</label>
                                <select class="input rounded" id="positionSelect" data-placeholder="Select Position"
                                    data-close-on-select="false" data-allow-clear="true" multiple="multiple">

                                </select>
                            </div>
                            <div class="col-12 d-flex mt-7">
                                <label class="w-150px" for="employeeSelect">Employee</label>
                                <select class="input rounded" id="employeeSelect" data-placeholder="Select Employee"
                                    data-close-on-select="false" data-allow-clear="true" multiple="multiple">
                                    <!-- Employees will be dynamically populated -->
                                </select>
                            </div>
                            <div class="col-12 d-flex mt-7">
                                <label for="timeLimit"class="w-150px">Sign By</label>
                                <input class="input rounded target-time-limit" id="timeLimit">
                                {{--                                <input type="datetime-local" class="input rounded target-time-limit" id="timeLimit"> --}}
                            </div>
                            <div class="col-12 d-flex mt-7">
                                <label for="document"class="w-150px">Attachment</label>
                                <input type="file" class="input rounded" id="document" name="document">
                                {{--                                <input type="datetime-local" class="input rounded target-time-limit" id="timeLimit"> --}}
                            </div>
                        </div>
                        <div class="modal-footer py-4">
                            <button type="submit" class="submitButton me-1">Assign</button>
                        </div>
                    </div>
                </div>
            </div>

        </form>

    </div>

    @push('scripts')
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>

        <script>
            $('#abbr').on('input', function() {
                $(this).val($(this).val().toUpperCase());
            });
            $(document).ready(function() {

                $('#locations').select2({
                    dropdownAutoWidth: true,
                    templateResult: formatAirportOption,
                    templateSelection: formatAirportSelection,
                    closeOnSelect: false
                });

                function formatAirportOption(option) {
                    if (!option.id) {
                        return option.text;
                    }
                    if (option.text === "Select All") {
                        return $('<div class="airport-option">Select All</div>');
                    } else {
                        return $(
                            '<div class="airport-option">' +
                            '<span class="airport-option-iata">' + (option.element.dataset.iata || ' ') +
                            '</span> | ' +
                            '<span class="airport-option-icao">' + option.element.dataset.icao + '</span>' +
                            '</div>'
                        );
                    }
                }


                function formatAirportSelection(option) {
                    if (!option.id) {
                        return option.text;
                    }
                    if (option.text === "Select All") {
                        return "Select All";
                    } else {
                        return option.element.dataset.icao + ' | ' + option.element.dataset.iata; // Display ICAO | IATA
                    }
                }


                $('#locations').on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);
                    if (selectedValue === "select-all") {

                        $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                            true);
                        $select.trigger('change');
                        $select.select2("close");
                    }
                });

                $('#locations').on('change', function() {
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

                $('#departmentSelect').select2({
                    dropdownParent: $('#readAndsignModal'),
                    placeholder: 'Select Department'
                });
                $('#departmentSelect').on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);
                    if (selectedValue === "select-all") {

                        $select.find('option').not(':selected').not('[value="select-all"]')
                            .prop('selected',
                                true);
                        $select.trigger('change');
                        $select.select2("close");
                    }
                });

                $('#departmentSelect').on('change', function() {
                    const $select = $(this);
                    const allOptions = $select.find('option:not([value="select-all"])');
                    const selectedOptions = $select.find(
                        'option:not([value="select-all"]):selected').length;
                    const allSelected = selectedOptions === allOptions.length;
                    console.log(selectedOptions);

                    if (allSelected) {
                        $select.find('option[value="select-all"]').prop('selected', true)
                            .text("Select All");
                    } else {
                        $select.find('option[value="select-all"]').prop('selected', false)
                            .text("Select All");
                    }

                    const anyOptionUnselected = allOptions.toArray().some(option => !option
                        .selected);

                    if (anyOptionUnselected) {
                        $select.find('option[value="select-all"]').prop('selected', false)
                            .text("Select All");
                    }

                    if (selectedOptions > 0) {
                        $select.next('span.select2').find('ul').html(
                            `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                        );
                    } else {
                        $select.next('span.select2').find('ul').html('');
                    }
                });

                $('#positionSelect').select2({
                    dropdownParent: $('#readAndsignModal'),
                    placeholder: 'Select Position'
                });

                $('#positionSelect').on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);
                    if (selectedValue === "select-all") {

                        $select.find('option').not(':selected').not('[value="select-all"]')
                            .prop('selected',
                                true);
                        $select.trigger('change');
                        $select.select2("close");
                    }
                });

                $('#positionSelect').on('change', function() {
                    const $select = $(this);
                    const allOptions = $select.find('option:not([value="select-all"])');
                    const selectedOptions = $select.find(
                        'option:not([value="select-all"]):selected').length;
                    const allSelected = selectedOptions === allOptions.length;
                    console.log(selectedOptions);

                    if (allSelected) {
                        $select.find('option[value="select-all"]').prop('selected', true)
                            .text("Select All");
                    } else {
                        $select.find('option[value="select-all"]').prop('selected', false)
                            .text("Select All");
                    }

                    const anyOptionUnselected = allOptions.toArray().some(option => !option
                        .selected);

                    if (anyOptionUnselected) {
                        $select.find('option[value="select-all"]').prop('selected', false)
                            .text("Select All");
                    }

                    if (selectedOptions > 0) {
                        $select.next('span.select2').find('ul').html(
                            `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                        );
                    } else {
                        $select.next('span.select2').find('ul').html('');
                    }
                });

                $('#employeeSelect').select2({
                    dropdownParent: $('#readAndsignModal'),
                    placeholder: 'Select Employee'
                });

                $('#employeeSelect').on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);
                    if (selectedValue === "select-all") {

                        $select.find('option').not(':selected').not('[value="select-all"]')
                            .prop('selected',
                                true);
                        $select.trigger('change');
                        $select.select2("close");
                    }
                });

                $('#employeeSelect').on('change', function() {
                    const $select = $(this);
                    const allOptions = $select.find('option:not([value="select-all"])');
                    const selectedOptions = $select.find(
                        'option:not([value="select-all"]):selected').length;
                    const allSelected = selectedOptions === allOptions.length;
                    console.log(selectedOptions);

                    if (allSelected) {
                        $select.find('option[value="select-all"]').prop('selected', true)
                            .text("Select All");
                    } else {
                        $select.find('option[value="select-all"]').prop('selected', false)
                            .text("Select All");
                    }

                    const anyOptionUnselected = allOptions.toArray().some(option => !option
                        .selected);

                    if (anyOptionUnselected) {
                        $select.find('option[value="select-all"]').prop('selected', false)
                            .text("Select All");
                    }

                    if (selectedOptions > 0) {
                        $select.next('span.select2').find('ul').html(
                            `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                        );
                    } else {
                        $select.next('span.select2').find('ul').html('');
                    }
                });
            });

            $('#toggleInputButton').change(function() {
                if ($(this).is(":checked")) {
                    $('#readAndsignModal').modal('show');
                } else {
                    $('#readAndsignModal').modal('hide');
                }
            });

            $('#assignForm').submit(function(e) {
                e.preventDefault();
                $('#readAndsignModal').modal('hide');
                $('#addnewlibrarymodal').modal('show');
            });

            function library_save() {
                const selectedUser = $('#employeeSelect').val();
                const timeLimit = $('#timeLimit').val();
                const assignedBy = $('#assigned_by').val();

                var selectedLocations = $("#locations").val();


                var id = $('#library_id').val();
                var name = $('#name').val();
                var abb = $('#abbr').val();
                var folder_id = $('#folder_id').val();
                var new_folder = $('#new_folder').val();
                var type = $('#type').val();
                var issue_date = $('#issue_date').val();
                var effective_date = $('#effective_date').val();
                var edition = $('#edition').val();
                var details = $('#details').val();
                var toggleInputButton = $('#toggleInputButton').val();
                var checkbox = document.getElementById('toggleInputButton');
                var isChecked = checkbox.checked;
                // var value = isChecked ? checkbox.value : 0;
                // Inside modal fields
                if (isChecked === true) {
                    var department_id = $('#departmentSelect').val();
                    var position_id = $('#positionSelect').val(); // This returns an array
                    var employee_id = $('#employeeSelect').val();
                    var attachment = $('#document')[0].files[0];
                } else {
                    department_id = null;
                    position_id = null;
                    employee_id = null;
                    attachment = null;
                }

                // Log the collected data
                // console.log({
                //     id: id,
                //     location: selectedLocations,
                //     name: name,
                //     abbr: abb,
                //     folder_id: folder_id,
                //     new_folder: new_folder,
                //     type: type,
                //     issue_date: issue_date,
                //     effective_date: effective_date,
                //     edition: edition,
                //     details: details,
                //     selectedUser: selectedUser,
                //     timeLimit: timeLimit,
                //     assigned_by: assignedBy,
                //     department_id: department_id,
                //     employee_id: employee_id,
                //     position_id: position_id
                // });

                // var data = {
                //     id: id,
                //     location: selectedLocations,
                //     name: name,
                //     abbr: abb,
                //     folder_id: folder_id,
                //     new_folder: new_folder,
                //     type: type,
                //     issue_date: issue_date,
                //     effective_date: effective_date,
                //     edition: edition,
                //     details: details,
                //     selectedUser: selectedUser,
                //     timeLimit: timeLimit,
                //     assigned_by: assignedBy,
                //     department_id: department_id,
                //     employee_id: employee_id,
                //     position_id: position_id,
                //     document: attachment,
                //     toggleInputButton: isChecked
                // };


                var formData = new FormData();

                if (id) {

                    formData.append('id', id);
                }
                formData.append('name', name);
                formData.append('abbr', abb);
                formData.append('folder_id', folder_id);
                formData.append('new_folder', new_folder);
                formData.append('type', type);
                formData.append('issue_date', issue_date);
                formData.append('effective_date', effective_date);
                formData.append('edition', edition);
                formData.append('details', details);
                formData.append('timeLimit', timeLimit);
                formData.append('assigned_by', assignedBy);
                formData.append('toggleInputButton', isChecked);

                if (Array.isArray(selectedLocations)) {
                    selectedLocations.forEach(loc => {
                        formData.append('location[]', loc);
                    });
                } else {
                    formData.append('location', selectedLocations);
                }

                if (Array.isArray(selectedUser)) {
                    selectedUser.forEach((user, index) => {
                        formData.append('selectedUser[]', user);
                    });
                } else {
                    formData.append('selectedUser', selectedUser);
                }

                if (Array.isArray(department_id)) {
                    department_id.forEach(id => {
                        formData.append('department_id[]', id);
                    });
                } else {
                    formData.append('department_id', department_id);
                }

                if (Array.isArray(employee_id)) {
                    employee_id.forEach(id => {
                        formData.append('employee_id[]', id);
                    });
                } else {
                    formData.append('employee_id', employee_id);
                }

                if (Array.isArray(position_id)) {
                    position_id.forEach(id => {
                        formData.append('position_id[]', id);
                    });
                } else {
                    formData.append('position_id', position_id);
                }

                if (attachment) {
                    formData.append('document', attachment);
                }



                $.ajax({
                    type: 'POST',
                    url: 'library/library_save',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#flash-message-container').html(response.flasher);
                            window.location.href = "{{ url('/Library') }}";
                        }

                        // // location.reload();
                        // console.log(response);
                        // $('#readAndsignModal').modal('hide');
                        // resetForm();
                        {{-- window.location.href = "{{ url('/Library') }}"; --}}
                    },
                    error: function() {
                        // Swal.fire({
                        //     icon: 'error',
                        //     title: 'Error occurred.',
                        //     confirmButtonText: 'OK',
                        // });
                    },
                });
            }
        </script>

        <script>
            $(document).ready(function() {
                $('#folder_id').select2({
                    placeholder: "Select Folder",
                });

                $(document).on('change', '#folder_id', function() {
                    var val = $(this).val();
                    if (val != "") {
                        $('#new_folder').removeAttr('required');
                    } else {
                        $('#new_folder').addAttr('required');
                    }
                });

                $('.multiselect').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true,
                    selectAll: true
                });
                // Fetch all departments on modal load
                // $.ajax({
                //     url: "{{ url('/library-departments') }}",
                //     method: 'GET',
                //     success: function(departments) {
                //         let departmentDropdown = $('#departmentSelect');
                //         departmentDropdown.empty();

                //         // Default option
                //         departmentDropdown.append('<option value="">Select Department</option>');

                //         // "Select All" option
                //         departmentDropdown.append('<option value="select-all">Select All</option>');

                //         // Add departments
                //         $.each(departments, function(key, department) {
                //             departmentDropdown.append('<option value="' + department.id + '">' +
                //                 department.name + '</option>');
                //         });

                //         // Initialize or reinitialize Select2
                //         departmentDropdown.select2({
                //             placeholder: 'Select Department'
                //         });
                //     }
                // });

                // Fetch positions when a department is selected
                $('#departmentSelect').change(function() {
                    let departmentId = $(this).val();
                    if (departmentId.length > 0) {
                        $.ajax({
                            url: '/positions-by-department',
                            method: 'GET',
                            data: {
                                department_id: departmentId
                            },
                            success: function(positions) {
                                let positionDropdown = $('#positionSelect');

                                positionDropdown.empty();

                                positionDropdown.append(
                                    '<option value="select-all">Select All</option>'
                                );

                                $.each(positions, function(key, position) {
                                    positionDropdown.append('<option value="' + position
                                        .id + '">' + position.name + '</option>');
                                });
                            }
                        });
                    } else {
                        let positionDropdown = $('#positionSelect');
                        positionDropdown.empty();

                        let employeeDropdown = $('#employeeSelect');
                        employeeDropdown.empty();
                    }
                });

                // Fetch employees when positions are selected
                $('#positionSelect').change(function() {
                    let positionIds = $(this).val(); // Get selected position IDs (array)
                    if (positionIds.length > 0) {
                        $.ajax({
                            url: '/employees-by-positions',
                            method: 'GET',
                            data: {
                                position_ids: positionIds,
                                airportId : $('#locations').val(),
                            },
                            success: function(employees) {
                                let employeeDropdown = $('#employeeSelect');
                                employeeDropdown.empty();

                                employeeDropdown.append(
                                    '<option value="select-all">Select All</option>'
                                );

                                $.each(employees, function(key, employee) {
                                    employeeDropdown.append('<option value="' + employee
                                        .id + '">' + employee.name + '</option>');
                                });
                            }
                        });
                    }
                    else {
                        
                        let employeeDropdown = $('#employeeSelect');
                        employeeDropdown.empty();
                    }
                });

                // Initialize Select2 for multiple position selection
                // $('#positionSelect').select2({
                //     width: '100%',
                //     multiple: true,
                //     placeholder: 'Select Positions'
                // });
                // $('#employeeSelect').select2({
                //     width: '100%',
                //     multiple: true,
                //     placeholder: 'Select Employees'
                // });

                $('#timeLimit').datetimepicker({
                    format: 'Y-m-d H:i',
                    timepicker: true,
                    todayButton: true,
                });
            });
        </script>
    @endpush
</x-default-layout>
