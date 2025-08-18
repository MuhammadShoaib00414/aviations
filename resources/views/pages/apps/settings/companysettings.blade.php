<!-- Cropper.js CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css" rel="stylesheet">
<style>
    .logo-img {
        cursor: pointer;
        border: 2px dashed #ccc;
        border-radius: 10px;
        padding: 10px;
    }

    #editor-preview img {
        max-width: 150px;
        border: 1px solid #ccc;
        margin-top: 20px;
    }

    .country-select.inside {
        width: 100%;
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/country-select-js/2.0.1/css/countrySelect.min.css">

<!-- Flash Message -->
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
<div id="flash-message-container">
    {!! Flasher::render() !!}
    <!-- Initial message rendering if available -->
</div>


<div class="container mt-5">
    <div class="row">

    </div>
</div>
<form id="client-config-form" enctype="multipart/form-data">
    @csrf
    <h3 class="mt-3 mb-0 ms-5">General Setting</h3>
    <div class="row ps-3">
        <div class="col-lg-4 col-sm-6 my-5 d-flex align-items-center">
            <label class="fs-7 mb-0 ms-2 w-115px" for="company_name">Upload Logo</label>
            <img id="imagePreview" class="logo-img mw-175px mh-150px"
                src="{{ $logo && $logo->logo_path ? asset($logo->logo_path) : asset('storage/airline_img/Upload.jpg') }}"
                alt="Default Image">

            <input type="file" id="fileInput" style="display: none;" accept="image/*">
        </div>
        @can('Company Settings Create')
            <div class="col">
                <div class="d-flex justify-content-end">
                    <button type="submit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center me-0">Save<i
                            class="fa-save fa-solid"></i></button>
                </div>
            </div>
        @endcan
    </div>
    <div class="row ps-3">
        <div class="col-lg-8 col-sm-6 my-5 d-flex align-items-center">
            <label class="fs-7 mb-0 mx-2 w-125px" for="company_name">Company Name</label>
            <input class="input rounded h-25px ms-2" type="text" name="company_name" id="company_name"
                value="{{ old('company_name', $logo->company_name ?? '') }}" />
        </div>
        <div class="col-lg-4 col-sm-6 my-5 d-flex align-items-center">
            <label class="fs-7 mb-0 ms-2 w-175px" for=" ">Legal Name</label>
            <input class="input rounded h-25px" type="text" name="company_legal_name" id="company_legal_name"
                value="{{ old('legal_name', $logo->legal_name ?? '') }}" />
        </div>
        <div class="col-lg-4 col-sm-6 my-5 d-flex align-items-center">
            <label class="fs-7 mb-0 ms-2 w-175px" for=" ">Abbreviation</label>
            <input class="input rounded h-25px" type="text" name="company_abbr" id="company_abbr"
                value="{{ old('company_abbr', $logo->company_abbr ?? '') }}" />
        </div>

        <div class="col-lg-4 col-sm-6 my-5 d-flex align-items-center">
            <label class="fs-7 mb-0 ms-2 w-175px" for="country_selector">Country</label>
            <input class="input rounded h-25px" type="text" id="country_selector">
        </div>
        <div class="col-lg-4 col-sm-6 my-5 d-flex align-items-center">
            <label class="fs-7 mb-0 ms-2 w-175px" for="">Biiling Currency</label>
            <input class="input rounded h-25px" type="text" name="company_billing_currency"
                id="company_billing_currency"
                value="{{ old('company_billing_currency', $logo->company_billing_currency ?? '') }}" />
        </div>

        <div class="col-lg-4 col-sm-6 my-5 d-flex align-items-center">
            <label class="fs-7 mb-0 ms-2 w-175px" for="">Phone</label>
            <input class="input rounded h-25px" type="text" name="company_phone" id="company_phone"
                value="{{ old('company_phone', $logo->company_phone ?? '') }}" />
        </div>
        <div class="col-lg-4 col-sm-6 my-5 d-flex align-items-center">
            <label class="fs-7 mb-0 ms-2 w-175px" for="">Email</label>
            <input class="input rounded h-25px" type="text" name="company_email" id="company_email"
                value="{{ old('company_email', $logo->company_email ?? '') }}" />
        </div>

        <div class="col-lg-4 col-sm-6 my-5 d-flex align-items-center">
            <label class="fs-7 mb-0 ms-2 me-1 w-125px" for="">Default color</label>
            <div class="d-flex justify-content-center mb-3">
                <input type="color" id="customColor" name="company_color"
                    value="{{ old('company_color', $logo->company_color ?? '#ffffff') }}"
                    class="form-control form-control-color rounded-circle border h-30px w-30px"
                    title="Choose custom color" style="border: 1px solid #ccc;box-shadow: 0 0 2px rgba(0, 0, 0, 0.2);">
            </div>
        </div>
        <div class="col-lg-8 col-sm-6 my-5 d-flex align-items-center">
            <label class="fs-7 mb-0 mx-2 w-125px" for="">Address</label>
            <textarea class="input rounded ms-2" type="text" name="company_address" id="company_address">{{ old('company_address', $logo->company_address ?? '') }}</textarea>
        </div>
        <hr class="my-9">
    </div>
    <div class="row ps-3">
        <h3 class="mt-3 mb-0 ms-2">Leave Bidding Setting</h3>
        <div class="col-lg-4 col-sm-6 my-5 d-flex align-items-center">
            <label class="fs-7 mb-0 ms-2 w-175px" for="start_date">Start Date</label>
            <input class="input rounded h-25px w-200px datetimepicker-input" type="text" id="start_date"
                name="start_date" value="{{ old('start_date', $logo->bid_start_date ?? '') }}">
        </div>
        <div class="col-lg-4 col-sm-6 my-5 d-flex align-items-center">
            <label class="fs-7 mb-0 ms-2 w-175px" for="end_date">End Date</label>
            <input class="input rounded h-25px w-200px datetimepicker-input" type="text" id="end_date"
                name="end_date" value="{{ old('end_date', $logo->bid_end_date ?? '') }}">
        </div>

    </div>
    <div class="row ps-3">
        <h3 class="mt-3 mb-0 ms-2">Notification Setting</h3>
        <div class="col-lg-4 col-sm-6 my-5 d-flex align-items-center">
            <label class="fs-7 mb-0 ms-2 w-175px" for="notification_audio">Upload Notification Sound</label>
            <input class="input rounded h-25px w-200px" type="file" id="notification_audio"
                name="notification_audio" accept="audio/*">
        </div>
        @can('Company Settings Create')
            <div class="col">
                <div class="d-flex justify-content-end">
                    <button type="submit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center me-0">Save<i
                            class="fa-save fa-solid"></i></button>
                </div>
            </div>
        @endcan
    </div>
</form>

<div id="response-message" style="margin-top: 10px;"></div>

<!-- Image Editor Modal -->
<div id="imageEditorModal" class="modal fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8">
                        <!-- Image to Edit -->
                        <img id="imageToEdit" src="" alt="Image to Edit" style="max-width: 100%;">
                    </div>
                    <div class="col-md-4 text-center">
                        <!-- Cropped Preview -->
                        <div id="editorPreview">
                            <img id="croppedPreview" src="" alt="Cropped Preview" style="max-width: 100%;">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" id="zoomIn">Zoom In</button>
                <button class="btn btn-primary" id="zoomOut">Zoom Out</button>
                <button class="btn btn-primary" id="rotateLeft">Rotate Left</button>
                <button class="btn btn-primary" id="rotateRight">Rotate Right</button>
                <button class="btn btn-danger" id="reset">Reset</button>
                <button class="btn btn-success" id="saveImage">Save</button>
            </div>
        </div>
    </div>
</div>
<!-- Bootstrap JS and Cropper.js -->
{{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>
@push('scripts')
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/country-select-js/2.0.1/js/countrySelect.min.js"></script>

    <script>
        $(document).ready(function() {
            $(".datetimepicker-input").datetimepicker({
                format: 'Y-m-d',
                step: 5,
                closeOnDateSelect: true,

            });

        })

        $("#country_selector").countrySelect({
            defaultCountry: "{{ strtolower($logo->country_code) }}"
        });
        $('#client-config-form').on('submit', function(e) {
            e.preventDefault();
            let countryData = $("#country_selector").countrySelect("getSelectedCountryData");
            let formData = new FormData(this);
            formData.append('country_name', countryData.name);
            formData.append('country_code', countryData.iso2.toUpperCase());

            $.ajax({
                url: "{{ route('client.config.update.all') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $('#flash-message-container').html(response.flasher);
                },
                error: function(xhr) {
                    $('#response-message').text('Something went wrong.').css('color', 'red');
                }
            });
        });
        //         $("#country_selector").countrySelect({
        //             defaultCountry: "{{ strtolower($logo->country_code) }}"
        //         });

        //         $('#country_selector').on('change', function() {
        //             let countryData = $("#country_selector").countrySelect("getSelectedCountryData");

        //             let countryName = countryData.name;
        //             let countryCode = countryData.iso2.toUpperCase(); // Optional: uppercase like 'GB'
        //             console.log(countryCode,countryName)
        //             $.ajax({
        //                 method: 'POST',
        //                 data: {
        //                     _token: '{{ csrf_token() }}',
        //                     country_name: countryName,
        //                     country_code: countryCode
        //                 },
        //                 success: function(response) {
        //                     window.location.href = window.location.pathname +
        //                                     '#Companysettings';
        //                                 window.location.reload();
        //                     console.log("Saved to client_configurations:", response);
        //                 }
        //             });
        //         });

        //          // Submit via AJAX
        //     $('#client-config-form').on('submit', function (e) {
        //         e.preventDefault();

        //         $.ajax({
        //             method: 'POST',
        //             data: {
        //                 _token: '{{ csrf_token() }}',
        //                 company_name: $('#company_name').val(),
        //             },
        //             success: function (response) {
        //                 $('#flash-message-container').html(response.flasher);
        //                 // $('#response-message').text(response.message).css('color', 'green');
        //             },
        //             error: function (xhr) {
        //                 $('#response-message').text('Something went wrong.').css('color', 'red');
        //             }
        //         });
        //     });

        //     $('#Noti_Sound').on('submit', function(e) {
        //     e.preventDefault();

        //     // Create FormData object
        //     var formData = new FormData(this);

        //     $.ajax({
        //         method: 'POST',
        //         data: formData,
        //         processData: false,  // Important for file upload
        //         contentType: false,  // Important for file upload
        //         success: function(response) {
        //             $('#flash-message-container').html(response.flasher);
        //         },
        //         error: function(xhr) {
        //             $('#response-message').text('Something went wrong.').css('color', 'red');
        //         }
        //     });
        // });
    </script>
@endpush

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('fileInput');
        const imagePreview = document.getElementById('imagePreview');
        const imageToEdit = document.getElementById('imageToEdit');
        const croppedPreview = document.getElementById('croppedPreview');
        const editorModal = new bootstrap.Modal(document.getElementById('imageEditorModal'));
        let cropper;

        // Open file input when the default image is clicked
        imagePreview.addEventListener('click', () => fileInput.click());

        // Handle file selection
        fileInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Set the image source and open the modal
                    imageToEdit.src = e.target.result;
                    editorModal.show();

                    // Initialize Cropper.js after the modal is shown
                    editorModal._element.addEventListener('shown.bs.modal', function() {
                        if (cropper) {
                            cropper.destroy();
                        }
                        cropper = new Cropper(imageToEdit, {
                            aspectRatio: NaN, // Square aspect ratio
                            viewMode: 0,
                            autoCropArea: 1,
                            crop: function(event) {
                                // Update the cropped preview
                                const canvas = cropper.getCroppedCanvas({
                                    width: 500, // or a larger value like 500
                                    height: 500
                                });

                                croppedPreview.src = canvas.toDataURL(
                                    'image/png');
                            }
                        });

                        // Attach button listeners
                        document.getElementById('zoomIn').addEventListener('click', () =>
                            cropper.zoom(0.1));
                        document.getElementById('zoomOut').addEventListener('click', () =>
                            cropper.zoom(-0.1));
                        document.getElementById('rotateLeft').addEventListener('click',
                            () => cropper.rotate(-90));
                        document.getElementById('rotateRight').addEventListener('click',
                            () => cropper.rotate(90));
                        document.getElementById('reset').addEventListener('click', () =>
                            cropper.reset());
                        document.getElementById('saveImage').addEventListener('click',
                            function() {
                                // Get the cropped image and update the preview
                                const canvas = cropper.getCroppedCanvas({
                                    width: 500,
                                    height: 500
                                });
                                imagePreview.src = canvas.toDataURL('image/png');
                                editorModal.hide();
                            });
                    }, {
                        once: true
                    }); // Ensure the listener is only added once
                };
                reader.readAsDataURL(file);
            }
        });


        document.getElementById('saveImage').addEventListener('click', function() {
            if (cropper) {
                const canvas = cropper.getCroppedCanvas({
                    width: 500, // or a larger value like 500
                    height: 500
                });

                canvas.toBlob(function(blob) {
                    const formData = new FormData();
                    formData.append('logo', blob, 'logo.png'); // Append the cropped image
                    formData.append('name',
                        'Airline Name'); // Replace with dynamic input if needed

                    // Send the image to the server
                    fetch('/upload', {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]').content,
                            },
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // $('#flash-message-container').html(data.flasher);
                                window.location.href = window.location.pathname +
                                    '#Companysettings';
                                window.location.reload();
                                // alert('Image saved successfully!');
                                imagePreview.src = data.imagePath; // Update the preview
                                editorModal.hide();
                            } else {
                                alert('Error saving image.');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                        });
                });
            }
        });
        // Reset file input and destroy Cropper when modal is closed
        editorModal._element.addEventListener('hidden.bs.modal', function() {
            if (cropper) {
                cropper.destroy();
            }
            fileInput.value = ''; // Reset file input
        });
    });
</script>
