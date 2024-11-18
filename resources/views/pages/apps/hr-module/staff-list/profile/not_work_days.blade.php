<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://example.com/fontawesome/v6.5.2/js/fontawesome.js" data-auto-replace-svg="nest"></script>
<script src="https://example.com/fontawesome/v6.5.2/js/solid.js"></script>
<script src="https://example.com/fontawesome/v6.5.2/js/brands.js"></script>
{{ Form::model($userDetail, ['route' => ['hr.update.account'], 'method' => 'post', 'enctype' => 'multipart/form-data']) }}
@csrf
<div class="card-body">
    <div class="row ps-10">
        <div class="col-lg-2 col-sm-12">
            <div class="form-group">
                <strong><label class="col-form-label text-dark">{{ __('Day') }}</label></strong>
            </div>
        </div>

        <div class="col-lg-3 col-sm-12">
            <div class="form-group">
                <strong><label class="col-form-label text-dark">{{ __('From') }}</label></strong>
            </div>
        </div>

        <div class="col-lg-3 col-sm-12">
            <div class="form-group">
                <strong><label class="col-form-label text-dark">{{ __('To') }}</label></strong>
            </div>
        </div>
    </div>



    @php $currentDay = null; @endphp
    @foreach ($employeenotavailability as $availability)

        @if ($currentDay !== $availability->days)
            @php        $currentDay = $availability->days; @endphp
            <div class="row main-container ps-10">
                <div class="col-lg-2 col-sm-12">
                    <div class="form-group">
                        <label class="col-form-label text-dark">{{ ucfirst($availability->days) }}</label>
                    </div>
                </div>
                <div class="col-lg-9 col-sm-12 time-ranges">
        @endif
                <div class="row time-range my-2">
                    <div class="col-lg-4 col-sm-12">
                        <div class="form-group">
                            <input class="input rounded"
                                name="days[{{ $availability->days }}][{{ $availability->time_index }}][from]" type="text"
                                id="timePicker"
                                value="{{ old("days.{$availability->days}.{$availability->time_index}.from", $availability->from) }}"
                                autocomplete="off">
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        <div class="form-group">
                            <input class="input rounded" id="timePicker"
                                name="days[{{ $availability->days }}][{{ $availability->time_index }}][to]" type="text"
                                value="{{ old("days.{$availability->days}.{$availability->time_index}.to", $availability->to) }}"
                                autocomplete="off">
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        @if ($availability->time_index == 0)
                            <div class="d-flex align-items-center">
                                <div class="bg-transparent border-0 ms-1 add-time-range">
                                    <svg xmlns="http://www.w3.org/2000/svg" style="width: 23px; height: 23px;cursor: pointer;"
                                        viewBox="0 0 24 24" class="icon">
                                        <path
                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                            stroke-width="1.5"></path>
                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                    </svg>
                                </div>
                            </div>
                        @else
                            <div class="d-flex align-items-center">
                                <div class=" bg-transparent border-0 ms-1 remove-time-range">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                    </svg>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                @if ($loop->last || $availability->days !== $employeenotavailability[$loop->index + 1]->days)
                        </div>
                    </div>
                @endif
    @endforeach
    <hr class="ms-9 me-2">
    <div class="row ps-10 ">
        <div class="col-lg-2 col-sm-12">
            <div class="form-group">
                <strong><label class="col-form-label text-dark">{{ __('Date') }}</label></strong>
            </div>
        </div>
        <div class="col-lg-9 col-sm-12  date-range">
        <div class="container">
                <div class="row my-2 date-range-row">
                    @if (!empty($employeenotavailabilityDate) && count($employeenotavailabilityDate) > 0)
                        @foreach ($employeenotavailabilityDate as $index => $datetime)
                            <div class="col-lg-4 col-sm-12 mb-4">
                                <div class="form-group">
                                    <input class="input rounded datepicker" type="text" name="from_date_time[]"
                                        autocomplete="off" readonly="readonly" value="{{ $datetime->from_date_time }}">
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-12 mb-4">
                                <div class="form-group">
                                    <input class="input rounded datepicker" type="text" name="to_date_time[]" autocomplete="off"
                                        readonly="readonly" value="{{ $datetime->to_date_time }}">
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-12 mb-4">
                                <div class="d-flex align-items-center">
                                    @if ($index === count($employeenotavailabilityDate) - 1)
                                        <!-- Add Button -->
                                        <button class="bg-transparent border-0 ms-1 add-date-range" type="button">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                style="width: 23px; height: 23px; cursor: pointer;" viewBox="0 0 24 24"
                                                class="icon">
                                                <path
                                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                    stroke-width="1.5"></path>
                                                <path d="M8 12H16" stroke-width="1.5"></path>
                                                <path d="M12 16V8" stroke-width="1.5"></path>
                                            </svg>
                                        </button>
                                    @else
                                        <!-- Remove Button -->
                                        <button class="bg-transparent border-0 ms-1 remove-date-range" type="button">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @else
                        <!-- Render Empty Fields If employeenotavailabilityDate is Null -->
                        <div class="col-lg-4 col-sm-12 mb-4">
                            <div class="form-group">
                                <input class="input rounded datepicker" type="text" name="from_date_time[]"
                                    autocomplete="off" readonly="readonly" value="">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12 mb-4">
                            <div class="form-group">
                                <input class="input rounded datepicker" type="text" name="to_date_time[]" autocomplete="off"
                                    readonly="readonly" value="">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12 mb-4">
                            <div class="d-flex align-items-center">
                                <!-- Add Button -->
                                <button class="bg-transparent border-0 ms-1 add-date-range" type="button">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        style="width: 23px; height: 23px; cursor: pointer;" viewBox="0 0 24 24"
                                        class="icon">
                                        <path
                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                            stroke-width="1.5"></path>
                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <input type="hidden" name="email" id="email" value="{{ $userDetail->email }}">
            <input type="hidden" name="staff_id" id="staff_id" value="{{ $userDetail->id }}">
            <input type="hidden" name="user_profile" value="not_work_availability">
            <div class="col-lg-12 text-end">
                <input type="submit" value="{{ __('Save Changes') }}" class="submitButton submitButton-green"
                    style="width: 8rem !important">
            </div>
        </div>
    </div>


    </form>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>
        $(document).ready(function () {
            function initializeFlatpickr(selector) {
                $(selector).flatpickr({
                    enableTime: true,
                    noCalendar: true,
                    dateFormat: "H:i", // 24-hour format
                    time_24hr: true
                });
            }

            // Initialize Flatpickr on existing elements
            initializeFlatpickr('.time-range input[type="text"]');

            $(document).on('click', '.add-time-range', function () {
                var mainContainer = $(this).parents('.main-container');
                var timeRangesContainer = mainContainer.find('.time-ranges');
                var timeRangeContainer = timeRangesContainer.find('.time-range');
                var day = mainContainer.find('.col-form-label').text().trim().toLowerCase();
                var timeIndex = timeRangeContainer.length;
                if (timeIndex <= 3) {
                    var timeRangeTemplate = `
                    <div class="row time-range my-2">
                        <div class="col-lg-4 col-sm-12">
                            <div class="form-group">
                                <input class="input rounded time-picker"  id="timePicker" name="days[${day}][${timeIndex}][from]" type="text" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="form-group">
                                <input class="input rounded time-picker"  id="timePicker" name="days[${day}][${timeIndex}][to]" type="text" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                                            <button class=" bg-transparent border-0 ms-1 remove-time-range" type="submit">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                        </svg>
                    </button>                        </div>
                    </div>
                `;
                    timeRangesContainer.last().append(timeRangeTemplate);
                    initializeFlatpickr(timeRangesContainer.find('.time-picker'));
                } else {
                    // show_toastr('error', 'Limit 3 add another time range not allowed!');
                    alert('Limit 3 add another time range not allowed!');
                }
            });

            $(document).on('click', '.remove-time-range', function () {
                $(this).closest('.time-range').remove();
            });

        });
        document.addEventListener("DOMContentLoaded", function () {
            flatpickr("#timePicker", {
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i", // 24-hour format
                time_24hr: true
            });
        });



        // Add date range functionality with a limit of 3
        // Function to initialize datepickers
        function initializeDatepickers() {
            // Assuming you're using a library like jQuery UI Datepicker or flatpickr
            // Example: Flatpickr Initialization
            // flatpickr(".datepicker", {
            //     dateFormat: "Y-m-d", // Example format
            // });
            $('.datepicker').datetimepicker({
                format: 'Y-m-d',
                timepicker: false
            });

        }

        // Event delegation for dynamic rows
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.querySelector('.date-range-row');

            // Add new row
            container.addEventListener('click', function (e) {
                if (e.target.closest('.add-date-range')) {
                    const newRow = `
            <div class="row time-range my-2">
                <div class="col-lg-4 col-sm-12 mb-4">
                    <div class="form-group">
                        <input class="input rounded datepicker" 
                               type="text" 
                               name="from_date_time[]" 
                               autocomplete="off" 
                               readonly="readonly" 
                               value="">
                    </div>
                </div>
                <div class="col-lg-4 col-sm-12 mb-4">
                    <div class="form-group">
                        <input class="input rounded datepicker" 
                               type="text" 
                               name="to_date_time[]" 
                               autocomplete="off" 
                               readonly="readonly" 
                               value="">
                    </div>
                </div>
                <div class="col-lg-4 col-sm-12 mb-4">
                    <div class="d-flex align-items-center">
                        <button class="bg-transparent border-0 ms-1 remove-date-range" type="button">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>`;
                    container.insertAdjacentHTML('beforeend', newRow);

                    // Reinitialize datepickers for new inputs
                    initializeDatepickers();
                }
            });

            // Remove specific row
            container.addEventListener('click', function (e) {
                if (e.target.closest('.remove-date-range')) {
                    const removeButton = e.target.closest('.remove-date-range');
                    const rowToRemove = removeButton.closest('.row.my-2'); // Get the row to remove
                    if (rowToRemove) {
                        rowToRemove.remove();
                    }
                }
            });

            // Function to initialize datepickers
            function initializeDatepickers() {
                // Assuming you're using a specific date picker library like flatpickr
                document.querySelectorAll('.datepicker').forEach(function (input) {
                    if (!input._flatpickr) { // Avoid reinitialization
                        $('.datepicker').datetimepicker({
                            format: 'Y-m-d',
                            timepicker: false
                        });

                    }
                });
                console.log('Datepickers initialized!');
            }

            // Initial datepicker initialization
            initializeDatepickers();
        });

        // $(document).ready(function () {
        //     function initializeFlatpickr(selector) {
        //         $(selector).flatpickr({
        //             enableTime: true,
        //             noCalendar: true,
        //             dateFormat: "H:i", // 24-hour format
        //             time_24hr: true
        //         });
        //     }

        //     // Initialize Flatpickr on existing elements
        //     initializeFlatpickr('.date-range input[type="text"]');

        //     // Add time range functionality
        //     $(document).on('click', '.add-date-range', function () {
        //         var mainContainer = $(this).closest('.row');
        //         var timeRangesContainer = mainContainer.find('.date-ranges');
        //         var timeRangeContainer = timeRangesContainer.find('.date-range');
        //         var timeIndex = timeRangeContainer.length;

        //         // Limit to 3 time ranges
        //         if (timeIndex >= 3) {
        //             alert('Limit reached: You can add up to 3 time ranges only!');
        //             return;
        //         }

        //         // Add a new time range
        //         var timeRangeTemplate = `
        // <div class="row date-range my-2">
        //     <div class="col-lg-4 col-sm-12">
        //         <div class="form-group">
        //             <input class="input rounded datepicker" type="text" autocomplete="off">
        //         </div>
        //     </div>
        //     <div class="col-lg-4 col-sm-12">
        //         <div class="form-group">
        //             <input class="input rounded datepicker" type="text" autocomplete="off">
        //         </div>
        //     </div>
        //     <div class="col-lg-4 col-sm-12">
        //         <button class="bg-transparent border-0 ms-1 remove-date-range" type="button">
        //             <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
        //                 <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
        //             </svg>
        //         </button>
        //     </div>
        // </div>
        // `;

        //         timeRangesContainer.append(timeRangeTemplate);

        //         // Initialize Flatpickr for the newly added inputs
        //         initializeFlatpickr(timeRangesContainer.find('.datepicker').last());
        //     });

        //     // Remove time range functionality
        //     $(document).on('click', '.remove-date-range', function () {
        //         $(this).closest('.date-range').remove();
        //     });
        // });


    </script>