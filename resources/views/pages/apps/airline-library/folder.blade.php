<x-default-layout>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
    </script>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">

    @section('title')
        Folder Structure
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!}
        <!-- Initial message rendering if available -->
    </div>
    <style>
        .accordion-header {
            width: 100%;
            padding: 8px;
            text-align: left;
            font-weight: bold;
            border: none;
            outline: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .buttons1 {
            padding: 6.2px;
            font-size: 18px;
            font-weight: bold;
            color: #fff;
            outline: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .accordion-content {
            overflow: hidden;
            max-height: 0;
            transition: max-height 0.3s ease-out;
            margin-left: 15px;
        }

        .always-open {
            max-height: none !important;
            overflow: visible;
        }

        .accordion-item.nested .accordion-content {
            margin-left: 30px;
        }

        .folder-icons .icon {
            cursor: pointer;
            font-size: 16px;
            /* Adjust the icon size if needed */
        }
    </style>
    <div class="row justify-content-between align-items-center">
        <div class="col">
            <div class=" d-flex align-items-start mb-3">
                <div aria-label="Breadcrumb" class="steps rounded">
                    <ul class="d-flex mb-0 list-style-none ps-0">
                        <li><a href="#">Admin</a></li>

                        <li><a href="{{ url('/airline-library-index/' . $airline->id) }}" aria-current="page">Airline
                                Library</a></li>

                        <li><a href="#" class="w-200px"> Folder Structure</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="d-flex justify-content-end">
                <img class="mw-80px mh-35px" src="{{ asset('storage/airline_img/' . $airline->picture) }}">
            </div>
        </div>
    </div>
    <div class="modal fade" id="Create-Folder2" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Edit Folder
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="folder_id" id="folder_id">
                    <div class="row">
                        <div class="col-sm-12 d-flex">
                            <label class="w-175px">Parent Folder</label>
                            <div class="input-group">
                                <select required name="parent_id" id="parent_id" class="input rounded folder_select"
                                    data-control="select2">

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
                        </div>

                        <div class="col-sm-12 d-flex mt-7">
                            <label class=" w-175px">Folder</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="" id="folder_name">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class=" w-175px">Description</label>
                            <div class="input-group">
                                <textarea required="" type="text" name="text" autocomplete="off" class="input rounded" value=""
                                    id="description"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-4">
                    <button onclick="folder_save()"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center me-0">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    @can('Airline Detail Library Folder Create')
        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 my-2" data-bs-toggle="modal"
            data-bs-target="#Create-Folder">
            <span class="rounded me-1 text-white py-1 px-2 greenBtn mb-2">+</span>
            Create Folder
        </button>
    @endcan
    <div class="accordion-item mt-2">
        @foreach ($folders as $folder)
            @if ($folder->parent_id === null)
                <div class="accordion-header-container d-flex justify-content-between align-items-center">
                    <button class="step1 accordion-header rounded-start mb-4 d-flex h-35px"
                        onclick="toggleAccordion('folder-{{ $folder->id }}')">
                        <i class="bi bi-folder d-flex align-items-center fs-3 ps-3 me-3 h-35px mt-n2"
                            style="color: black !important;"></i> {{ $folder->name }}
                    </button>
                    <div class="step1 buttons1 rounded-end mb-4 h-35px">
                        <div class="folder-icons d-flex align-items-center">
                            @can('Airline Detail Library Folder Edit')
                                <i class="fas fa-edit icon text-dark mx-2" onclick="editFolder({{ $folder->id }})"></i>
                            @endcan
                            @can('Airline Detail Library Folder Delete')
                                @if ($folder->type !== 'gsrm')
                                    <i class="fas fa-trash icon text-dark" onclick="deleteFolder({{ $folder->id }})"></i>
                                @endif
                            @endcan

                        </div>
                    </div>
                </div>
                <div class="accordion-content" id="folder-{{ $folder->id }}">
                    <!-- Step 2 (always open when Step 1 is toggled) -->
                    @foreach ($folders as $subfolder)
                        @if ($subfolder->parent_id === $folder->id)
                            <div class="accordion-item nested">
                                <div
                                    class="accordion-header-container d-flex justify-content-between align-items-center">
                                    <button class="step2 accordion-header rounded-start mb-4 d-flex h-35px"
                                        onclick="toggleAccordion('subfolder-{{ $subfolder->id }}')">
                                        <i class="bi bi-folder d-flex align-items-center fs-3 ps-3 me-3 h-35px mt-n2"
                                            style="color: rgb(0, 0, 0) !important;"></i>{{ $subfolder->name }}
                                    </button>
                                    <div class="step2 buttons1 rounded-end mb-4 h-35px">
                                        <div class="folder-icons d-flex align-items-center">
                                            @can('Airline Detail Library Folder Edit')
                                                <i class="fas fa-edit icon text-dark mx-2"
                                                    onclick="editFolder({{ $subfolder->id }})"></i>
                                            @endcan

                                            @can('Airline Detail Library Folder Delete')
                                                @if ($folder->type !== 'gsrm')
                                                    <i class="fas fa-trash icon text-dark"
                                                        onclick="deleteFolder({{ $subfolder->id }})"></i>
                                                @endif
                                            @endcan

                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-content always-open" id="subfolder-{{ $subfolder->id }}">
                                    <!-- Step 3 (nested in Step 2) -->
                                    @foreach ($folders as $subchild)
                                        @if ($subchild->parent_id === $subfolder->id)
                                            <div class="accordion-item nested">
                                                <div
                                                    class="accordion-header-container d-flex justify-content-between align-items-center">
                                                    <button
                                                        class="step3 accordion-header rounded-start mb-4 d-flex h-35px"
                                                        onclick="toggleAccordion('subchild-{{ $subchild->id }}')">
                                                        <i class="bi bi-folder d-flex align-items-center fs-3 ps-3 me-3 h-35px mt-n2"
                                                            style="color: rgb(255, 255, 255) !important;"></i>{{ $subchild->name }}
                                                    </button>
                                                    <div class="step3 buttons1 rounded-end mb-4 h-35px">
                                                        <div class="folder-icons d-flex align-items-center">
                                                            <i class="fas fa-edit icon text-light mx-2"
                                                                onclick="editFolder({{ $subchild->id }})"></i>
                                                            @if ($subfolder->type !== 'gsrm')
                                                                <i class="fas fa-trash icon text-light"
                                                                    onclick="deleteFolder({{ $subchild->id }})"></i>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="accordion-content" id="subchild-{{ $subchild->id }}">
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        @endforeach
    </div>
    <div class="modal fade" id="Create-Folder" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Create Folder
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">

                    <div class="row">
                        <input type="hidden" id="create_airline_id" value="{{ $airline->id }}">
                        <div class="col-sm-12 d-flex">
                            <label class="w-175px">Parent Folder</label>
                            <div class="input-group">
                                <select required name="parent_id" id="create_parent_id" class="input rounded"
                                    >
                                    <option value="">Select a parent Folder</option>
                                    @foreach ($folders as $folder)
                                        @if ($folder->parent_id === null)
                                            <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                                            @foreach ($folder->subfolders as $subfolder)
                                                <option value="{{ $subfolder->id }}">-- {{ $subfolder->name }}
                                                </option>

                                                @foreach ($subfolder->subfolders as $subsubfolder)
                                                    <option value="{{ $subsubfolder->id }}">
                                                        ---{{ $subsubfolder->name }}</option>
                                                @endforeach
                                            @endforeach
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-7">
                            <label class=" w-175px">Folder</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="" id="create_folder_name">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class=" w-175px">Description</label>
                            <div class="input-group">
                                <textarea required="" type="text" name="text" autocomplete="off" class="input rounded" value=""
                                    id="create_description"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-4">
                    <button onclick="folder_save2()"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
    </script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>


    <script>
        $(document).ready(function() {
            $('.folder_select').select2({
                dropdownParent : $('#Create-Folder2'),
                placeholder: 'Select a parent folder',
                width: '100%',

            });
            $('#create_parent_id').select2({
                dropdownParent : $('#Create-Folder'),
                placeholder: 'Select a parent folder',
                width: '100%',

            });
        });
    </script>


    <script>
        function toggleStep1() {
            const step1 = document.getElementById('step-1');
            const isOpen = step1.style.maxHeight;

            // Toggle Step 1
            if (isOpen) {
                step1.style.maxHeight = null;
            } else {
                step1.style.maxHeight = step1.scrollHeight + "px";

                // Ensure Step 2 is always visible when Step 1 is open
                const step2 = document.getElementById('step-2');
                step2.style.maxHeight = step2.scrollHeight + "px";
            }
        }

        function toggleAccordion(stepId, parentStepId = null) {
            const step = document.getElementById(stepId);
            const isOpen = step.style.maxHeight;

            // Toggle the current step
            if (isOpen) {
                step.style.maxHeight = null;
            } else {
                step.style.maxHeight = step.scrollHeight + "px";

                // Update parent height dynamically if provided
                if (parentStepId) {
                    updateParentHeight(parentStepId);
                }
            }
        }

        function updateParentHeight(parentStepId) {
            const parentStep = document.getElementById(parentStepId);
            if (parentStep) {
                parentStep.style.maxHeight = null; // Reset height
                parentStep.style.maxHeight = parentStep.scrollHeight + "px"; // Adjust to new content
            }
        }
        $('#Create-Folder2').on('show.bs.modal', function(event) {
            clearFolderFields();
        });

        $(document).ready(function() {
            $('#Create-Folder').on('hidden.bs.modal', function(event) {
                document.getElementById('create_folder_name').value = '';
                $('#create_parent_id').val('').trigger('change');
                document.getElementById('create_description').value = '';
            });
        })


        function editFolder(id) {

            $.ajax({
                type: 'get',
                url: '/edit-folder',
                data: {
                    id: id,
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    $('#Create-Folder2').modal('show');

                    $('#folder_id').val(response.id);
                    $('#parent_id').val(response.parent_id).trigger('change');
                    $('#folder_name').val(response.name);
                    $('#description').val(response.description);

                },
                error: function() {

                },
            });
        }



        function deleteFolder(id) {

            var result = confirm("Are you sure you want to delete this folder?");

            if (result) {

                $.ajax({
                    type: 'DELETE',
                    url: '{{ route('admin.deleteFolder') }}',
                    data: {
                        id: id,
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            // Update the UI with the flash message
                            $('#flash-message-container').html(response.flasher);
                            location.reload();
                        } else {
                            $('#flash-message-container').html(response.flasher);
                        }

                    },

                    error: function() {

                    },
                });
            }
        }

        function folder_save() {
            var folder_id = document.getElementById('folder_id').value;
            var name = document.getElementById('folder_name').value;
            var parent_id = document.getElementById('parent_id').value;

            var description = document.getElementById('description').value;

            $.ajax({
                type: 'POST',
                url: '{{ route('admin.fold_save') }}',
                data: {
                    id: folder_id,
                    name: name,
                    parent_id: parent_id,
                    description: description,
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {

                    if (response.success) {
                        // Update the UI with the flash message
                        $('#flash-message-container').html(response.flasher);
                        $('#Create-Folder2').modal('hide');

                        location.reload();
                    } else {
                        $('#flash-message-container').html(response.flasher);
                    }

                },
                error: function() {

                }
            });
        }

        function folder_save2() {
            var name = document.getElementById('create_folder_name').value;
            var parent_id = document.getElementById('create_parent_id').value;
            var description = document.getElementById('create_description').value;
            var airline_id = document.getElementById('create_airline_id').value;

            $.ajax({
                type: 'POST',
                url: "{{ route('admin.airline.airline_folder_save') }}",
                data: {
                    airline_id: airline_id,
                    name: name,
                    parent_id: parent_id,
                    description: description,
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {

                    if (response.success) {
                        $('#Create-Folder').modal('hide');
                        $('#flash-message-container').html(response.flasher);
                        location.reload();
                    } else {
                        $('#Create-Folder').modal('hide');
                        $('#flash-message-container').html(response.flasher);
                    }

                },
                error: function() {

                },
            });
        }
    </script>

</x-default-layout>
