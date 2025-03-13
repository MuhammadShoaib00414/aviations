<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        Staff Turnover
    @endsection
    <style>
        .input:focus~label,
        input:valid~label,
        select:valid~label,
        textarea:valid~label {
            display: inline-block !important;
            max-width: 100% !important;
            font-weight: 500 !important;
            color: black;
            transform: translateY(0%) scale(0.8);
        }

        .mt-1-3 {
            margin-top: 0.35rem
        }

        .dateRow {
            background-color: rgb(1 155 129 / 21%) !important;
        }

        .dateRowRemove {
            background-color: #ff000040 !important
        }

        .text-success {
            color: green !important;
        }

        .select2-results__option {
            font-size: 12px
        }

        .select2-container .select2-selection--single .select2-selection__rendered {
            margin-top: 2px !important;
            padding-left: 3px !important;
        }

        .ms-options-wrap {
            display: flex;
            justify-content: center
        }

        #tabreports .select2-container--bootstrap5 .select2-selection__clear {
            right: 1rem !important;
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="secondStep">Staff Turnover</a></li>
            </ul>
        </div>
    </div>
    <div class="card my-2">
        <form id="filterForm" method="GET" action="{{ route('hr.staff_turnover_index') }}">
            <div class="card-body py-3 px-5">
                <div class="row justify-content-center">
                    <h4 class="text-muted">Filter Criteria</h4>
                    <hr class="m-0">
                    <div class="col-lg-2 col-sm-6 mt-4">
                        <label class="mb-0 ps-2 w-65px">Airport</label>
                        {{-- <select class="multiselect" name="airport[]" multiple="multiple">
                            @foreach ($airports as $airport)
                            <option value="{{ $airport->id }}"
                                {{ in_array($airport->id, (array) request('airport')) ? 'selected' : '' }}>
                                {{ $airport->iata_code }} | {{ $airport->icao_code }}
                            </option>
                            @endforeach
                        </select> --}}
                        <select class="input rounded h-25px" id="airport" name="airport[]"
                            data-close-on-select="false" data-placeholder="Select Airport" data-allow-clear="true"
                            multiple="multiple">
                            <option value="select-all">Select All</option>
                            @foreach ($airports as $codes)
                                <option value="{{ $codes->iata_code }}" data-icao="{{ $codes->icao_code }}"
                                    data-iata="{{ $codes->iata_code }}">
                                    {{ $codes->iata_code }} | {{ $codes->icao_code }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-sm-6 mt-4">
                        <div>
                            <label class="mb-0 ps-8">From</label>
                        </div>
                        <div class="d-flex">
                            <input id="fromToRadio" class="form-check-input w-17px h-15px mt-1-3" type="radio"
                                name="filterType" value="date">
                            <input id="dateFrom" class="input rounded h-25px datepicker ms-2" name="date_from"
                                autocomplete="off">
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 mt-4">
                        <label class="mb-0 ps-2 w-65px">To </label>
                        <input class="input rounded h-25px datepicker" name="date_to" autocomplete="off" id="dateTo">
                    </div>
                    <div class="col-lg-2 col-sm-6 mt-4">
                        <div>
                            <label class="mb-0 ps-8">Month</label>
                        </div>
                        <div class="d-flex">
                            <input id="monthYearRadio" class="form-check-input me-2 w-17px h-15px mt-1-3" type="radio"
                                name="filterType" value="monthYear" checked>
                            <select id="monthSelect" name="month[]" class="multiselect input rounded h-25px" multiple>
                                @foreach (range(1, 12) as $month)
                                    <option value="{{ $month }}" selected>
                                        {{ date('M', mktime(0, 0, 0, $month, 1)) }} <!-- Get month name -->
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 mt-4">
                        <div>
                            <label class="mb-0 ps-2 w-65px">Year</label>
                        </div>
                        <div class="d-flex">
                            <select id="yearSelect" name="year[]" class="multiselect input rounded h-25px" multiple>
                                @foreach ($years as $year)
                                    <option value="{{ $year }}"
                                        {{ in_array($year, $defaultYears) ? 'selected' : '' }}>
                                        {{ $year }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 mt-4 d-flex justify-content-center align-items-center flex-column">
                        <label class="mb-0 ps-2 w-100">Period</label>
                        <select class="input rounded h-25px" id="tabSelector" name="period">
                            <option value="yearly" {{ $defaultPeriod == 'yearly' ? 'selected' : '' }}>Yearly</option>
                            <option value="quarterly" {{ $defaultPeriod == 'quarterly' ? 'selected' : '' }}>Quarterly
                            </option>
                            <option value="monthly" {{ $defaultPeriod == 'monthly' ? 'selected' : '' }}>Monthly
                            </option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="card-footer p-3">
                <div class="row">
                    <div class="col-lg-2 col-sm-6">
                        <div class="form-check ps-2">
                            <input class="w-15px h-15px" type="checkbox" id="flexCheckChecked" name="total_only">
                            <label class="mb-0 fs-5 ms-n2" for="flexCheckChecked"
                                style="transform: translateY(-8%) scale(0.8);">
                                Total Only
                            </label>
                        </div>
                    </div>
                    <div class="col-lg-10 col-sm-6 mt-1">
                        <div class="d-flex justify-content-end pe-4">
                            <button type="button" onclick="resetForm()"
                                class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4">
                                Reset
                                <i class="fa-refresh fa-solid"></i>
                            </button>
                            <button type="submit" id="generateButton"
                                class="submitButton h-30px d-flex justify-content-between align-items-center w-95px me-0">
                                Search
                                <i class="fa-search fa-solid"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <div class="row mt-2">
    </div>
    <div class="data-table table-responsive  ">
        <table class="table  dataTable mt-4 tableStandard">
            <thead>
                <tr>
                    <th class="px-4 align-middle">No</th>
                    <th class="px-4 align-middle text-nowrap">First Name</th>
                    <th class="px-4 align-middle text-nowrap">Last Name</th>
                    <th class="px-4 align-middle">Station</th>
                    <th class="px-4 align-middle">Position</th>
                    <th class="px-4 align-middle">DOJ</th>
                    <th class="px-4 align-middle">DOT</th>
                    <th class="px-4 align-middle text-nowrap">Reason Of Termination</th>
                    <th class="px-4 align-middle">Total</th>
                </tr>
            </thead>
            <!-- <tbody>
                @foreach ($sorted_grouped_data as $monthYear => $employees)
<tr class="dateRow" style="background-color: #e3f2fd;">
                    <td>{{ \Carbon\Carbon::parse($monthYear . '-01')->format('M, Y') }}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td class="fw-bolder fs-6 text-success">
                        +{{ $employees->count() }}
                    </td>
                    <td class="fw-bolder fs-6 text-danger">
                        -{{ $employees->whereNotNull('company_dot')->count() }}
                    </td>
                    <td></td>
                    <td class="fw-bolder fs-6 text-success">
                        +{{ $totals[$monthYear] ?? 0 }}
                    </td>
                </tr>
                @php
                    $employeeCounter = 1;
                @endphp

                @foreach ($employees as $staff_data)
<tr>
                    <td>{{ $employeeCounter++ }}</td>
                    <td>
                        
                        <a href="
                        {{ route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($staff_data->id)]) }}">
                            {{ $staff_data->first_name }}
                        </a>
                    </td>
                    <td>
                        <a href="{{ route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($staff_data->id)]) }}">
                            {{ $staff_data->last_name }}
                        </a>
                    </td>
                    <td>{{ $staff_data->user->airport->iata_code ?? 'N/A' }}</td>
                    <td>{{ $staff_data->designation->name ?? 'N/A' }}</td>
                    <td>{{ $staff_data->company_doj }}</td>
                    <td>{{ $staff_data->company_dot }}</td>
                    <td>{{ $staff_data->reason_of_termination }}</td>
                    <td></td>
                </tr>
