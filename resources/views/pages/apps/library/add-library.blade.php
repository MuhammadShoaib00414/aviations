<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">

    @section('title')
    Add Library
    @endsection
    <style>
        .input:focus ~ label, input:valid ~ label, select:valid ~ label, textarea:valid ~ label {
    transform: translateY(0%) scale(0.8);
}
        </style>
            <div class=" d-flex align-items-start mb-3">
                <div aria-label="Breadcrumb" class="steps rounded">
                    <ul class="d-flex mb-0 list-style-none ps-0">
                        <li><a href="#">Admin</a></li>
                        <li><a href="{{ url('/Library') }}" aria-current="page">Library</a></li>
                            <li><a href="#" class="w-175px">  Add Library</a></li>
                    </ul>
                </div>
            </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-8 d-flex mt-4">
                <label class="w-175px">Location</label>
                <div class="dropdown w-100">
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
                                <input type="checkbox" id="location{{ $location->id }}" class="dropdown-item h-15px w-15px"
                                    value="{{ $location->id }}">
                                <label class="d-flex"
                                    for="location{{ $location->id }}"><p class=" mb-0 w-35px">{{ $location->iata_code }} </p> | <p class=" mb-0 w-30px ms-2">  {{ $location->icao_code }}</p></label>
                            </li>
                        @endforeach
                    </ul>
                </div>

            </div>

            <div class="col-sm-8 d-flex mt-4" id="nameDiv">
                <label class="w-175px">Name</label>
                <div class="input-group">
                    <input required="" type="text" name="text" autocomplete="off" class="input rounded w-200px" value=""
                        id="name">
                </div>
            </div>

            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Abbr</label>
                <div class="input-group">
                    <input required="" type="text" name="text" autocomplete="off" class="input rounded w-200px" value=""
                        id="abbr">
                </div>

            </div>
            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-450px">Folder</label>
                <div class="input-group me-6">
                    <select type="text" class="input rounded w-200px" id="folder_id" name="folder_id">
                        <option value="" selected>Select Folder</option>
                        @foreach($folders as $folder)
                            <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                            @foreach($folder->children as $child)
                                <option value="{{ $child->id }}">-- {{ $child->name }}</option>
                            @endforeach
                        @endforeach
                    </select>
                </div>
                <label class=" w-350px">New Folder</label>
                <div class="input-group">
                    <input required="" type="text" name="text" autocomplete="off" class="input rounded w-200px" value=""
                        id="new_folder">
                </div>
            </div>

            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Type</label>
                <div class="input-group">
                    <input required="" type="text" name="text" autocomplete="off" class="input rounded w-200px" value=""
                        id="type">
                </div>

            </div>

            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Issue Date</label>
                <div class="input-group">
                    <input required="" type="date" name="text" autocomplete="off" class="input rounded w-200px" value=""
                        id="issue_date">
                </div>

            </div>

            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Effective Date</label>
                <div class="input-group">
                    <input required="" type="date" name="text" autocomplete="off" class="input rounded w-200px" value=""
                        id="effective_date">
                </div>

            </div>
            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-125px">Read & Sign</label>
                <div class="input-group ms-6 w-25px">
                    <input required="" type="checkbox" id="toggleInputButton" name="text" autocomplete="off"
                        class="input rounded w-20px h-20px" value="">
                </div>

            </div>
            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Edition No</label>
                <div class="input-group ">
                    <input required="" type="text" name="text" autocomplete="off" class="input rounded w-200px" value=""
                        id="edition">
                </div>

            </div>

            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Details / Notes</label>
                <div class="input-group">
                    <textarea required="" name="text" autocomplete="off" class="input rounded w-200px"
                        id="details"></textarea>
                </div>

            </div>
            <input type="hidden" id="assigned_by" value="{{ Auth::user()->id }}">
            <div class="col-sm-8 d-flex mt-4 ps-0">
                <button class="submitButton w-50px" onclick="library_save()">Add</button>
            </div>

        </div>
    </div>
    <div class="modal fade" id="readAndsignModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                       Assign Document
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close">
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
                                </select>
                            </div>

                            <div class="col-12 d-flex mt-3">
                                <label class="w-150px" for="positionSelect">Position</label>
                                <select class="input rounded" id="positionSelect" multiple="multiple">
                                    <option value="">Select Position</option>
                                </select>
                            </div>
                            <div class="col-12 d-flex mt-3">
                                <label class="w-150px" for="employeeSelect">Employee</label>
                                <select class="input rounded" id="employeeSelect" multiple="multiple">
                                    <option value="">Select Employee</option>
                                    <!-- Employees will be dynamically populated -->
                                </select>
                            </div>


                        </div>
                        <div class="col-12 d-flex mt-3">
                            <label for="timeLimit"class="w-150px">Time Limit:</label>
                            <input type="datetime-local" class="input rounded target-time-limit" id="timeLimit">
                        </div>
                        <div class="modal-footer p-0">
                            <button type="submit" class="submitButton">Assign</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" /> --}}

        {{-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> --}}

        <script>
            $(document).ready(function () {
                $('#userSelect').select2({
                    dropdownParent: $('#readAndsignModal'),
                    width: '100%'
                });
                var selectAllCheckbox = document.getElementById('selectAll');
                var locationCheckboxes = document.querySelectorAll('.dropdown-menu input[type=checkbox]:not(#selectAll)');


                selectAllCheckbox.addEventListener('change', function () {
                    locationCheckboxes.forEach(function (checkbox) {
                        checkbox.checked = selectAllCheckbox.checked;
                    });
                    updateLocationInput();
                });


                locationCheckboxes.forEach(function (checkbox) {
                    checkbox.addEventListener('change', function () {
                        if (!this.checked) {
                            selectAllCheckbox.checked = false;
                        } else {
                            var allChecked = true;
                            locationCheckboxes.forEach(function (locationCheckbox) {
                                if (!locationCheckbox.checked) {
                                    allChecked = false;
                                }
                            });
                            selectAllCheckbox.checked = allChecked;
                        }
                        updateLocationInput();
                    });
                });


                function updateLocationInput() {
                    var selectedLocations = [];
                    locationCheckboxes.forEach(function (checkbox) {
                        if (checkbox.checked) {
                            selectedLocations.push($(checkbox).next('label').text().trim());
                        }
                    });

                    if (selectAllCheckbox.checked) {
                        $('#location').val('All Locations');
                    } else {
                        $('#location').val(selectedLocations.join(', '));
                    }
                }
            });
            $('#toggleInputButton').change(function () {
                if ($(this).is(":checked")) {
                    $('#readAndsignModal').modal('show');
                } else {
                    $('#readAndsignModal').modal('hide');
                }
            });

            $('#assignForm').submit(function (e) {
                e.preventDefault();
                $('#readAndsignModal').modal('hide');
                $('#addnewlibrarymodal').modal('show');
            });

            function library_save() {
                const selectedUser = $('#employeeSelect').val();
                const timeLimit = $('#timeLimit').val();
                const assignedBy = $('#assigned_by').val();

                var selectedLocations = [];
                $('input[type=checkbox].dropdown-item:checked').each(function () {
                    var value = $(this).val();
                    if (value !== 'on') {
                        selectedLocations.push(value);
                    }
                });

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
                var department_id = $('#departmentSelect').val();
                var employee_id = $('#employeeSelect').val();
                var position_id = $('#positionSelect').val(); // Corrected to match the Select2 multiple selection

                // Log the collected data
                console.log({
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
                    employee_id: employee_id,
                    position_id: position_id
                });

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
                    employee_id: employee_id,
                    position_id: position_id
                };

                $.ajax({
                    type: 'POST',
                    url: 'library/library_save',
                    data: data,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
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
                    error: function () {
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
            $(document).ready(function () {
                // Fetch all departments on modal load
                $.ajax({
                    url: "{{url('/library-departments')}}",
                    method: 'GET',
                    success: function (departments) {
                        let departmentDropdown = $('#departmentSelect');
                        departmentDropdown.empty();
                        departmentDropdown.append('<option value="">Select Department</option>');
                        $.each(departments, function (key, department) {
                            departmentDropdown.append('<option value="' + department.id + '">' + department.name + '</option>');
                        });
                    }
                });

                // Fetch positions when a department is selected
                $('#departmentSelect').change(function () {
                    let departmentId = $(this).val();
                    if (departmentId) {
                        $.ajax({
                            url: '/positions-by-department',
                            method: 'GET',
                            data: { department_id: departmentId },
                            success: function (positions) {
                                let positionDropdown = $('#positionSelect');
                                positionDropdown.empty();
                                $.each(positions, function (key, position) {
                                    positionDropdown.append('<option value="' + position.id + '">' + position.name + '</option>');
                                });
                            }
                        });
                    }
                });

                // Fetch employees when positions are selected
                $('#positionSelect').change(function () {
                    let positionIds = $(this).val(); // Get selected position IDs (array)
                    if (positionIds.length > 0) {
                        $.ajax({
                            url: '/employees-by-positions',
                            method: 'GET',
                            data: { position_ids: positionIds },
                            success: function (employees) {
                                let employeeDropdown = $('#employeeSelect');
                                employeeDropdown.empty();
                                $.each(employees, function (key, employee) {
                                    employeeDropdown.append('<option value="' + employee.id + '">' + employee.name + '</option>');
                                });
                            }
                        });
                    }
                });

                // Initialize Select2 for multiple position selection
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
            });


        </script>
    @endpush
</x-default-layout>