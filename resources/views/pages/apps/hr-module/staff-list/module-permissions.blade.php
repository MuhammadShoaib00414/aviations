<link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />

<div id="flash-message-container">
    {!! Flasher::render() !!}
</div>
<div class="row">
    <div class="col-xl-12">
        <div class="card p-5">
            <div class="card-body p-0">


                @can('Permissions Airline/Airport Create')
                    <form id="selectionForm">
                        <div class="row pb-3">
                            <!-- Airline Dropdown -->
                            <div class="col-lg-2 col-sm-6 mx-2">
                                <label class="ps-2">Airline</label>
                                <div class="d-flex">
                                    <div class="input-group justify-content-center">
                                        <select autocomplete="off" class="input rounded h-30px"
                                            onchange="fetchAirportsByAirlines()" name="airline_id[]"
                                            data-close-on-select="false" data-placeholder="Select Options"
                                            data-allow-clear="true" id="airline-select" multiple="multiple">
                                            <option value="select-all" class="airline-option">select all</option>
                                            @foreach ($airlines as $airline)
                                                <option value="{{ $airline->id }}" class="airline-option"
                                                    data-icao="{{ $airline->icao }}" data-name="{{ $airline->name }}"
                                                    data-iata="{{ empty($airline->iata) ? ' ' : $airline->iata }}">
                                                    <span>{{ empty($airline->iata) ? ' ' : $airline->iata }}</span> |
                                                    <span>{{ $airline->icao }}</span> | {{ $airline->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                    </div>
                                </div>
                            </div>

                            <!-- Airport Dropdown -->
                            <div class="col-lg-2 col-sm-6 mx-2  ">
                                <label class="ps-2">Airport</label>
                                <div class="airport-dropdown"></div>
                                <div class="d-flex airport-dropdown-hide">
                                    <div class="input-group justify-content-center">
                                        <select class="input rounded h-30px" id="airport-select" name="airport_id[]"
                                            onchange="fetchAirlinesByAirports()" data-close-on-select="false"
                                            data-placeholder="Select Airport" data-allow-clear="true" multiple="multiple">
                                            <option value="select-all">Select All</option>
                                            @foreach ($handlingairports as $codes)
                                                <option value="{{ $codes->id }}" data-icao="{{ $codes->icao_code }}"
                                                    data-iata="{{ $codes->iata_code }}">
                                                    {{ $codes->iata_code }} | {{ $codes->icao_code }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="col-1 mt-5">

                                <button type="submit" id="submitSelection"
                                    class="submitButton py-3 mt-2 mb-1 submitButton-green d-flex justify-content-between align-items-center w-95px float-end me-0">
                                    Allocate
                                    <i class="fa-save fa-solid"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                @endcan




                {{-- <div class="row">
                    <div class="col-xl-12">
                        <div class="data-tables table-responsive align-middle">
                            <table class="table tableStandard table-bordered border-dark mt-0 align-middle"
                                id="modulePermissionTable">
                                <thead>
                                    <tr>
                                        <th class="align-middle">No</th>
                                        <th class="align-middle">Airline</th>
                                        <th class="align-middle">Airports</th>
                                        <th class="align-middle">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="sortableTableBody">

                                </tbody>
                            </table>

                        </div>
                    </div>
                </div> --}}
                <div class="dragCard">
                    <div class="d-flex justify-content-end">
                        <button type="button" id="prioritySaveBtn"
                            class="submitButton py-3 mt-3 mb-1 submitButton-green d-flex justify-content-between align-items-center w-95px float-end me-0">
                            Save
                            <i class="fa-save fa-solid"></i>
                        </button>
                    </div>
                    <div class="row p-4 shadow-sm sortable-cards mt-4 general-cards" data-priority="general">
                        <p class="fw-bold">General</p>
                        @if ($employeeAirlineAirport->isNotEmpty())
                            @foreach ($employeeAirlineAirport as $item)
                                <div class="col-lg-3 airline-card" data-id="{{ $item->id }}">
                                    <div
                                        class="card-item p-3 mb-3 bg-white shadow-sm rounded-3 d-flex justify-content-between align-items-center border border-light hover-card">
                                        <div>
                                            <div class="text-dark fw-semibold">
                                                <div class="airline-option"
                                                    style="display: inline-flex; align-items: center;  gap: 3px; width:fit-content;text-wrap:nowrap">
                                                    <span>{{ $item?->airline?->iata ?? '' }}</span>
                                                    <span>|</span>
                                                    <span>{{ $item?->airline?->icao ?? '' }}</span>
                                                    <span>|</span>
                                                    <span>{{ $item?->airline?->name ?? '' }}</span>
                                                </div>
                                            </div>
                                            <div class="mt-2 d-flex gap-2">
                                                <span
                                                    class="badge oceanBg text-light">{{ $item?->airport?->iata_code ?? '' }}</span>
                                                <span class="badge bg-primary-active text-light">SLA:
                                                    {{ $employeePermissionService->getAuthorizedSLA($item->employee_id, $item->airline_id, $item->airport_id)->count() ?? 0 }}</span>
                                            </div>
                                        </div>
                                        <button data-id="{{ $item->id }}"
                                            class="btn btn-outline-danger btn-sm rounded px-2 deleteBtn AirportDeleteBtn">Delete</button>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                    <div class="row p-4 shadow-sm sortable-cards mt-4 priority-cards" id="first-priority"
                        data-priority="1">
                        <p class="fw-bold">Priority 1</p>
                        <div class="empty-text text-muted mb-7 text-center w-100">Drag and Drop airline to set the
                            priority
                        </div>
                        @if ($employeeFirstPriorityAirlineAirport->isNotEmpty())
                            @foreach ($employeeFirstPriorityAirlineAirport as $item)
                                <div class="col-lg-4 airline-card" data-id="{{ $item->id }}">
                                    <div
                                        class="card-item p-3 mb-3 bg-white shadow-sm rounded-3 d-flex justify-content-between align-items-center border border-light hover-card">
                                        <div>
                                            <div class="text-dark fw-semibold">
                                                <div class="airline-option"
                                                    style="display: inline-flex; align-items: center;  gap: 3px; width:fit-content;text-wrap:nowrap">
                                                    <span>{{ $item?->airline?->iata ?? '' }}</span>
                                                    <span>|</span>
                                                    <span>{{ $item?->airline?->icao ?? '' }}</span>
                                                    <span>|</span>
                                                    <span>{{ $item?->airline?->name ?? '' }}</span>
                                                </div>
                                            </div>
                                            <div class="mt-2 d-flex gap-2">
                                                <span
                                                    class="badge oceanBg text-light">{{ $item?->airport?->iata_code ?? '' }}</span>
                                                <span class="badge bg-primary-active text-light">SLA: {{ $employeePermissionService->getAuthorizedSLA($item->employee_id, $item->airline_id, $item->airport_id)->count() ?? 0 }}</span>
                                            </div>
                                        </div>
                                        <button data-id="{{ $item->id }}"
                                            class="btn btn-outline-danger btn-sm rounded px-2 deleteBtn AirportDeleteBtn">Delete</button>
                                    </div>
                                </div>
                            @endforeach

                        @endif
                    </div>
                    <div class="row p-4 shadow-sm sortable-cards mt-4 priority-cards" id="second-priority"
                        data-priority="2">
                        <p class="fw-bold">Priority 2</p>
                        <div class="empty-text text-muted mb-7 text-center w-100">Drag and Drop airline to set the
                            priority
                        </div>
                        @if ($employeeSecondPriorityAirlineAirport->isNotEmpty())
                            @foreach ($employeeSecondPriorityAirlineAirport as $item)
                                <div class="col-lg-4 airline-card" data-id="{{ $item->id }}">
                                    <div
                                        class="card-item p-3 mb-3 bg-white shadow-sm rounded-3 d-flex justify-content-between align-items-center border border-light hover-card">
                                        <div>
                                            <div class="text-dark fw-semibold">
                                                <div class="airline-option"
                                                    style="display: inline-flex; align-items: center;  gap: 3px; width:fit-content;text-wrap:nowrap">
                                                    <span>{{ $item?->airline?->iata ?? '' }}</span>
                                                    <span>|</span>
                                                    <span>{{ $item?->airline?->icao ?? '' }}</span>
                                                    <span>|</span>
                                                    <span>{{ $item?->airline?->name ?? '' }}</span>
                                                </div>
                                            </div>
                                            <div class="mt-2 d-flex gap-2">
                                                <span
                                                    class="badge oceanBg text-light">{{ $item?->airport?->iata_code ?? '' }}</span>
                                                <span class="badge bg-primary-active text-light">SLA: {{ $employeePermissionService->getAuthorizedSLA($item->employee_id, $item->airline_id, $item->airport_id)->count() ?? 0 }}</span>
                                            </div>
                                        </div>
                                        <button data-id="{{ $item->id }}"
                                            class="btn btn-outline-danger btn-sm rounded px-2 deleteBtn AirportDeleteBtn">Delete</button>
                                    </div>
                                </div>
                            @endforeach

                        @endif
                    </div>
                    <div class="row p-4 shadow-sm sortable-cards mt-4 priority-cards" id="third-priority"
                        data-priority="3">
                        <p class="fw-bold">Priority 3</p>
                        <div class="empty-text text-muted mb-7 text-center w-100">Drag and Drop airline to set the
                            priority
                        </div>
                        @if ($employeeThirdPriorityAirlineAirport->isNotEmpty())
                            @foreach ($employeeThirdPriorityAirlineAirport as $item)
                                <div class="col-lg-4 airline-card" data-id="{{ $item->id }}">
                                    <div
                                        class="card-item p-3 mb-3 bg-white shadow-sm rounded-3 d-flex justify-content-between align-items-center border border-light hover-card">
                                        <div>
                                            <div class="text-dark fw-semibold">
                                                <div class="airline-option"
                                                    style="display: inline-flex; align-items: center;  gap: 3px; width:fit-content;text-wrap:nowrap">
                                                    <span>{{ $item?->airline?->iata ?? '' }}</span>
                                                    <span>|</span>
                                                    <span>{{ $item?->airline?->icao ?? '' }}</span>
                                                    <span>|</span>
                                                    <span>{{ $item?->airline?->name ?? '' }}</span>
                                                </div>
                                            </div>
                                            <div class="mt-2 d-flex gap-2">
                                                <span
                                                    class="badge oceanBg text-light">{{ $item?->airport?->iata_code ?? '' }}</span>
                                                <span class="badge bg-primary-active text-light">SLA: {{ $employeePermissionService->getAuthorizedSLA($item->employee_id, $item->airline_id, $item->airport_id)->count() ?? 0 }}</span>
                                            </div>
                                        </div>
                                        <button data-id="{{ $item->id }}"
                                            class="btn btn-outline-danger btn-sm rounded px-2 deleteBtn AirportDeleteBtn">Delete</button>
                                    </div>
                                </div>
                            @endforeach

                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
    <script src="{{ asset('datetimepicker/jquery.datetimepicker.full.min.js') }}"></script>
    <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
    <script>
        $(function() {
            function toggleEmptyText(container) {
                let $container = $(container);
                let hasCards = $container.children(".col-lg-3, .col-lg-4").length > 0;
                $container.find(".empty-text").toggle(!hasCards);
            }

            $(".sortable-cards").sortable({
                connectWith: ".sortable-cards",
                items: ".col-lg-3, .col-lg-4",
                placeholder: "ui-sortable-placeholder",
                tolerance: "pointer",

                start: function(event, ui) {
                    // save original parent so we know where to restore if drop is canceled
                    ui.item.data("origin", ui.item.closest(".sortable-cards").data("priority"));

                    let $parent = ui.item.closest(".sortable-cards");
                    if ($parent.data("priority") === "general") {
                        ui.placeholder.addClass("col-lg-3").removeClass("col-lg-4");
                    } else {
                        ui.placeholder.addClass("col-lg-4").removeClass("col-lg-3");
                    }
                },

                receive: function(event, ui) {
                    let $this = $(this);

                    if ($this.data("priority") === "general") {
                        ui.item.removeClass("col-lg-4").addClass("col-lg-3");
                    } else {
                        ui.item.removeClass("col-lg-3").addClass("col-lg-4");

                        if ($this.children(".col-lg-4").length > 3) {
                            $(ui.sender).sortable("cancel");

                            // restore correct class based on original parent
                            let origin = ui.item.data("origin");
                            if (origin === "general") {
                                ui.item.removeClass("col-lg-4").addClass("col-lg-3");
                            } else {
                                ui.item.removeClass("col-lg-3").addClass("col-lg-4");
                            }

                            alert("Each Priority can only hold 3 cards!");
                        }
                    }

                    // update empty text
                    toggleEmptyText(this);
                    toggleEmptyText(ui.sender);
                },

                remove: function(event, ui) {
                    toggleEmptyText(this);
                }
            }).disableSelection();

            // initial empty-text setup
            $(".sortable-cards").each(function() {
                toggleEmptyText(this);
            });
        });

        $(document).ready(function() {
            formatselection();
            formatAirlineSelection();

        });

        setTimeout(() => {
            $('#airline-select').val(@json($airlines->pluck('id')->toArray()));
            setTimeout(() => {
                $('#airline-select').trigger('change');
            }, 500)
        }, 1000);

        function formatAirlineSelection() {
            $('#airline-select').select2({
                dropdownAutoWidth: true,
                templateResult: formatAirlineOption,
                templateSelection: formatAirlineOption,
            });

            function formatAirlineOption(option) {
                if (!option.id) {
                    return option.text;
                }
                if (option.text === "select all") {
                    var $option = $('<div class="airline-option">Select All</div>');
                } else {

                    var $option = $(
                        '<div class="airline-option">' +
                        '<span class="airline-option-iata">' + (option.element.dataset.iata || ' ') +
                        '</span> | ' +
                        '<span class="airline-option-icao">' + option.element.dataset.icao + '</span> | ' +
                        option.element.dataset.name +
                        '</div>'
                    );
                }
                return $option;
            }


            $('#airline-select').on('select2:select', function(e) {
                const selectedValue = e.params.data.id;
                const $select = $(this);
                if (selectedValue === "select-all") {
                    $select.find('option').not(':selected').not('[value="select-all"]').prop('selected', true);
                    $select.trigger('change');
                    $select.select2("close");
                }
            });

            $('#airline-select').on('change', function() {
                const $select = $(this);
                const numSelected = $select.select2('data').length;
                const allSelected = $select.find('option').not('[value="select-all"]').length === numSelected - 1;
                $select.find('option[value="select-all"]').prop('selected', allSelected);
                if (numSelected > 0) {
                    $select.next('span.select2').find('ul').html(function() {
                        return `<li class="select2-selection__choice">${numSelected} selected</li>`;
                    });
                }
            });
        }




        $(document).ready(function() {

            let employeeId = "{{ $employee->id }}";

            var modulePermissionTable;


            $(document).on('click', '#ModulePermissionTabBtn', function() {
                initializeModulePermissionDataTable();
            });

            function initializeModulePermissionDataTable() {
                if ($.fn.DataTable.isDataTable('#modulePermissionTable')) {
                    $('#modulePermissionTable').DataTable().destroy();
                }

                modulePermissionTable = $('#modulePermissionTable').DataTable({
                    processing: true,
                    serverSide: false,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    fixedHeader: true,
                    ajax: {
                        url: "/module-permission/" + employeeId,
                        type: 'GET',
                    },
                    columns: [{
                            data: 'no',
                            name: 'no',
                            className: 'text-center'
                        }, // No (Serial Number)
                        {
                            data: 'airline_name',
                            name: 'airline_name'
                        },
                        {
                            data: 'airports',
                            name: 'airports'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false,
                            className: 'text-center'
                        }
                    ],

                });
            }







            $(document).on('click', '.AirportDeleteBtn', function() {
                var id = $(this).data('id');
                if (confirm('Are you sure you want to delete this record?')) {
                    $.ajax({
                        url: '/employee-airlines/delete/' + id,
                        type: 'GET',
                        success: function(response) {
                            $('#flash-message-container').html(response.flasher);
                            window.location.href =
                                "{{ route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($employee->id), 'source' => 'permission_tab']) }}"

                        },
                        error: function() {
                            alert('Error deleting record!');
                        }
                    });
                }
            });

            $('#selectionForm').submit(function(event) {
                event.preventDefault();

                const selectedAirlines = $('#airline-select')
                    .val(); // Get selected airline IDs as an array--}}
                const selectedAirports = $('#airport-select').val();

                if (!selectedAirlines || selectedAirlines.length === 0 || !selectedAirports ||
                    selectedAirports.length === 0) {
                    alert('Please select at least one airline and one airport.');
                    return;
                }

                $.ajax({
                    url: "{{ url('staff-modules-permissions-save-airlines') }}", // Laravel route
                    type: "POST",
                    data: {
                        airline_ids: selectedAirlines, // Pass airline IDs array
                        airport_ids: selectedAirports, // Pass airport IDs array
                        employee_id: "{{ $employee->id }}",
                        _token: "{{ csrf_token() }}" // CSRF token for security
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            const airlineBadgesContainer = $('.airline-badges');
                            const airportBadgesContainer = $('.airport-badges');

                            airlineBadgesContainer.empty(); // Clear current airline badges
                            airportBadgesContainer.empty(); // Clear current airport badges

                            $.get('/get-flash-message', function(flasherHtml) {
                                $('#flash-message-container').html(flasherHtml);
                            });

                            window.location.href =
                                "{{ route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($employee->id), 'source' => 'permission_tab']) }}"

                            $('#airline-select').val(null).trigger(
                                'change'); // Reset airline dropdown
                            $('#airport-select').val(null).trigger(
                                'change'); // Reset airport dropdown

                            $('#airline-select').select2({
                                dropdownAutoWidth: true,
                                templateResult: formatAirlineOption,
                                templateSelection: formatAirlineOption,
                            });
                        } else {
                            // alert(response.message); // Error message
                        }
                    },
                    error: function(xhr) {
                        // alert('An error occurred: ' + (xhr.responseJSON.message || 'Unable to process request.'));
                    }
                });


            });

            $('#prioritySaveBtn').on('click', function() {
                let firstPriorityData = [];
                const firstPriority = $('#first-priority .airline-card');
                firstPriority.each(function(index, element) {
                    let id = $(this).data('id');
                    firstPriorityData.push(id);
                });

                let secondPriorityData = [];
                const secondPriority = $('#second-priority .airline-card');
                secondPriority.each(function(index, element) {
                    let id = $(this).data('id');
                    secondPriorityData.push(id);
                });

                let thirdPriorityData = [];
                const thirdPriority = $('#third-priority .airline-card');
                thirdPriority.each(function(index, element) {
                    let id = $(this).data('id');
                    thirdPriorityData.push(id);
                });

                $.ajax({
                    url: '/employee-priority/store',
                    type: 'POST',
                    data: {
                        firstPriorityData: firstPriorityData,
                        secondPriorityData: secondPriorityData,
                        thirdPriorityData: thirdPriorityData,
                        employeeId: {{ $employee->id }},
                    },
                    dataType: 'Json',
                    success: function(response) {
                        $('#flash-message-container').html(response.flasher);

                    },
                    error: function() {
                        alert('Error Saved record!');
                    }
                });


            })

        });

        function fetchAirportsByAirlines() {
            // console.log('fetchAirportsByAirlines() - START');
            const selectedAirlines = $('#airline-select').val(); // Get selected airline IDs
            const airportDropdownContainer = $('.airport-dropdown');
            let airportIds = []; // Target container

            $('.airport-dropdown-hide').addClass('d-none');

            // If no airline is selected, clear the airport dropdown container
            if (!selectedAirlines || selectedAirlines.length === 0) {
                // console.log('No airline selected, clearing dropdown.');
                airportDropdownContainer.html(''); // Clear existing dropdown
                $('.airport-dropdown-hide').removeClass('d-none');
                formatselection();
                return;
            }

            // console.log('Sending AJAX request to fetch airports.');
            $.ajax({
                url: "{{ url('get-airports-by-airlines') }}",
                type: "POST",
                data: {
                    airline_id: selectedAirlines,
                    _token: "{{ csrf_token() }}"
                },
                dataType: 'json',
                success: function(response) {
                    // console.log('AJAX response received:', response);

                    // Clear and create a new select element
                    airportDropdownContainer.html(''); // Clear old dropdown
                    const dropdown = $(`
                <select class="input rounded h-25px" id="airport-select" name="airport_id[]"
                        data-close-on-select="false" data-placeholder="Select Airport"
                        data-allow-clear="true" multiple="multiple">
                </select>
            `);

                    // Append "Select All" option
                    dropdown.append('<option value="select-all">Select All</option>');

                    // Populate airport options if available
                    if (response.airports && response.airports.length > 0) {
                        response.airports.forEach(airport => {
                            dropdown.append(`<option value="${airport.id}"
                                            data-icao="${airport.icao_code}"
                                            data-iata="${airport.iata_code || ''}">
                                            ${airport.iata_code || ''} | ${airport.icao_code}
                                     </option>`);
                            airportIds.push(airport.id);
                        });
                    } else {
                        console.warn('No airports found for the selected airline(s).');
                        airportDropdownContainer.html('<p>No airports available</p>');
                        return;
                    }

                    // Append the dynamically created dropdown to the container
                    airportDropdownContainer.append(dropdown);

                    formatselection();
                    setTimeout(() => {
                        $('#airport-select').val(airportIds);
                        setTimeout(() => {
                            $('#airport-select').trigger('change');
                        }, 500)
                    }, 1000);
                    console.log('Dropdown populated and Select2 initialized.');
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching airports:', error);
                },
                complete: function() {
                    console.log('fetchAirportsByAirlines() - END');
                }
            });
        }

        function formatselection() {
            $('#airport-select').select2({
                dropdownAutoWidth: true,
                templateResult: formatAirportOption,
                templateSelection: formatAirportSelection,
                closeOnSelect: false
            });

            function formatAirportOption(option) {
                if (!option.id) {
                    return option.text;
                }
                if (option.text === "Select All") {
                    return $('<div class="airport-option">Select All</div>');
                } else {
                    return $(
                        '<div class="airport-option">' +
                        '<span class="airport-option-iata">' + (option.element.dataset.iata || ' ') + '</span> | ' +
                        '<span class="airport-option-icao">' + option.element.dataset.icao + '</span>' +
                        '</div>'
                    );
                }
            }


            function formatAirportSelection(option) {
                if (!option.id) {
                    return option.text;
                }
                if (option.text === "Select All") {
                    return "Select All";
                } else {
                    return option.element.dataset.icao + ' | ' + option.element.dataset.iata; // Display ICAO | IATA
                }
            }


            $('#airport-select').on('select2:select', function(e) {
                const selectedValue = e.params.data.id;
                const $select = $(this);
                if (selectedValue === "select-all") {

                    $select.find('option').not(':selected').not('[value="select-all"]').prop('selected', true);
                    $select.trigger('change');
                    $select.select2("close");
                }
            });

            $('#airport-select').on('change', function() {
                const $select = $(this);
                const numSelected = $select.select2('data').length;
                const allSelected = $select.find('option').not('[value="select-all"]').length === numSelected - 1;

                $select.find('option[value="select-all"]').prop('selected', allSelected);

                if (numSelected > 0) {
                    $select.next('span.select2').find('ul').html(function() {
                        return `<li class="select2-selection__choice">${numSelected} selected</li>`;
                    });
                }
            });
        }

        function fetchAirlinesByAirports() {
            // console.log('fetchAirlinesByAirports() - START');
            const selectedAirports = $('#airport-select').val(); // Get selected airport IDs
            // console.log('selectedAirports:', selectedAirports);

            if (!selectedAirports || selectedAirports.length === 0) {
                // console.log('No airport selected, clearing dropdown.');
                $('#airline-select').html('<option value="">Select Airline</option>').trigger('change'); // Reset dropdown
                return;
            }

            // console.log('Sending AJAX request to fetch airlines.');
            $.ajax({
                url: "{{ url('get-airlines-by-airports') }}",
                type: "POST",
                data: {
                    airport_id: selectedAirports,
                    _token: "{{ csrf_token() }}"
                },
                dataType: 'json',
                success: function(response) {
                    // console.log('AJAX response received:', response);
                    const airlineDropdown = $('#airline-select');

                    airlineDropdown.empty(); // Clear old options
                    airlineDropdown.append(
                        '<option value="select-all" class="airline-option">select all</option>'
                    ); // Add "Select All"

                    if (response.airlines && response.airlines.length > 0) {
                        // console.log('Populating airline dropdown.');
                        response.airlines.forEach(airline => {
                            airlineDropdown.append(`<option value="${airline.id}" class="airline-option"
                                                data-icao="${airline.icao}"
                                                data-name="${airline.name}"
                                                data-iata="${airline.iata || ''}">
                                                ${airline.iata || ''} | ${airline.icao} | ${airline.name}
                                            </option>`);
                        });
                    } else {
                        console.warn('No airlines found for the selected airport(s).');
                    }

                    // **Reinitialize Select2** after modifying dropdown
                    formatAirlineSelection()
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching airlines:', error);
                },
                complete: function() {
                    console.log('fetchAirlinesByAirports() - END');
                }
            });
        }
    </script>
@endpush
