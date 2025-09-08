<x-default-layout>
    @section('title')
        Edit Service
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!} <!-- Initial message rendering if available -->
    </div>

    @section('breadcrumbs')
    @endsection

    @push('styles')
    @endpush

    <div class="card px-5 py-3">
        <div id="serviceContent" data-edit-route="{{ route('admin.services.create', ['id' => ':serviceId']) }}">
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
                            <input type="text" name="abbr" autocomplete="off" class="input rounded"
                                value="{{ $service->abbr }}" required="" oninput="capitalizeInput(this)">
                            <label class="user-label">Abbrivation*</label>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="input-group">
                            <input type="text" name="name" autocomplete="off" class="input rounded"
                                value="{{ $service->name }}" required="" oninput="capitalizeInput(this)">
                            <label class="user-label">Name*</label>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="input-group">
                            <select autocomplete="off" id="department_id" class="input rounded" name="department_id">
                                <option value="">Select Department</option>
                                @if ($departments->isNotEmpty())
                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}"
                                            {{ $service->department_id == $department->id ? 'selected' : '' }}>
                                            {{ ucwords($department->name) }}</option>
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
                                name="include_all_stations" {{ $service->include_all_stations == 1 ? 'checked' : '' }}
                                id="yes" value="yes">
                            <label class="form-check-label serviceLabel ms-n3" for="yes">Yes</label>
                        </div>
                        <div class="form-check form-check-inline h-20px mx-1 mt-1 text-nowrap">
                            <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                name="include_all_stations" {{ $service->include_all_stations == 0 ? 'checked' : '' }}
                                id="no" value="no">
                            <label class="form-check-label serviceLabel ms-n3" for="no">No</label>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="input-group align-items-center">
                            <label class="w-60px" for="color">Color*</label>
                            <input type="color" name="color" id="color" value="{{ $service->color }}">
                        </div>
                    </div>
                    <div class="col-1 pe-0">
                        <button
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center text-nowrap w-115px px-1 float-end me-0 btnsla"
                            type="button">Save Changes<i class="fa-save fa-solid"></i></button>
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
                                        name="arrival_service" id="arrival_service_yes"
                                        {{ $service->arrival_service == 1 ? 'checked' : '' }} value="1">
                                    <label class="form-check-label serviceLabel" for="arrival_service_yes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                        name="arrival_service" id="arrival_service_no"
                                        {{ $service->arrival_service == 0 ? 'checked' : '' }} value="0">
                                    <label class="form-check-label serviceLabel" for="arrival_service_no">No</label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-3">
                                <div class="input-group">
                                    <input type="number" name="arr_staff_req" autocomplete="off" class="input rounded"
                                        value="{{ $service->arr_staff_req }}">
                                    <label class="user-label">Staff Required</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-150px">Report Time</label>
                                    <input type="number" name="arr_report_time"
                                        value="{{ $service->arr_report_time }}" id="arr_report_time"
                                        autocomplete="off" min="0"
                                        class="input  rounded-start rounded-0 h-25px w-60px">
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
                                            name="arr_report_type"
                                            {{ $service->arr_report_type == 'Before Arrival' ? 'checked' : '' }}
                                            id="arr_report_type_ba" value="Before Arrival">
                                        <label class="fform-check-label serviceLabel w-100px text-nowrap"
                                            for="arr_report_type_ba">Before Arrival</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 d-flex ps-8 mt-2">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="arr_report_type"
                                            {{ $service->arr_report_type == 'After Arrival' ? 'checked' : '' }}
                                            id="arr_report_type_aa" value="After Arrival">
                                        <label class="fform-check-label serviceLabel w-100px text-nowrap"
                                            for="arr_report_type_aa">After Arrival</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="input-group">
                                    <input type="number" name="arr_staff_min" autocomplete="off"
                                        class="input rounded" value="{{ $service->arr_staff_min }}">
                                    <label class="user-label">Staff Minimum</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-150px">Release Time</label>
                                    <input type="number" min="0" value="{{ $service->arr_release_time }}"
                                        name="arr_release_time" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-60px">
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
                                            name="arr_release_type"
                                            {{ $service->arr_release_type == 'Before Arrival' ? 'checked' : '' }}
                                            id="arr_release_type_ba" value="Before Arrival">
                                        <label class="fform-check-label serviceLabel w-100px text-nowrap"
                                            for="arr_release_type_ba">Before Arrival</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 d-flex ps-8 mt-2">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="arr_release_type"
                                            {{ $service->arr_release_type == 'After Arrival' ? 'checked' : '' }}
                                            id="arr_release_type_aa" value="After Arrival">
                                        <label class="fform-check-label serviceLabel w-100px text-nowrap"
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
                                        name="turnaround_service"
                                        {{ $service->turnaround_service == 1 ? 'checked' : '' }}
                                        id="turnaround_service_yes" value="1">
                                    <label class="form-check-label serviceLabel"
                                        for="turnaround_service_yes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                        name="turnaround_service"
                                        {{ $service->turnaround_service == 0 ? 'checked' : '' }}
                                        id="turnaround_service_no" value="0">
                                    <label class="form-check-label serviceLabel"
                                        for="turnaround_service_no">No</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3">
                                <div class="input-group">
                                    <input type="number" name="turn_staff_req" autocomplete="off"
                                        class="input rounded" value="{{ $service->turn_staff_req }}">
                                    <label class="user-label">Staff Required</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-150px">Report Time</label>
                                    <input type="number" min="0" value="{{ $service->turn_report_time }}"
                                        name="turn_report_time" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-60px">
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
                                            name="turn_report_type"
                                            {{ $service->turn_report_type == 'Before Arrival' ? 'checked' : '' }}
                                            id="turn_report_type_ba" value="Before Arrival">
                                        <label class="fform-check-label serviceLabel w-100px text-nowrap"
                                            for="turn_report_type_ba">Before Arrival</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 d-flex ps-8 mt-2">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="turn_report_type"
                                            {{ $service->turn_report_type == 'After Arrival' ? 'checked' : '' }}
                                            id="turn_report_type_aa" value="After Arrival">
                                        <label class="fform-check-label serviceLabel w-100px text-nowrap"
                                            for="turn_report_type_aa">After Arrival</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="input-group">
                                    <input type="number" name="turn_staff_min" autocomplete="off"
                                        class="input rounded" value="{{ $service->turn_staff_min }}">
                                    <label class="user-label">Staff Minimum</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-150px">Release Time</label>
                                    <input type="number" min="0" value="{{ $service->turn_release_time }}"
                                        name="turn_release_time" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-60px">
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
                                            name="turn_release_type"
                                            {{ $service->turn_release_type == 'Before Departure' ? 'checked' : '' }}
                                            id="turn_release_type_bd" value="Before Departure">
                                        <label class="fform-check-label serviceLabel w-100px text-nowrap"
                                            for="turn_release_type_bd">Before Departure</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 d-flex ps-8 mt-2">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="turn_release_type"
                                            {{ $service->turn_release_type == 'After Departure' ? 'checked' : '' }}
                                            id="turn_release_type_ad" value="After Departure">
                                        <label class="fform-check-label serviceLabel w-100px text-nowrap"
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
                                        name="departure_service"
                                        {{ $service->departure_service == 1 ? 'checked' : '' }}
                                        id="departure_service_yes" value="1">
                                    <label class="form-check-label serviceLabel"
                                        for="departure_service_yes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                        name="departure_service"
                                        {{ $service->departure_service == 0 ? 'checked' : '' }}id="departure_service_no"
                                        value="0">
                                    <label class="form-check-label serviceLabel" for="departure_service_no">No</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3">
                                <div class="input-group">
                                    <input type="number" name="dep_staff_req" autocomplete="off"
                                        class="input rounded" value="{{ $service->dep_staff_req }}">
                                    <label class="user-label">Staff Required</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-150px">Report Time</label>
                                    <input type="number" min="0" value="{{ $service->dep_report_time }}"
                                        name="dep_report_time" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-60px">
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
                                            name="dep_report_type"
                                            {{ $service->dep_report_type == 'Before Departure' ? 'checked' : '' }}
                                            id="dep_report_type_bd" value="Before Departure">
                                        <label class="fform-check-label serviceLabel w-100px text-nowrap"
                                            for="dep_report_type_bd">Before Departure</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 d-flex ps-8 mt-2">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="dep_report_type"
                                            {{ $service->dep_report_type == 'After Departure' ? 'checked' : '' }}
                                            id="dep_report_type_ad" value="After Departure">
                                        <label class="fform-check-label serviceLabel w-100px text-nowrap"
                                            for="dep_report_type_ad">After Departure</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="input-group">
                                    <input type="number" name="dep_staff_min" autocomplete="off"
                                        class="input rounded" value="{{ $service->dep_staff_min }}">
                                    <label class="user-label">Staff Minimum</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-150px">Release Time</label>
                                    <input type="number" min="0" value="{{ $service->dep_release_time }}"
                                        name="dep_release_time" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-60px">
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
                                            name="dep_release_type"
                                            {{ $service->dep_release_type == 'Before Departure' ? 'checked' : '' }}
                                            id="dep_release_type_bd" value="Before Departure">
                                        <label class="fform-check-label serviceLabel w-100px text-nowrap"
                                            for="dep_release_type_bd">Before Departure</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 d-flex ps-8 mt-2">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="dep_release_type"
                                            {{ $service->dep_release_type == 'After Departure' ? 'checked' : '' }}
                                            id="dep_release_type_ad" value="After Departure">
                                        <label class="fform-check-label serviceLabel w-100px text-nowrap"
                                            for="dep_release_type_ad">After Departure</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
        </form>
        <div class="d-flex justify-content-end">
            <button
                class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center text-nowrap w-115px px-1 float-end me-n1 btnsla"
                type="button">Save Changes<i class="fa-save fa-solid"></i></button>
        </div>

    </div>
    </div>

    @push('scripts')
        <script>
            $(".kt_datepicker_8").flatpickr({
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
                time_24hr: true,
            });
            $(document).ready(function() {

                $('#department_id').select2({
                    dropdownAutoWidth: true,

                });
                
                // Assuming you've passed the service data to the view and it's available in the $service variable
                // var serviceData = {!! json_encode($service) !!};


                // // Populate the form with existing data
                // $('input[name="abbr"]').val(serviceData.abbr);
                // $('input[name="name"]').val(serviceData.name);

                // // Populate include_all_stations radio buttons
                // $('input[name="include_all_stations"][value="' + serviceData.include_all_stations + '"]').prop('checked', true);

                // // Populate Arrival Services
                // $('input[name="arrival_service"][value="' + serviceData.arrival_service + '"]').prop('checked', true);
                // $('input[name="arr_staff_req"]').val(serviceData.arr_staff_req);
                // $('input[name="arr_staff_min"]').val(serviceData.arr_staff_min);
                // $('input[name="arr_report_time"]').val(serviceData.arr_report_time);
                // $('input[name="arr_release_time"]').val(serviceData.arr_release_time);
                // $('input[name="arr_report_time_check"][value="' + serviceData.arr_report_time_check + '"]').prop('checked', true);
                // $('input[name="arr_release_time_check"][value="' + serviceData.arr_release_time_check + '"]').prop('checked', true);

                // // Populate Turnaround Services
                // $('input[name="turnaround_service"][value="' + serviceData.turnaround_service + '"]').prop('checked', true);
                // $('input[name="turn_staff_req"]').val(serviceData.turn_staff_req);
                // $('input[name="turn_staff_min"]').val(serviceData.turn_staff_min);
                // $('input[name="turn_report_time"]').val(serviceData.turn_report_time);
                // $('input[name="turn_release_time"]').val(serviceData.turn_release_time);
                // $('input[name="turn_report_time_check"][value="' + serviceData.turn_report_time_check + '"]').prop('checked', true);
                // $('input[name="turn_release_time_check"][value="' + serviceData.turn_release_time_check + '"]').prop('checked', true);

                // // Populate Departure Services
                // $('input[name="departure_service"][value="' + serviceData.departure_service + '"]').prop('checked', true);
                // $('input[name="dep_staff_req"]').val(serviceData.dep_staff_req);
                // $('input[name="dep_staff_min"]').val(serviceData.dep_staff_min);
                // $('input[name="dep_report_time"]').val(serviceData.dep_report_time);
                // $('input[name="dep_release_time"]').val(serviceData.dep_release_time);
                // $('input[name="dep_report_time_check"][value="' + serviceData.dep_report_time_check + '"]').prop('checked', true);
                // $('input[name="dep_release_time_check"][value="' + serviceData.dep_release_time_check + '"]').prop('checked', true);

                // Add any other JavaScript logic for dynamic behavior
            });

            $(document).ready(function() {
                function getCurrentUTCTime() {
                    const now = new Date();
                    const hours = now.getUTCHours();
                    const minutes = now.getUTCMinutes();
                    const formattedHours = hours.toString().padStart(2, '0');
                    const formattedMinutes = minutes.toString().padStart(2, '0');
                    return `${formattedHours}:${formattedMinutes}`;
                }

                $('.getTimeButton').click(function() {
                    const utcTime = getCurrentUTCTime();
                    let parentDiv = $(this).parent();
                    parentDiv.find('.utcTimeInput').val(utcTime);
                });

                $(document).ready(function() {
                    $(".btnsla").on("click", function() {
                        var formData = $("#createsla").serialize() + "&id={{ $service->id }}";
                        $.ajax({
                            type: "POST",
                            url: "{{ route('admin.services.store') }}",
                            data: formData,
                            success: function(response) {
                                if (response.success) {
                                    $('#flash-message-container').html(response.flasher);
                                    window.location.href = "{{ url('admin/airlines') }}";
                                }
                                // Swal.fire({
                                //     icon: 'success',
                                //     title: 'Successss',
                                //     text: response.message,
                                //     showConfirmButton: false,
                                //     timer: 1500
                                // }).then(function() {
                                //
                                //     window.location.href = response.redirect;
                                // });
                            },
                            error: function(error) {
                                $('#flash-message-container').html(response.flasher);
                                // console.log(error);
                                // Swal.fire({
                                //     icon: 'error',
                                //     title: 'Error',
                                //     text: 'An error occurred while processing your request. Please try again.',
                                //     showConfirmButton: false,
                                //     timer: 1500
                                // });
                            }
                        });
                    });
                });
            });
        </script>
    @endpush
</x-default-layout>
