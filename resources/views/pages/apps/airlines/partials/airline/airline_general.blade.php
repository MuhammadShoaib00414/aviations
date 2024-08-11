<form id="updateGeneralForm" action="{{ route('admin.airline.general', ['id' => $airline->id]) }}" method="POST"
    enctype="multipart/form-data">
    @csrf
    <div class="container-fluid">
        <div class="row mt-3 justify-content-between">
            <div class="col-lg-5 col-sm-6">
                <!-- <div class="d-flex content-center mt-2">
                    <label class="w-175px">Logo</label>
                    <input name="logo" type="file" class="input rounded ">
                </div> -->
                <div class="d-flex content-center mb-3">
                    <label class="w-175px">Logo</label>
                    <input id="logo-input" name="logo" type="file" class="input rounded ">
                </div>
                <div class="d-flex content-center">
                    <label class="w-175px">Logo Preview</label>
                    <img id="logo-preview" src="" alt="Logo Preview" style="max-width: 100%; display: none;">
                </div>
                <button type="button" id="edit-button" class="button mt-2">Edit Image</button>
                <div id="editor-container" style="display: none;">
                    <div>
                        <img id="image-to-edit" src="" alt="Image to Edit" style="max-width: 100%;">
                    </div>
                    <button type="button" id="save-button" class="button mt-2">Save Image</button>
                </div>
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Airline</label>
                    <input type="text" name="group_name" autocomplete="off" class="input rounded"
                        value="{{ $airline->name }}">
                </div>
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Country</label>
                    <select class="input rounded w-100 h-25px" name="country_id">
                        <option value="" selected>Select Country</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}" @if ($country->id == $airline->country_id) selected @endif>
                                {{ $country->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Founded</label>
                    <input type="datetime-local" name="founded"
                    value="{{ !empty($airline->founded) ? date('Y-m-d\TH:i', strtotime($airline->founded)) : '' }}" class="input rounded">
                </div>
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Frequent Flyer</label>
                    <input type="text" name="frequent_flyer" value="{{ $airline->frequent_flyer }}" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Fleet Size</label>
                    <input type="number" name="fleet_size" value="{{ $airline->fleet_size }}" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-4  ">
                    <label class="w-175px">Destinations</label>
                    <input type="number" name="destinations" value="{{ $airline->destinations }}" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Key People</label>
                    <input type="text" name="key_people" value="{{ $airline->key_people }}" autocomplete="off"
                        class="input rounded">
                </div>
            </div>
            <div class="col-lg-5 col-sm-6">
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Headquarters</label>
                    <input type="text" name="headquarters" value="{{ $airline->headquarters }}" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Employees</label>
                    <input type="number" name="employees" value="{{ $airline->employees }}" autocomplete="off"
                        class="input rounded">
                </div>

                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Commenced</label>
                    <input type="datetime-local" name="commenced"
                    value="{{ !empty($airline->commenced) ? date('Y-m-d\TH:i', strtotime($airline->commenced)) : '' }}" class="input rounded">
                </div>
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Hubs</label>
                    <input type="text" name="hubs" value="{{ $airline->hubs }}" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Parent Company</label>
                    <input type="text" name="parent_company" value="{{ $airline->parent_company }}" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Websites</label>
                    <input type="text" name="websites" value="{{ $airline->website }}" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Slogans</label>
                    <input type="text" name="slogans" value="{{ $airline->slogan }}" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Operation Bases</label>
                    <input type="text" name="operation_base" value="{{ $airline->operating_bases }}" autocomplete="off"
                        class="input rounded">
                </div>
            </div>

        </div>
        <input type="hidden" name="airline_id" value="{{ $airline->id }}">
        <button type="submit" create="" id="btnGeneral" class="submitButton mt-4 w-100px"> Edit
            Details</button>

    </div>
</form>

@push('scripts')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@latest/dist/cropper.min.css">
    <script src="https://cdn.jsdelivr.net/npm/cropperjs@latest/dist/cropper.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fileInput = document.getElementById('logo-input');
            const logoPreview = document.getElementById('logo-preview');
            const editButton = document.getElementById('edit-button');
            const editorContainer = document.getElementById('editor-container');
            const imageToEdit = document.getElementById('image-to-edit');
            const saveButton = document.getElementById('save-button');
            let cropper;

            logoPreview.style.display = 'none';
            editButton.style.display = 'none';

            fileInput.addEventListener('change', function (event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        logoPreview.src = e.target.result;
                        logoPreview.style.display = 'block';
                        editButton.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                } else {
                    logoPreview.style.display = 'none';
                    editButton.style.display = 'none';
                }
            });

            editButton.addEventListener('click', function () {
                if (logoPreview.src) {
                    imageToEdit.src = logoPreview.src;
                    editorContainer.style.display = 'block';

                    cropper = new Cropper(imageToEdit, {
                        aspectRatio: 1,
                        viewMode: 1,
                        autoCropArea: 1
                    });
                }
            });

            saveButton.addEventListener('click', function () {
                if (cropper) {
                    const canvas = cropper.getCroppedCanvas({
                        width: 800,
                        height: 800
                    });
                    const dataURL = canvas.toDataURL('image/png');
                    logoPreview.src = dataURL;
                    editorContainer.style.display = 'none';
                    cropper.destroy();

                    canvas.toBlob(function (blob) {

                        const editedFile = new File([blob], fileInput.files[0].name, {
                            type: 'image/png'
                        });

                        const dataTransfer = new DataTransfer();
                        dataTransfer.items.add(editedFile);
                        fileInput.files = dataTransfer.files;
                    });
                }
            });
        });
    </script>
  <script>
        $(document).ready(function() {
            var contactCounter = {{ $contact_airline->count() }};
            $('#addContact').on('click', function(e) {
                e.preventDefault();
                var clonedRow = $('.contact-row').first().clone();
                clonedRow.find('input').val(''); 
                $('#contact-container').append(clonedRow); 
                $('.remove-contact').show(); 
                contactCounter++; 
            });


            $(document).on('click', '.remove-contact', function(e) {
                e.preventDefault();
                if (contactCounter > 0) { 
                    $(this).closest('.contact-row').remove();
                    contactCounter--; 
                }
            });

         
            $('#updateGeneralForm').on('submit', function(e) {
                e.preventDefault();
                $('#btnGeneral').prop('disabled', true).text('Saving...');
                var formData = new FormData(this);

                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        $('#btnGeneral').text('Edit Details');
                        toastr.success("", "Airline updated successfully.", '');
                        $('#btnGeneral').prop('disabled', false);
                    },
                    error: function(error) {
                        $('#btnGeneral').prop('disabled', false).text('Edit Details');
                        alert('Error updating details. Please try again.');
                    }
                });
            });

        });
    </script>
@endpush