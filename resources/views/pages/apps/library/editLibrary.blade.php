<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">

    @section('title')
        Edit Library
    @endsection
    @push('styles')
        <style>
            .input:focus~label,
            input:valid~label,
            select:valid~label,
            textarea:valid~label {
                transform: translateY(0%) scale(0.8);
            }
            div.ms-options-wrap {
            width: 200px!important;
        }
        </style>
        <link href="https://demos.codexworld.com/multi-select-dropdown-list-with-checkbox-jquery/js/multiselect/jquery.multiselect.css" rel="stylesheet" />
    @endpush

    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-8 d-flex mt-4">
                <label class="w-175px">Location</label>
                @php
                    $selected_locations = $library->libraryLocations->pluck('location_id')->toArray();
                @endphp
                <div class="input-group">
                    <select name="locations[]" multiple id="locations" class="multiselect w-100">
                        @foreach ($locations as $location)
                        <option {{in_array($location->id, $selected_locations)?"selected":""}} value="{{ $location->id }}"><span class=" mb-0 w-35px">{{ $location->iata_code }} </span> | <span class=" mb-0 w-30px ms-2">  {{ $location->icao_code }}</span></option>
                           
                        @endforeach
                    </select>
                </div>
                {{-- <div class="dropdown w-100">
                    <input type="text" class="dropdown-toggle input rounded w-200px" id="location"
                        data-bs-toggle="dropdown" aria-expanded="false" placeholder="Select Location"
                        autocomplete="off">
                    <ul class="dropdown-menu" aria-labelledby="location">
                        <li class="d-flex ps-2">
                            <input type="checkbox" id="selectAll" class="dropdown-item h-15px w-15px">
                            <label for="selectAll">Select All</label>
                        </li>
                        @foreach ($locations as $location)
                            <li class="d-flex ps-2">
                                <input type="checkbox" id="location{{ $location->id }}"
                                    class="dropdown-item h-15px w-15px" value="{{ $location->id }}">
                                <label class="d-flex" for="location{{ $location->id }}">
                                    <p class=" mb-0 w-35px">{{ $location->iata_code }} </p> | <p
                                        class=" mb-0 w-30px ms-2"> {{ $location->icao_code }}</p>
                                </label>
                            </li>
                        @endforeach
                    </ul>
                </div> --}}
            </div>
            <br>
            <div class="col-sm-8 d-flex mt-4" id="nameDiv">
                <label class="w-175px">Name</label>
                <div class="input-group">
                    <input required="" type="text" name="text" autocomplete="off" class="input rounded w-200px"
                        value="{{ $library->name ?? '' }}" id="name">
                </div>
            </div><br>

            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Abbr</label>
                <div class="input-group">
                    <input required="" type="text" name="text" autocomplete="off" class="input rounded w-200px"
                        value="{{ $library->abbr ?? '' }}" id="abbr">
                </div>

            </div><br>
            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-450px">Folder</label>
                <div class="input-group me-6">
                    <select type="text" class="input rounded w-200px" id="folder_id" name="folder_id">
                        <option value="" selected>Select Folder</option>
                        @foreach ($folders as $folder)
                            <option {{($library->folder_id == $folder->id)?"selected":""}} value="{{ $folder->id }}">{{ $folder->name }}</option>
                            @foreach ($folder->children as $child)
                                <option {{($library->folder_id == $folder->id)?"selected":""}} value="{{ $child->id }}">-- {{ $child->name }}</option>
                            @endforeach
                        @endforeach
                    </select>
                </div>
                <label class=" w-350px">New Folder</label>
                <div class="input-group">
                    <input required="" type="text" name="text" autocomplete="off" class="input rounded w-200px"
                        value="" id="new_folder">
                </div>
            </div>
            <br>
            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Type</label>
                <div class="input-group">
                    <input required="" type="text" name="text" autocomplete="off" class="input rounded w-200px"
                        value="{{ $library->type ?? '' }}" id="type">
                </div>

            </div><br>

            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Issue Date</label>
                <div class="input-group">
                    <input required="" type="date" name="text" autocomplete="off" class="input rounded w-200px"
                        value="{{ $library->issue_date ?? '' }}" id="issue_date">
                </div>

            </div>
            <br>
            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Effective Date</label>
                <div class="input-group">
                    <input required="" type="date" name="text" autocomplete="off" class="input rounded w-200px"
                        value="{{ $library->effective_date ?? '' }}" id="effective_date">
                </div>

            </div><br>
            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-125px">Read & Sign</label>
                <div class="input-group ms-6 w-25px">
                    <input required="" {{!empty($library->readAndSign)?"checked":""}} type="checkbox" id="toggleInputButton" name="text" autocomplete="off" class="input rounded w-20px h-20px" value="">
                </div>

            </div>
            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Edition No</label>
                <div class="input-group ">
                    <input required="" type="text" name="text" autocomplete="off"
                        class="input rounded w-200px" value="{{ $library->edition_no ?? '' }}" id="edition">
                </div>

            </div><br>

            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Details / Notes</label>
                <div class="input-group">
                    <textarea required="" name="text" autocomplete="off" class="input rounded w-200px" id="details">{{ $library->details ?? '' }}</textarea>
                </div>


            </div>
            <input type="hidden" id="assigned_by"
                value="{{ $library->readAndSign->first()->assigned_by ?? Auth::user()->id }}">

            <div class="col-sm-8 d-flex mt-4 ps-0">
                <button class="submitButton w-80px" onclick="library_save()">Update</button>
            </div>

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
                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                            aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-3">
                        <form id="assignForm">
                            <div class="row">
                                <div class="col-12 d-flex mt-3">
                                    <label class="w-150px" for="departmentSelect">Department</label>
                                    <select class="input rounded" id="departmentSelect">
                                        <option value="">Select Department</option>
                                        @foreach ($departments as $department)
                                            <option value="{{ $department->id }}"
                                                {{ isset($library->readAndSign->first()->department_id) && $library->readAndSign->first()->department_id == $department->id ? 'selected' : '' }}>
                                                {{ $department->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12 d-flex mt-3">
                                    <label class="w-150px" for="positionSelect">Position</label>
                                    <select class="input rounded" id="positionSelect" multiple="multiple">
                                        <option value="">Select Position</option>
                                        @foreach ($positions as $position)
                                            <option value="{{ $position->id }}"
                                                {{ isset($library->readAndSign->first()->position_id) && in_array($position->id, $library->readAndSign->pluck('position_id')->toArray()) ? 'selected' : '' }}>
                                                {{ $position->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12 d-flex mt-3">
                                    <label class="w-150px" for="employeeSelect">Employee</label>
                                    <select class="input rounded" id="employeeSelect" multiple="multiple">
                                        <option value="">Select Employee</option>
                                        @foreach ($employees as $employee)
                                            <option value="{{ $employee->id }}"
                                                {{ isset($library->readAndSign->first()->employee_id) && in_array($employee->id, $library->readAndSign->pluck('employee_id')->toArray()) ? 'selected' : '' }}>
                                                {{ $employee->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 d-flex mt-3">
                                <label class="w-150px" for="timeLimit">Time Limit:</label>
                                <input type="datetime-local" class="input rounded target-time-limit" id="timeLimit"
                                    value="{{ $library->readAndSign->first()->time_limit ?? '' }}">
                            </div>

                            <div class="modal-footer p-0">
                                <button type="submit" class="submitButton">Assign</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @push('scripts')
        <!-- Add these in your layout file if not already included -->
        {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> --}}
        <script src="https://demos.codexworld.com/multi-select-dropdown-list-with-checkbox-jquery/js/multiselect/jquery.multiselect.js"></script>
        <script>
            $(document).ready(function() {
                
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
                // var selectedLocations = [];
                // $('input[type=checkbox].dropdown-item:checked').each(function() {
                //     var value = $(this).val();
                //     if (value !== 'on') {
                //         selectedLocations.push(value);
                //     }
                // });

                // Outside modal fields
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

                // Inside modal fields
                var department_id = $('#departmentSelect').val();
                var position_id = $('#positionSelect').val(); // This returns an array
                var employee_id = $('#employeeSelect').val(); // This returns an array

                console.log('The selected locations are', selectedLocations);

                var data = {
                    id: id,
                    location: selectedLocations,
                    name: name,
                    abbr: abb,
                    folder_id: folder_id,
                    new_folder: new_folder,
                    type: type,
                    issue_date: issue_date,
                    effective_date: effective_date,
                    edition: edition,
                    details: details,
                    selectedUser: selectedUser,
                    timeLimit: timeLimit,
                    assigned_by: assignedBy,
                    department_id: department_id,
                    position_id: position_id,
                    employee_id: employee_id
                };

                $.ajax({
                    type: 'POST',
                    url: '{{ route('admin.library_save') }}', // Ensure this route exists
                    data: data,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        console.log(response);
                        $('#readAndsignModal').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: response.message,
                            confirmButtonText: 'OK',
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = response.redirect;
                            }
                        });
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error occurred.',
                            confirmButtonText: 'OK',
                        });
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
                        search     : 'Search'
                    },
                    search: true,
                    selectAll: true
                });

                // Initialize Select2 for multiple selections
                $('#positionSelect').select2({
                    width: '100%',
                    multiple: true,
                    placeholder: 'Select Positions'
                });
                $('#employeeSelect').select2({
                    width: '100%',
                    multiple: true,
                    placeholder: 'Select Employees'
                });

                // When a department is selected, load the related positions
                $('#departmentSelect').change(function() {
                    let departmentId = $(this).val();
                    if (departmentId) {
                        $.ajax({
                            url: '/positions-by-department', // Direct URL instead of route name
                            method: 'GET',
                            data: {
                                department_id: departmentId
                            },
                            success: function(positions) {
                                let positionDropdown = $('#positionSelect');
                                positionDropdown.empty();
                                $.each(positions, function(key, position) {
                                    positionDropdown.append('<option value="' + position
                                        .id + '">' + position.name + '</option>');
                                });
                            }
                        });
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
                                position_ids: positionIds
                            },
                            success: function(employees) {
                                let employeeDropdown = $('#employeeSelect');
                                employeeDropdown.empty();
                                $.each(employees, function(key, employee) {
                                    employeeDropdown.append('<option value="' + employee
                                        .id + '">' + employee.name + '</option>');
                                });
                            }
                        });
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
            });
        </script>
    @endpush
</x-default-layout>