@endforeach
@endforeach
            </tbody> -->
        </table>

    </div>
    {{-- <a href="{{ route('hr.staff.edit', ['staff' => \Illuminate\Support\Facades\Crypt::encrypt($staff_data->id)]) }}"> --}}


    @push('scripts')
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>

        <link rel="stylesheet" href="{{ asset('multiselect/jquery.multiselect.css') }}">
        <script>
            $(document).ready(function() {

                $('#airport').select2({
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
                            '<span class="airport-option-iata">' + (option.element.dataset.iata || ' ') +
                            '</span> | ' +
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


                $('#airport').on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);
                    if (selectedValue === "select-all") {

                        $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                            true);
                        $select.trigger('change');
                        $select.select2("close");
                    }
                });

                $('#airport').on('change', function() {
                    const $select = $(this);
                const allOptions = $select.find('option:not([value="select-all"])');
                const selectedOptions = $select.find('option:not([value="select-all"]):selected').length;
                const allSelected = selectedOptions === allOptions.length;

                if (allSelected) {
                    $select.find('option[value="select-all"]').prop('selected', true).text("Select All");
                } else {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                const anyOptionUnselected = allOptions.toArray().some(option => !option.selected);

                if (anyOptionUnselected) {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                if (selectedOptions > 0) {
                    $select.next('span.select2').find('ul').html(
                        `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                    );
                } else {
                    $select.next('span.select2').find('ul').html('');
                }
                });
            });
            
            $('.multiselect').multiselect({
                search: true,
                selectAll: true,
                placeholder: 'Select options',
                selectAllText: 'Select All',
                maxHeight: 215,
                buttonWidth: '100%'
            });

            document.addEventListener('DOMContentLoaded', () => {
                const fromToRadio = document.getElementById('fromToRadio');
                const monthYearRadio = document.getElementById('monthYearRadio');
                const monthSelect = $('#monthSelect'); // Using jQuery selector for multiselect
                const yearSelect = $('#yearSelect');

                function toggleInputs() {
                    if (fromToRadio.checked) {
                        // Enable "From and To" inputs
                        $('#dateFrom, #dateTo').prop('disabled', false);

                        // Disable "Month and Year" multiselects
                        // monthSelect.multiselect('disable');
                        // yearSelect.multiselect('disable');

                    } else if (monthYearRadio.checked) {
                        // Enable "Month and Year" multiselects
                        monthSelect.multiselect('enable');
                        yearSelect.multiselect('enable');

                        $("#monthSelect").prop("disabled", false);
                        $("#yearSelect").prop("disabled", false);



                        // Disable "From and To" inputs
                        $('#dateFrom, #dateTo').prop('disabled', true);
                    }
                }

                // Attach event listeners to radio buttons
                $('#fromToRadio, #monthYearRadio').on('change', toggleInputs);

                // Initialize the state on page load
                toggleInputs();
            });

            function resetForm() {
                // Reset the form fields
                window.location.href = "{{ route('hr.staff_turnover_index') }}";
            }
        </script>

        <script>
            // Add this code to your existing scripts section
            document.addEventListener('DOMContentLoaded', function() {
                const filterForm = document.getElementById('filterForm');

                // Prevent default form submission
                filterForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    updateTableData();
                });

                function updateTableData() {
                    // Show loading spinner
                    showLoading();

                    // Get form data
                    const formData = new FormData(filterForm);

                    // Convert FormData to object for easier handling
                    const formDataObject = {};
                    formData.forEach((value, key) => {
                        if (formDataObject[key]) {
                            if (!Array.isArray(formDataObject[key])) {
                                formDataObject[key] = [formDataObject[key]];
                            }
                            formDataObject[key].push(value);
                        } else {
                            formDataObject[key] = value;
                        }
                    });

                    // Make the AJAX request
                    $.ajax({
                        url: filterForm.action,
                        method: 'GET',
                        data: formDataObject,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        success: function(response) {
                            $('.data-table').html(response);
                            // Removed the URL update code
                        },
                        error: function(xhr, status, error) {
                            console.error('Error:', error);
                            alert('An error occurred while fetching data. Please try again.');
                        },
                        complete: function() {
                            hideLoading();
                        }
                    });
                }

                function showLoading() {
                    if (!document.getElementById('loadingOverlay')) {
                        const overlay = `
                <div id="loadingOverlay" class="position-fixed top-0 left-0 w-100 h-100 d-flex justify-content-center align-items-center"
                     style="background: rgba(255,255,255,0.8); z-index: 9999;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>`;
                        document.body.insertAdjacentHTML('beforeend', overlay);
                    }
                }

                function hideLoading() {
                    const overlay = document.getElementById('loadingOverlay');
                    if (overlay) {
                        overlay.remove();
                    }
                }
            });
        </script>
    @endpush

</x-default-layout>
