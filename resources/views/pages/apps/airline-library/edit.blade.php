<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">

    @section('title')
        Edit Airline Document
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
        </style>
        <link
            href="https://demos.codexworld.com/multi-select-dropdown-list-with-checkbox-jquery/js/multiselect/jquery.multiselect.css"
            rel="stylesheet" />
    @endpush
    <div class=" d-flex align-items-start mb-3">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="{{ url('/airline-library-index/' . $airline->airline_id) }}"
                        aria-current="page">Library</a></li>
                <li><a href="#" class="w-225px pe-0"> Edit Airline Document</a></li>
            </ul>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8 col-sm-6 d-flex mt-6">
                <label class="w-125px">Location</label>
                @php
                    $selected_locations = $library->libraryLocations->pluck('location_id')->toArray();
                @endphp
                <div class="input-group w-200px ms-5">
                    {{-- <select name="locations[]" multiple id="locations" class="multiselect w-100 rounded">
                        @foreach ($locations as $location)
                            <option {{in_array($location->id, $selected_locations)?"selected":""}} value="{{ $location->id }}"><span class=" mb-0 w-35px">{{ $location->iata_code }} </span> | <span class=" mb-0 w-30px ms-2">  {{ $location->icao_code }}</span></option>

                        @endforeach
                    </select> --}}
                    <select class="input rounded w-100" id="locations" name="locations[]" data-close-on-select="false"
                        data-placeholder="Select" data-allow-clear="true" multiple="multiple">
                        <option value="select-all">Select All</option>
                        @foreach ($locations as $codes)
                            <option value="{{ $codes->id }}" data-icao="{{ $codes->icao_code }}"
                                data-iata="{{ $codes->iata_code }}"
                                {{ in_array($codes->id, $selected_locations ?? []) ? 'selected' : '' }}>
                                {{ $codes->iata_code }} | {{ $codes->icao_code }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 d-flex ps-0 justify-content-end">
                <button onclick="library_save()"
                    class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save
                    Changes<i class="fa-save fa-solid"></i></button>
            </div>
        </div>

        <div class="col-lg-8 col-sm-6 d-flex mt-6" id="nameDiv">
            <label class="w-175px">Name</label>
            <div class="input-group">
                <input type="text" name="text" autocomplete="off" class="input rounded w-200px"
                    value="{{ $library->name ?? '' }}" id="name">
            </div>
        </div>

        <div class="col-lg-8 col-sm-6 d-flex mt-6">
            <label class=" w-175px">Abbr</label>
            <div class="input-group">
                <input type="text" name="text" autocomplete="off" class="input rounded w-200px"
                    value="{{ $library->abbr ?? '' }}" id="abbr">
            </div>

        </div>
        <div class="col-lg-8 col-sm-6 d-flex mt-6">
            <label class=" w-450px">Folder</label>
            <div class="input-group me-6">
                <select type="text" class="input rounded w-200px" data-control="select2" id="folder_id"
                    name="folder_id">
                    <option value="" selected>Select Folder</option>
                    @foreach ($folders as $folder)
                        @if ($folder->parent_id === null)
                            <option {{ $library->folder_id == $folder->id ? 'selected' : '' }}
                                value="{{ $folder->id }}">{{ $folder->name }}</option>
                            @foreach ($folder->subfolders as $subfolder)
                                <option {{ $library->folder_id == $subfolder->id ? 'selected' : '' }}
                                    value="{{ $subfolder->id }}">-- {{ $subfolder->name }}</option>

                                @foreach ($subfolder->subfolders as $subsubfolder)
                                    <option {{ $library->folder_id == $subsubfolder->id ? 'selected' : '' }}
                                        value="{{ $subsubfolder->id }}">---{{ $subsubfolder->name }}</option>
                                @endforeach
                            @endforeach
                        @endif
                    @endforeach
                </select>
            </div>
            <label class=" w-350px">New Folder</label>
            <div class="input-group">
                <input type="text" name="text" autocomplete="off" class="input rounded w-200px" value=""
                    id="new_folder">
            </div>
        </div>
        <div class="col-lg-8 col-sm-6 d-flex mt-6">
            <label class=" w-175px">Type</label>
            <div class="input-group">
                <input type="text" name="text" autocomplete="off" class="input rounded w-200px"
                    value="{{ $library->type ?? '' }}" id="type">
            </div>

        </div>

        <div class="col-lg-8 col-sm-6 d-flex mt-6">
            <label class=" w-175px">Issue Date</label>
            <div class="input-group">
                <input type="text" name="text" autocomplete="off" class="input rounded w-200px datepicker"
                    value="{{ $library->issue_date ?? '' }}" id="issue_date">
            </div>

        </div>

        <div class="col-lg-8 col-sm-6 d-flex mt-6">
            <label class=" w-175px">Effective Date</label>
            <div class="input-group">
                <input type="text" name="text" autocomplete="off" class="input rounded w-200px datepicker"
                    value="{{ $library->effective_date ?? '' }}" id="effective_date">
            </div>

        </div>
        <div class="col-lg-8 col-sm-6 d-flex mt-6">
            <label class=" w-125px">Read & Sign</label>
            <div class="input-group ms-6 w-25px">
                <input type="checkbox" id="toggleInputButton" name="text" value="1" autocomplete="off"
                    class="input rounded w-20px h-20px" {{ $library->readAndSign->isNotEmpty() ? 'checked' : '' }}>
            </div>
        </div>
        <div class="col-lg-8 col-sm-6 d-flex mt-6">
            <label class=" w-175px">Edition No</label>
            <div class="input-group ">
                <input type="text" name="text" autocomplete="off" class="input rounded w-200px"
                    value="{{ $library->edition_no ?? '' }}" id="edition">
            </div>

        </div>

        <div class="col-lg-8 col-sm-6 d-flex mt-6">
            <label class=" w-175px">Details / Notes</label>
            <div class="input-group">
                <textarea name="text" autocomplete="off" class="input rounded w-200px" id="details">{{ $library->details ?? '' }}</textarea>
            </div>


        </div>
        <input type="hidden" id="assigned_by"
            value="{{ $library->readAndSign->first()->assigned_by ?? Auth::user()->id }}">



    </div>
    </div>
    <!-- Modal content -->
    <div class="modal fade" id="readAndsignModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-content">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Assign Document
                        </h5>
                        <button type="button"
                            class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                            data-bs-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body pt-3 pb-0">
                        <form id="assignForm">
                            <div class="row">
                                <input type="hidden" id="airline_id" value="{{ $airline->airline_id }}">
                                <div class="col-12 d-flex mt-3">
                                    <label class="w-150px" for="departmentSelect">Department</label>
                                    <select class="input rounded" id="departmentSelect" multiple
                                        data-close-on-select="false" data-placeholder="Select Departments"
                                        data-allow-clear="true">
                                        <option value="select-all">Select All</option>
                                        @foreach ($departments as $department)
                                            <option value="{{ $department->id }}"
                                                {{ isset($library->department_id) && in_array($department->id, json_decode($library->department_id, true)) ? 'selected' : '' }}>
                                                {{ $department->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12 d-flex mt-7">
                                    <label class="w-150px" for="positionSelect">Position</label>
                                    <select class="input rounded" id="positionSelect"
                                        data-placeholder="Select Position" data-close-on-select="false"
                                        data-allow-clear="true" multiple="multiple">
                                        <option value="select-all">Select All</option>
                                        @php
                                            $departmentsIds =
                                                $library->department_id != null
                                                    ? json_decode($library->department_id)
                                                    : [];
                                            $filteredPositions = $positions
                                                ->whereIn('department_id', $departmentsIds)
                                                ->get();
                                        @endphp
                                        @foreach ($filteredPositions as $position)
                                            <option value="{{ $position->id }}"
                                                {{ isset($library->position_id) && in_array($position->id, json_decode($library->position_id, true)) ? 'selected' : '' }}>
                                                {{ $position->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12 d-flex mt-7">
                                    <label class="w-150px" for="employeeSelect">Employee</label>
                                    <select class="input rounded" data-placeholder="Select Employee"
                                        data-close-on-select="false" data-allow-clear="true" id="employeeSelect"
                                        multiple="multiple">
                                        <option value="select-all">Select All</option>
                                        @php
                                            $positionIds =
                                                $library->position_id != null ? json_decode($library->position_id) : [];

                                            // Agar position IDs hain toh filter karo, warna sab dikhao
                                            $employeesToShow = !empty($positionIds)
                                                ? $employees->whereIn('designation_id', $positionIds)->get()
                                                : $employees->get();
                                        @endphp

                                        @foreach ($employeesToShow as $employee)
                                            <option value="{{ $employee->id }}"
                                                {{ isset($library->readAndSign) && $library->readAndSign->pluck('employee_id')->contains($employee->id) ? 'selected' : '' }}>
                                                {{ $employee->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 d-flex mt-7 mb-5">
                                <label class="w-150px" for="timeLimit">Sign By</label>

                                <input class="input rounded target-time-limit" id="timeLimit"
                                    value="{{ $library->readAndSign->first()->time_limit ?? '' }}">
                            </div>
                            <div class="col-12 d-flex mt-7">
                                <label for="document"class="w-150px">Attachment</label>
                                <input type="file" class="input rounded" id="document" name="document">
                                {{--                                <input type="datetime-local" class="input rounded target-time-limit" id="timeLimit"> --}}
                            </div>
                            <div class="modal-footer py-4 px-0">
                                <button type="submit" class="submitButton me-0">Assign</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @push('scripts')
        <script
            src="https://demos.codexworld.com/multi-select-dropdown-list-with-checkbox-jquery/js/multiselect/jquery.multiselect.js">
        </script>
        <script>
            $('#abbr').on('input', function() {
                $(this).val($(this).val().toUpperCase());
            });
        </script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const checkbox = document.getElementById('toggleInputButton');

                const isChecked = checkbox.checked;
                const value = isChecked ? checkbox.value : 0;

                console.log('Checked:', isChecked);
                console.log('Value:', value);
            });
            $(document).ready(function() {

                $('#departmentSelect').select2({
                    dropdownAutoWidth: true,
                    dropdownParent: $('#readAndsignModal'),
                    closeOnSelect: false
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
            });
            $(document).ready(function() {

                $('#folder_id').select2({
                    placeholder: "Select Folder",
                });

                var selectAllCheckbox = document.getElementById('selectAll');
                var locationCheckboxes = document.querySelectorAll('.dropdown-item:not(#selectAll)');
                var locationInput = document.getElementById('location');
                var folderSelect = document.getElementById('folder_id');

                // Function to update the input field with selected locations
                function updateLocationInput() {
                    var selectedLocations = [];
                    locationCheckboxes.forEach(function(checkbox) {
                        if (checkbox.checked) {
                            var label = checkbox.nextElementSibling.textContent;
                            selectedLocations.push(label);
                        }
                    });
                    locationInput.value = selectedLocations.join(', ');
                }

                // Function to set the selected folder in the dropdown
                function updateFolderSelect() {
                    // Set the folder dropdown to the selected folder
                    var selectedFolderId = "{{ $library->folder_id ?? '' }}";
                    if (selectedFolderId) {
                        folderSelect.value = selectedFolderId;
                    }
                }

                // Initialize the input field with selected locations
                updateLocationInput();

                // Initialize the folder select with the selected folder
                updateFolderSelect();

                selectAllCheckbox.addEventListener('change', function() {
                    locationCheckboxes.forEach(function(checkbox) {
                        checkbox.checked = selectAllCheckbox.checked;
                    });
                    updateLocationInput(); // Update the input field when "Select All" is toggled
                });

                locationCheckboxes.forEach(function(checkbox) {
                    checkbox.addEventListener('change', function() {
                        if (!this.checked) {
                            selectAllCheckbox.checked = false;
                        } else {
                            var allChecked = true;
                            locationCheckboxes.forEach(function(locationCheckbox) {
                                if (!locationCheckbox.checked) {
                                    allChecked = false;
                                }
                            });
                            selectAllCheckbox.checked = allChecked;
                        }
                        updateLocationInput(); // Update the input field when any checkbox is toggled
                    });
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
                const selectedUser = $('#userSelect').val();
                const timeLimit = $('#timeLimit').val();
                const assignedBy = $('#assigned_by').val();

                var selectedLocations = $("#locations").val();

                // Outside modal fields
                var airline_id = $('#airline_id').val();
                var id = "{{ $library->id }}";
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
                    var employee_id = $('#employeeSelect').val(); // This returns an array
                    attachment = $('#document')[0].files[0];

                } else {
                    department_id = null;
                    position_id = null;
                    employee_id = null;
                    attachment = null;

                }
                console.log('The selected locations are', selectedLocations);

                // var data = {
                //     airline_id: airline_id,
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
                //     position_id: position_id,
                //     employee_id: employee_id,
                //     toggleInputButton: isChecked
                // };

                var formData = new FormData();


                formData.append('id', id);
                formData.append('airline_id', airline_id);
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
                    url: '{{ route('admin.store-airline-library') }}',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#readAndsignModal').modal('hide');

                            $('#flash-message-container').html(response.flasher);

                            window.location.href = "{{ url('/airline-library-index/' . $airline->airline_id) }}";
                        } else {
                            $('#readAndsignModal').modal('hide');
                            $('#flash-message-container').html(response.flasher);

                        }

                        // console.log(response);
                        // $('#readAndsignModal').modal('hide');
                        // Swal.fire({
                        //     icon: 'success',
                        //     title: response.message,
                        //     confirmButtonText: 'OK',
                        // }).then((result) => {
                        //     if (result.isConfirmed) {
                        //         window.location.href = response.redirect;
                        //     }
                        // });
                    },
                    error: function() {

                    },
                });
            }
        </script>
        <script>
            $(document).ready(function() {
                $('.multiselect').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true,
                    selectAll: true
                });

                // Initialize Select2 for multiple selections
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

                // When a department is selected, load the related positions
                $('#departmentSelect').change(function() {
                    let departmentId = $(this).val();
                    if (departmentId.length > 0) {
                        $.ajax({
                            url: '/positions-by-department', // Direct URL instead of route name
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

                // When positions are selected, load the related employees
                $('#positionSelect').change(function() {
                    let positionIds = $(this).val();
                    if (positionIds.length > 0) {
                        $.ajax({
                            url: '/employees-by-positions', // Direct URL instead of route name
                            method: 'GET',
                            data: {
                                position_ids: positionIds,
                                airportId: $('#locations').val(),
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
                    } else {

                        let employeeDropdown = $('#employeeSelect');
                        employeeDropdown.empty();
                    }
                });

                // Toggle the modal based on the checkbox state
                $('#toggleInputButton').change(function() {
                    if ($(this).is(":checked")) {
                        $('#readAndsignModal').modal('show');
                    } else {
                        $('#readAndsignModal').modal('hide');
                    }
                });

                // Handle form submission for assigning documents
                $('#assignForm').submit(function(e) {
                    e.preventDefault();
                    $('#readAndsignModal').modal('hide');
                    $('#addnewlibrarymodal').modal('show');
                });

                $('#timeLimit').datetimepicker({
                    format: 'Y-m-d H:i',
                    timepicker: true,
                    todayButton: true,
                });
            });

            function NumberSelected(element) {
                const $select = $(element);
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
            }
            setTimeout(function() {
                $('#locations').trigger('change');
                NumberSelected('#departmentSelect')
                NumberSelected('#positionSelect')
                NumberSelected('#employeeSelect')
            }, 1500);
        </script>
    @endpush
</x-default-layout>
