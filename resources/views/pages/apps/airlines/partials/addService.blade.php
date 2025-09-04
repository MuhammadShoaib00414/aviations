<x-default-layout>

    @section('title')
        Add Service
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!} <!-- Initial message rendering if available -->
    </div>

    @section('breadcrumbs')
    @endsection

    @push('styles')
    @endpush

    <div class="card px-5 py-3">
        <div id="serviceContent" data-edit-route="{{ route('admin.airline-service.edit', ['id' => ':serviceId']) }}">
            <form id="createsla" class="p-2">
                @csrf
                <script>
                    function capitalizeInput(element) {
                        element.value = element.value.toUpperCase();
                    }
                </script>
                <div class="row mb-3 align-items-center">
                    <div class="col-2 ps-0">
                        <div class="input-group">
                            <input type="text" name="abbr" id="abbr" autocomplete="off" class="input rounded"
                                value="" oninput="capitalizeInput(this)">
                            <label class="user-label" for="abbr">Abbrivation*</label>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="input-group">
                            <input type="text" name="name" id="name" autocomplete="off" class="input rounded"
                                value="" oninput="capitalizeInput(this)">
                            <label class="user-label" for="name">Name*</label>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="input-group">
                            <select autocomplete="off" id="department_id" class="input rounded" name="department_id">
                                <option value="">Select Department</option>
                                @if ($departments->isNotEmpty())
                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}">{{ ucwords($department->name) }}</option>
                                    @endforeach

                                @endif
                            </select>
                            <label class="user-label" for="">Department</label>
                        </div>
                    </div>
                    <div class="col d-flex align-items-center justify-content-between pt-2">
                        <label class="text-danger ps-2">Include all Station</label>
                        <div class="form-check form-check-inline h-20px mx-1 mt-1 text-nowrap">
                            <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                name="include_all_stations" id="yes" value="yes">
                            <label class="form-check-label serviceLabel ms-n3" for="yes">Yes</label>
                        </div>
                        <div class="form-check form-check-inline h-20px mx-1 mt-1 text-nowrap">
                            <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                name="include_all_stations" id="no" value="no">
                            <label class="form-check-label serviceLabel ms-n3" for="no">No</label>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="input-group align-items-center">
                            <label class="w-60px" for="color">Color*</label>
                            <input type="color" name="color" id="color" value="">
                        </div>
                    </div>
                    <div class="col-1 pe-0">
                        <button
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center text-nowrap float-end me-0 btnsla"
                            type="button">Save <i class="fa-save fa-solid"></i></button>
                    </div>
                </div>
                <div class="row tabLowerTrc1 rounded mt-5 mb-3 p-1">
                    <div class="col">
                        <div class="serviceHead d-flex mb-2">
                            <div class="w-150px">
                                <label class="serviceHeading">Arrival Services</label>
                            </div>
                            <div class="optionss ms-1 mt-1">
                                <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                        name="arrival_service" id="arrival_service_yes" value="1">
                                    <label class="form-check-label serviceLabel" for="arrival_service_yes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                        name="arrival_service" id="arrival_service_no" value="0">
                                    <label class="form-check-label serviceLabel" for="arrival_service_no">No</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3">
                                <div class="input-group">
                                    <input type="number" name="arr_staff_req" autocomplete="off"
                                        class="input rounded w-250px" value="">
                                    <label class="user-label">Staff Required</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-150px">Report Time</label>
                                    <input type="number" name="arr_report_time" id="arr_report_time"
                                        autocomplete="off" min="0"
                                        class="input  rounded-start rounded-0 h-25px w-60px ms-1">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton "
                                        for="arr_report_time">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2 d-flex align-items-center">
                                    <div class="form-check form-check-inline h-20px ms-1 d-flex ps-8 mt-2">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="arr_report_type" id="arr_report_type_ba" value="Before Arrival">
                                        <label class="form-check-label serviceLabel w-100px text-nowrap"
                                            for="arr_report_type_ba">Before Arrival</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 d-flex ps-8 mt-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="arr_report_type" id="arr_report_type_aa" value="After Arrival">
                                        <label class="form-check-label serviceLabel w-100px text-nowrap"
                                            for="arr_report_type_aa">After Arrival</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="input-group">
                                    <input type="number" name="arr_staff_min" autocomplete="off"
                                        class="input rounded w-250px" value="">
                                    <label class="user-label">Staff Minimum</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-150px">Release Time</label>
                                    <input type="number" min="0" name="arr_release_time" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-60px ms-1">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2 d-flex align-items-center">
                                    <div class="form-check form-check-inline h-20px ms-1 d-flex ps-8 mt-2">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="arr_release_type" id="arr_release_type_ba" value="Before Arrival">
                                        <label class="form-check-label serviceLabel w-100px text-nowrap"
                                            for="arr_release_type_ba">Before Arrival</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 d-flex ps-8 mt-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="arr_release_type" id="arr_release_type_aa" value="After Arrival">
                                        <label class="form-check-label serviceLabel w-100px text-nowrap"
                                            for="arr_release_type_aa">After Arrival</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row tabLowerTrc1 rounded mt-5 mb-3 p-1">
                    <div class="col">
                        <div class="serviceHead d-flex mb-2">
                            <div class="w-150px">
                                <label class="serviceHeading">Turnaround Services</label>
                            </div>
                            <div class="optionss ms-1 mt-1">
                                <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                        name="turnaround_service" id="turnaround_service_yes" value="1">
                                    <label class="form-check-label serviceLabel"
                                        for="turnaround_service_yes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                        name="turnaround_service" id="turnaround_service_no" value="0">
                                    <label class="form-check-label serviceLabel"
                                        for="turnaround_service_no">No</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3">
                                <div class="input-group">
                                    <input type="number" name="turn_staff_req" autocomplete="off"
                                        class="input rounded w-250px" value="">
                                    <label class="user-label">Staff Required</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-150px">Report Time</label>
                                    <input type="number" min="0" name="turn_report_time" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-60px ms-1">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2 d-flex align-items-center">
                                    <div class="form-check form-check-inline h-20px ms-1 d-flex ps-8 mt-2">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="turn_report_type" id="turn_report_type_ba" value="Before Arrival">
                                        <label class="form-check-label serviceLabel w-100px text-nowrap"
                                            for="turn_report_type_ba">Before Arrival</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 d-flex ps-8 mt-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="turn_report_type" id="turn_report_type_aa" value="After Arrival">
                                        <label class="form-check-label serviceLabel w-100px text-nowrap"
                                            for="turn_report_type_aa">After Arrival</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="input-group">
                                    <input type="number" name="turn_staff_min" autocomplete="off"
                                        class="input rounded w-250px" value="">
                                    <label class="user-label">Staff Minimum</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-150px">Release Time</label>
                                    <input type="number" min="0" name="turn_release_time" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-60px ms-1">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2 d-flex align-items-center">
                                    <div class="form-check form-check-inline h-20px ms-1 d-flex ps-8 mt-2">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="turn_release_type" id="turn_release_type_bd"
                                            value="Before Departure">
                                        <label class="form-check-label serviceLabel w-100px text-nowrap"
                                            for="turn_release_type_bd">Before Departure</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 d-flex ps-8 mt-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="turn_release_type" id="turn_release_type_ad"
                                            value="After Departure">
                                        <label class="form-check-label serviceLabel w-100px text-nowrap"
                                            for="turn_release_type_ad">After Departure</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row tabLowerTrc1 rounded mt-5 mb-3 p-1">
                    <div class="col">
                        <div class="serviceHead d-flex mb-2">
                            <div class="w-150px">
                                <label class="serviceHeading">Departure Services</label>
                            </div>
                            <div class="optionss ms-1 mt-1">
                                <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                        name="departure_service" id="departure_service_yes" value="1">
                                    <label class="form-check-label serviceLabel"
                                        for="departure_service_yes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                        name="departure_service" id="departure_service_no" value="0">
                                    <label class="form-check-label serviceLabel" for="departure_service_no">No</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3">
                                <div class="input-group">
                                    <input type="number" name="dep_staff_req" autocomplete="off"
                                        class="input rounded w-250px" value="">
                                    <label class="user-label">Staff Required</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-150px">Report Time</label>
                                    <input type="number" min="0" name="dep_report_time" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-60px ms-1">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2 d-flex align-items-center">
                                    <div class="form-check form-check-inline h-20px ms-1 d-flex ps-8 mt-2">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="dep_report_type" id="dep_report_type_bd" value="Before Departure">
                                        <label class="form-check-label serviceLabel w-100px text-nowrap"
                                            for="dep_report_type_bd">Before Departure</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 d-flex ps-8 mt-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="dep_report_type" id="dep_report_type_ad" value="After Departure">
                                        <label class="form-check-label serviceLabel w-100px text-nowrap"
                                            for="dep_report_type_ad">After Departure</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="input-group">
                                    <input type="number" name="dep_staff_min" autocomplete="off"
                                        class="input rounded w-250px" value="">
                                    <label class="user-label">Staff Minimum</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-150px">Release Time</label>
                                    <input type="number" min="0" name="dep_release_time" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-60px ms-1">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2 d-flex align-items-center">
                                    <div class="form-check form-check-inline h-20px ms-1 d-flex ps-8 mt-2">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="dep_release_type" id="dep_release_type_bd"
                                            value="Before Departure">
                                        <label class="form-check-label serviceLabel w-100px text-nowrap"
                                            for="dep_release_type_bd">Before Departure</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 d-flex ps-8 mt-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="dep_release_type" id="dep_release_type_ad" value="After Departure">
                                        <label class="form-check-label serviceLabel w-100px text-nowrap"
                                            for="dep_release_type_ad">After Departure</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <button
                class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center text-nowrap float-end me-n1 btnsla"
                type="button">Save <i class="fa-save fa-solid"></i></button>

        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                function getCurrentUTCTime() {
                    const now = new Date();
                    const hours = now.getUTCHours();
                    const minutes = now.getUTCMinutes();
                    const formattedHours = hours.toString().padStart(2, '0');
                    const formattedMinutes = minutes.toString().padStart(2, '0');
                    return `${formattedHours}:${formattedMinutes}`;
                }

                $('#department_id').select2({
                    dropdownAutoWidth: true,

                });

                $('.getTimeButton').click(function() {
                    const utcTime = getCurrentUTCTime();
                    let parentDiv = $(this).parent();
                    parentDiv.find('.utcTimeInput').val(utcTime);
                });

                $(".btnsla").on("click", function() {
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

                    if ($("input[name='arrival_service']:checked").val() === undefined && $(
                            "input[name='departure_service']:checked").val() === undefined && $(
                            "input[name='turnaround_service']:checked").val() === undefined) {
                        emptyFields.push('Arrival or Departure or Turnaround Service');
                    }

                    if (emptyFields.length > 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            html: 'Please fill in the following required fields:<br>' + emptyFields
                                .join('<br>'),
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
                        success: function(response) {
                            if (response.success) {
                                $('#flash-message-container').html(response.flasher);
                                window.location.href = "{{ url('admin/airlines') }}";
                            }
                        },
                        error: function(error) {
                            console.error("Error:", error);
                            $('#flash-message-container').html(response.flasher);
                            // toastr.error('An error occurred while processing your request. Please try again. ' + (error.responseJSON ? error.responseJSON.message : ''));

                        }
                    });
                });
            });
        </script>
    @endpush
</x-default-layout>
