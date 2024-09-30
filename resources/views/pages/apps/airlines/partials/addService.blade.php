<x-default-layout>

    @section('title')
    Add Service
    @endsection

    @section('breadcrumbs')
    @endsection
    
    @push('styles')
    {{-- <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css"> --}}
    @endpush

    <div class="card p-5">
        <div id="serviceContent" data-edit-route="{{ route('admin.airline-service.edit', ['id' => ':serviceId']) }}"
            class="">
            <form id="createsla">
                @csrf
                <script>
                    function capitalizeInput(element) {
                        element.value = element.value.toUpperCase();
                    }
                </script>
                <div class="row mt-5 mb-3">
                    <div class="col-2 no-left-padding">
                        <div class="input-group">
                            <input type="text" name="abbr" id="abbr" autocomplete="off" class="input rounded" value=""
                                 oninput="capitalizeInput(this)">
                            <label class="user-label" for="abbr">Abbrivation*</label>
                        </div>
                    </div>
                    <div class="col-2 no-left-padding">
                        <div class="input-group">
                            <input type="text" name="name" id="name" autocomplete="off" class="input rounded" value=""
                                 oninput="capitalizeInput(this)">
                            <label class="user-label" for="name">Name*</label>
                        </div>
                    </div>
                </div>

                <div class="row border-bottom border-dark pb-3">
                    <div class="col d-flex">
                        <label class="text-danger ps-2">Include all Station</label>
                        <div class="form-check form-check-inline h-20px ms-5 mt-1">
                            <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                name="include_all_stations" id="yes" value="yes">
                            <label class="form-check-label serviceLabel mt-2" for="yes">Yes</label>
                        </div>
                        <div class="form-check form-check-inline h-20px mt-1">
                            <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                name="include_all_stations" id="no" value="no">
                            <label class="form-check-label serviceLabel mt-2" for="no">No</label>
                        </div>
                    </div>
                </div>

                <div class="row tabLowerTrc1 rounded mt-5 mb-3 p-3">
                    <div class="col no-left-padding">
                        <div class="serviceHead d-flex mb-2">
                            <div class="w-150px">
                                <label class="serviceHeading">Arrival Services</label>
                            </div>
                            <div class="optionss ms-1 mt-1">
                                <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                        name="arrival_service" id="arrival_service_yes" value="1">
                                    <label class="form-check-label serviceLabel mt-2" for="arrival_service_yes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                        name="arrival_service" id="arrival_service_no" value="0">
                                    <label class="form-check-label serviceLabel mt-2" for="arrival_service_no">No</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3 no-left-padding">
                                <div class="input-group">
                                    <input type="number" name="arr_staff_req" autocomplete="off" class="input rounded"
                                        value="" >
                                    <label class="user-label">Staff Required</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-150px">Report Time</label>
                                    <input  type="number" name="arr_report_time" id="arr_report_time" autocomplete="off" min="0" class="input  rounded-start rounded-0 h-25px w-lg-70px">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton " for="arr_report_time">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2">
                                    <div class="form-check form-check-inline h-20px ms-1 mt-2">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="arr_report_time_check" id="before_arr_report_time_check" value="1">
                                        <label class="form-check-label serviceLabel w-150px mt-2"
                                            for="before_arr_report_time_check">Before Arrival</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 mt-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="arr_report_time_check" id="after_arr_report_time_check" value="0">
                                        <label class="form-check-label serviceLabel w-150px mt-2"
                                            for="after_arr_report_time_check">After Arrival</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3 no-left-padding">
                                <div class="input-group">
                                    <input type="number" name="arr_staff_min" autocomplete="off" class="input rounded"
                                        value="" >
                                    <label class="user-label">Staff Minimum</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-150px">Release Time</label>
                                    <input  type="number" min="0" name="arr_release_time" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-lg-70px">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2">
                                    <div class="form-check form-check-inline h-20px ms-1 mt-2">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="arr_release_time_check" id="arr_release_time_check" value="1">
                                        <label class="form-check-label serviceLabel w-150px mt-2"
                                            for="arr_release_time_check">Before Arrival</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 mt-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="arr_release_time_check" id="arr_release_time_check" value="0">
                                        <label class="form-check-label serviceLabel w-150px mt-2"
                                            for="arr_release_time_check">After Arrival</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row tabLowerTrc1 rounded mt-5 mb-3 p-3">
                    <div class="col no-left-padding">
                        <div class="serviceHead d-flex mb-2">
                            <div class="w-150px">
                                <label class="serviceHeading">Turnaround Services</label>
                            </div>
                            <div class="optionss ms-1 mt-1">
                                <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                        name="turnaround_service" id="turnaround_service_yes" value="1">
                                    <label class="form-check-label serviceLabel mt-2"
                                        for="turnaround_service_yes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                        name="turnaround_service" id="turnaround_service_no" value="0">
                                    <label class="form-check-label serviceLabel mt-2"
                                        for="turnaround_service_no">No</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3 no-left-padding">
                                <div class="input-group">
                                    <input type="number" name="turn_staff_req" autocomplete="off" class="input rounded"
                                        value="" >
                                    <label class="user-label">Staff Required</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-150px">Report Time</label>
                                    <input  type="number" min="0" name="turn_report_time" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-lg-70px">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2">
                                    <div class="form-check form-check-inline h-20px ms-1 mt-2">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="turn_report_time_check" id="turn_report_time_check" value="1">
                                        <label class="form-check-label serviceLabel w-150px mt-2"
                                            for="turn_report_time_check">Before Arrival</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 mt-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="turn_report_time_check" id="turn_report_time_check" value="0">
                                        <label class="form-check-label serviceLabel w-150px mt-2"
                                            for="turn_report_time_check">After Arrival</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3 no-left-padding">
                                <div class="input-group">
                                    <input type="number" name="turn_staff_min" autocomplete="off" class="input rounded"
                                        value="" >
                                    <label class="user-label">Staff Minimum</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-150px">Release Time</label>
                                    <input  type="number" min="0" name="turn_release_time" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-lg-70px">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2">
                                    <div class="form-check form-check-inline h-20px ms-1 mt-2">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="turn_release_time_check" id="turn_release_time_check_before"
                                            value="1">
                                        <label class="form-check-label serviceLabel w-150px mt-2"
                                            for="turn_release_time_check_before">Before Departure</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 mt-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="turn_release_time_check" id="turn_release_time_check_after" value="0">
                                        <label class="form-check-label serviceLabel w-150px mt-2"
                                            for="turn_release_time_check_after">After Departure</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row tabLowerTrc1 rounded mt-5 mb-3 p-3">
                    <div class="col no-left-padding">
                        <div class="serviceHead d-flex mb-2">
                            <div class="w-150px">
                                <label class="serviceHeading">Departure Services</label>
                            </div>
                            <div class="optionss ms-1 mt-1">
                                <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                        name="departure_service" id="departure_service_yes" value="1">
                                    <label class="form-check-label serviceLabel mt-2"
                                        for="departure_service_yes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                        name="departure_service" id="departure_service_no" value="0">
                                    <label class="form-check-label serviceLabel mt-2" for="departure_service_no">No</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3 no-left-padding">
                                <div class="input-group">
                                    <input type="number" name="dep_staff_req" autocomplete="off" class="input rounded"
                                        value="" >
                                    <label class="user-label">Staff Required</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-150px">Report Time</label>
                                    <input  type="number" min="0" name="dep_report_time" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-lg-70px">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2">
                                    <div class="form-check form-check-inline h-20px ms-1 mt-2">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="dep_report_time_check" id="dep_report_time_check" value="1">
                                        <label class="form-check-label serviceLabel w-150px mt-2"
                                            for="dep_report_time_check">Before Departure</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 mt-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="dep_report_time_check" id="dep_report_time_check" value="0">
                                        <label class="form-check-label serviceLabel w-150px mt-2"
                                            for="dep_report_time_check">After Departure</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3 no-left-padding">
                                <div class="input-group">
                                    <input type="number" name="dep_staff_min" autocomplete="off" class="input rounded"
                                        value="" >
                                    <label class="user-label">Staff Minimum</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-150px">Release Time</label>
                                    <input  type="number" min="0" name="dep_release_time" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-lg-70px">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2">
                                    <div class="form-check form-check-inline h-20px ms-1 mt-2">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="dep_release_time_check" id="dep_release_time_check" value="1">
                                        <label class="form-check-label serviceLabel w-150px mt-2"
                                            for="dep_release_time_check">Before Departure</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 mt-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="dep_release_time_check" id="dep_release_time_check" value="0">
                                        <label class="form-check-label serviceLabel w-150px mt-2"
                                            for="dep_release_time_check">After Departure</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <button class="submitButton w-100px" type="button" id="btnsla">Save Changes</button>

        </div>
    </div>

    @push("scripts")
        {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
        <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script> --}}

        <script>
            // $(".kt_datepicker_8").flatpickr({
            //     enableTime: true,
            //     noCalendar: true,
            //     dateFormat: "H:i",
            //     time_24hr: true,
            // });

            $(document).ready(function () {
                function getCurrentUTCTime() {
                    const now = new Date();
                    const hours = now.getUTCHours();
                    const minutes = now.getUTCMinutes();
                    const formattedHours = hours.toString().padStart(2, '0');
                    const formattedMinutes = minutes.toString().padStart(2, '0');
                    return `${formattedHours}:${formattedMinutes}`;
                }

                $('.getTimeButton').click(function () {
                    const utcTime = getCurrentUTCTime();
                    let parentDiv = $(this).parent();
                    parentDiv.find('.utcTimeInput').val(utcTime);
                });

                $("#btnsla").on("click", function () {
                    // Check specific fields for emptiness
                    var emptyFields = [];

                    if ($("#abbr").val() === '') {
                        emptyFields.push('Abbrivation');
                    }
                    if ($("#name").val() === '') {
                        emptyFields.push('Name');
                    }
                    if ($("input[name='include_all_stations']:checked").val() === undefined) {
                        emptyFields.push('Include All Stations');
                    }

                    if ($("input[name='arrival_service']:checked").val() === undefined && $("input[name='departure_service']:checked").val() === undefined && $("input[name='turnaround_service']:checked").val() === undefined) {
                        emptyFields.push('Arrival or Departure or Turnaround Service');
                    }

                    if (emptyFields.length > 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            html: 'Please fill in the following required fields:<br>' + emptyFields.join('<br>'),
                            showConfirmButton: false,
                            timer: 30000
                        });
                        return;
                    }

                    var formData = $("#createsla").serialize();

                    $.ajax({
                        type: "POST",
                        url: "{{ route('admin.services.store') }}",
                        data: formData,
                        success: function (response) {
                            // Handle success
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                showConfirmButton: false,
                                timer: 1500
                            }).then(function () {
                                window.location.href = response.redirect;
                            });
                        },
                        error: function (error) {
                            // Log the error to the console for debugging
                            console.error("Error:", error);

                            // Display a more detailed error message
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'An error occurred while processing your request. Please try again. ' + (error.responseJSON ? error.responseJSON.message : ''),
                                showConfirmButton: false,
                                timer: 5000
                            });
                        }
                    });
                });
            });
        </script>
    @endpush
</x-default-layout>

