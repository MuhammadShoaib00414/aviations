<x-default-layout>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
    </script>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">

    @section('title')
        Folder Structure
    @endsection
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


        @can('Folder Structure Create')
            <button id="createFolderBtn" class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2 ms-2"
                data-toggle="modal" data-target="#Create-Folder2" onclick="clearFolderFields()">
                <span class="rounded me-1 text-white py-1 px-2 greenBtn mb-2">+</span>
                Create Folder
            </button>
        @endcan
    </div>
    <div class="modal fade" id="Create-Folder2" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Create Folder
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-dismiss="modal"
                        aria-label="Close"> <span class="fs-3 pt-0" aria-hidden="true">×</span> </button>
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
                    <button
                        onclick="folder_save()" class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center me-0">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div id="accordion">
        @foreach ($folders as $folder)
            @if ($folder->parent_id === null && $folder->airline_id === null)
                <div class="card mt-6">
                    <div class="ps-3  align-items-center" id="heading{{ $folder->id }}">
                        <button class="btn btn-link btn-active-color-dark" data-toggle="collapse"
                            data-target="#collapse{{ $folder->id }}" aria-expanded="false"
                            aria-controls="collapse{{ $folder->id }}">
                            <i class="bi bi-folder fs-3 ps-3 d-flex align-items-center" style="color: black !important">{{ $folder->name }}</i>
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

                    <div id="collapse{{ $folder->id }}" class="collapse"
                        aria-labelledby="heading{{ $folder->id }}" data-parent="#accordion">
                        <div class="card-body p-3">
                            @foreach ($folder->children as $subfolder)
                                <div class=" row">
                                    <div class="col-11">
                                        <i class="bi bi-folder fs-4 ps-7">{{ $subfolder->name }}</i>
                                    </div>
                                    <div class="col pe-0">
                                        <div class="float-end">
                                            <i class="fas fa-edit icon mx-2"
                                                onclick="editFolder({{ $subfolder->id }})"></i>
                                            <i class="fas fa-trash icon"
                                                onclick="deleteFolder({{ $subfolder->id }})"></i>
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
        function clearFolderFields() {
            document.getElementById('parent_id').value = "";
            document.getElementById('folder_name').value = "";
            document.getElementById('description').value = "";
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
                    console.log(response);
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

            Swal.fire({
                title: 'Are you sure?',
                text: 'You won\'t be able to revert this!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {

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
                            console.log(response);
                            if (response.message === 'Folder and its subfolders deleted successfully') {
                                Swal.fire({
                                    icon: 'success',
                                    title: response.message,
                                    showConfirmButton: false,
                                    timer: 1500
                                });
                                setTimeout(function() {
                                    window.location.reload();
                                }, 1500);
                            } else {
                                Swal.fire({
                                    icon: 'success',
                                    title: response.message,
                                });
                            }
                        },

                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error occurred.',
                                text: 'Failed to delete folder.',
                            });
                        },
                    });
                }
            });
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
                    console.log(response);

                    if (response.message === 'Folder name saved successfully' || response.message ===
                        'Subfolder is generated' || response.message === 'Folder updated successfully') {
                        Swal.fire({
                            icon: 'success',
                            title: response.message,
                            showConfirmButton: false,
                            timer: 1500
                        });

                        setTimeout(function() {
                            window.location.reload();
                        }, 1500);
                    }
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error occurred.',
                        text: 'Failed to add folder.',
                    });
                }
            });
        }
    </script>

</x-default-layout>
