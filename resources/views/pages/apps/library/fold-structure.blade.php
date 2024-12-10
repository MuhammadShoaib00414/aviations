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
.accordion {
    max-width: 600px;
    margin: 0 auto;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

.accordion-item {
    border-bottom: 1px solid #ddd;
}

.accordion-header {
    width: 100%;
    padding: 15px;
    text-align: left;
    font-size: 18px;
    font-weight: bold;
    background-color: #007bff;
    color: #fff;
    border: none;
    outline: none;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.accordion-header:hover {
    background-color: #0056b3;
}

.accordion-content {
    overflow: hidden;
    max-height: 0;
    background-color: #f1f1f1;
    transition: max-height 0.3s ease-out;
    margin-left: 15px;
}

.always-open {
    max-height: none !important;
    overflow: visible;
}

.accordion-item.nested .accordion-header {
    font-size: 16px;
    background-color: #28a745;
}

.accordion-item.nested .accordion-header:hover {
    background-color: #1e7e34;
}

.accordion-item.nested .accordion-content {
    margin-left: 30px;
    background-color: #e8f5e9;
}

    </style>
    <div class=" d-flex align-items-start mb-3">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                @can('List')
                    <li><a href="{{ url('/Library') }}" aria-current="page">Library</a></li>
                @endcan
                <li><a href="#" class="w-175px"> Folder Structure</a></li>
            </ul>
        </div>
    </div>

    <div class="add-button px-0 col-11 ms-0 col-lg-6  text-md-start d-flex">
        @can('List')
            <a href="{{ url('/Library') }}" class="text-dark">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2 mr-2">
                    Library
                </button></a>
        @endcan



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
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="folder_id" id="folder_id">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Parent directory</label>
                            <div class="input-group">
                                <select required name="parent_id" id="parent_id" class="input rounded">
                                    <option value="">Select a parent directory</option>
                                    @foreach ($folders as $folder)
                                        @if ($folder->parent_id === null)
                                            <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">Folder</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="" id="folder_name">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">Description</label>
                            <div class="input-group">
                                <textarea required="" type="text" name="text" autocomplete="off" class="input rounded" value=""
                                    id="description"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-1">
                    <button onclick="folder_save()"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center me-0">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
{{--    <div class="accordion-item">--}}
{{--        <button class="accordion-header" onclick="toggleStep1()">Step 1: Introduction</button>--}}
{{--        <div class="accordion-content" id="step-1">--}}
{{--            <!-- Step 2 (always open when Step 1 is toggled) -->--}}
{{--            <div class="accordion-item nested">--}}
{{--                <button class="accordion-header">Step 2: Details</button>--}}
{{--                <div class="accordion-content" id="step-2">--}}
{{--                    <!-- Step 3 (nested in Step 2) -->--}}
{{--                    <div class="accordion-item nested">--}}
{{--                        <button class="accordion-header" onclick="toggleAccordion('step-3', 'step-2')">Step 3: Completion</button>--}}
{{--                        <div class="accordion-content" id="step-3"></div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}


    <div class="accordion-item">
        @foreach ($folders as $folder)
            @if ($folder->parent_id === null && $folder->airline_id === null)
                <button class="accordion-header" onclick="toggleAccordion('folder-{{ $folder->id }}')">{{ $folder->name }}</button>
                <div class="accordion-content" id="folder-{{ $folder->id }}">
                    <!-- Step 2 (always open when Step 1 is toggled) -->
                    @foreach ($folders as $subfolder)
                        @if ($subfolder->parent_id === $folder->id)
                            <div class="accordion-item nested">
                                <button class="accordion-header" >{{ $subfolder->name }}</button>
                                <div class="accordion-content always-open" id="subfolder-{{ $subfolder->id }}">
                                    <!-- Step 3 (nested in Step 2) -->
                                    @foreach ($folders as $subchild)
                                        @if ($subchild->parent_id === $subfolder->id)
                                            <div class="accordion-item nested">
                                                <button class="accordion-header" onclick="toggleAccordion('subchild-{{ $subchild->id }}')">{{ $subchild->name }}</button>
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

    </div>

    <div id="accordion">
        @foreach ($folders as $folder)
            @if ($folder->parent_id === null && $folder->airline_id === null)
                <div class="card mt-6">
                    <div class="ps-3 align-items-center" id="heading{{ $folder->id }}">
                        <button class="btn btn-link btn-active-color-dark" data-toggle="collapse"
                            data-target="#collapse{{ $folder->id }}" aria-expanded="false"
                            aria-controls="collapse{{ $folder->id }}">
                            <i class="bi bi-folder d-flex align-items-center fs-3 ps-3"
                                style="color: black !important;">
                                {{ $folder->name }}
                            </i>
                        </button>
                        <div class="quickAction mt-4 float-end">
                            @can('Folder Structure Edit')
                                <i class="fas fa-edit icon mx-2" onclick="editFolder({{ $folder->id }})"></i>
                            @endcan

                            @can('Folder Structure Delete')
                                <i class="fas fa-trash icon" onclick="deleteFolder({{ $folder->id }})"></i>
                            @endcan
                        </div>
                    </div>

                    <!-- Parent Folder Collapse -->
                    <div id="collapse{{ $folder->id }}" class="collapse"
                        aria-labelledby="heading{{ $folder->id }}" data-parent="#accordion">
                        <div class="card-body">
                            <!-- Child Folders -->
                            @foreach ($folder->children as $subfolder)
                                <div class="card mt-4">
                                    <div class="ps-3 align-items-center" id="heading{{ $subfolder->id }}">
                                        <button class="btn btn-link btn-active-color-dark" data-toggle="collapse"
                                            data-target="#collapse{{ $subfolder->id }}" aria-expanded="false"
                                            aria-controls="collapse{{ $subfolder->id }}">
                                            <i class="bi bi-folder d-flex align-items-center fs-3 ps-3"
                                                style="color: black !important;">
                                                {{ $subfolder->name }}
                                            </i>
                                        </button>
                                        <div class="col pe-0">
                                            <div class="float-end">
                                                <i class="fas fa-edit icon mx-2"
                                                    onclick="editFolder({{ $subfolder->id }})"></i>
                                                <i class="fas fa-trash icon"
                                                    onclick="deleteFolder({{ $subfolder->id }})"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Child Folder Collapse -->
                                    <div id="collapse{{ $subfolder->id }}" class="collapse"
                                        aria-labelledby="heading{{ $subfolder->id }}"
                                        data-parent="#collapse{{ $folder->id }}">
                                        <div class="card-body">
                                            <!-- Sub-child Folders -->
                                            @foreach ($subfolder->subfolders as $subsubfolder)
                                                <div class="ps-4">
                                                    <i class="bi bi-folder d-flex align-items-center fs-3 ps-3"
                                                        style="color: black !important;">
                                                        {{ $subsubfolder->name }}
                                                    </i>
                                                    <div class="col pe-0">
                                                        <div class="float-end">
                                                            <i class="fas fa-edit icon mx-2"
                                                                onclick="editFolder({{ $subsubfolder->id }})"></i>
                                                            <i class="fas fa-trash icon"
                                                                onclick="deleteFolder({{ $subsubfolder->id }})"></i>
                                                        </div>
                                                    </div>
                                                </div>

                                        </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
    </div>
    </div>
    </div>
    @endif
    @endforeach
    </div>




    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
    </script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>

    </div>
    <script>
        $(document).ready(function() {
            $('#parent_id').select2({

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

        function editFolder(id) {
            console.log('Edit folder clicked with id:', id);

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
                    $('#parent_id').val(response.parent_id);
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
                    url: 'fold-structure/delete-folder',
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
                url: 'fold-structure/folder_save',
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
                        location.reload();
                    } else {
                        $('#flash-message-container').html(response.flasher);
                    }

                },
                error: function() {

                }
            });
        }
    </script>

</x-default-layout>
