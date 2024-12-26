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
                    <div class="col mx-2 mt-4">
                        <label class="mb-0 ps-5 w-65px">Airport</label>
                        <select class="multiselect" name="airport[]" multiple="multiple">
                            @foreach ($airports as $airport)
                            <option value="{{ $airport->id }}"
                                {{ in_array($airport->id, (array) request('airport')) ? 'selected' : '' }}>
                                {{ $airport->icao_code }} | {{ $airport->iata_code }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col mx-2 mt-4">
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
                    <div class="col mx-2 mt-4">
                        <label class="mb-0 ps-2 w-65px">To </label>
                        <input class="input rounded h-25px datepicker" name="date_to" autocomplete="off"
                            id="dateTo">
                    </div>
                </div>

                <div class="row justify-content-center">
                    <div class="col me-4 mt-4">
                        <div>
                            <label class="mb-0 ps-8">Month</label>
                        </div>
                        <div class="d-flex">
                            <input id="monthYearRadio" class="form-check-input me-2 w-17px h-15px mt-1-3" type="radio"
                                name="filterType" value="monthYear" checked>
                            <select id="monthSelect" name="month[]" class="multiselect input rounded h-25px" multiple>
                                <option value="1">Jan</option>
                                <option value="2">Feb</option>
                                <option value="3">Mar</option>
                                <option value="4">Apr</option>
                                <option value="5">May</option>
                                <option value="6">Jun</option>
                                <option value="7">Jul</option>
                                <option value="8">Aug</option>
                                <option value="9">Sep</option>
                                <option value="10">Oct</option>
                                <option value="11">Nov</option>
                                <option value="12">Dec</option>
                            </select>
                        </div>
                    </div>
                    <div class="col mx-2 mt-4">
                        <div>
                            <label class="mb-0 ps-4 w-65px">Year</label>
                        </div>
                        <div class="d-flex">
                            <select id="yearSelect" name="year[]" class="multiselect input rounded h-25px" multiple>
                                @for ($year = 2018; $year <= date('Y'); $year++)
                                    <option value="{{ $year }}">{{ $year }}</option>
                                    @endfor
                            </select>
                        </div>
                    </div>
                    <div class="col mx-2 mt-4 d-flex justify-content-center align-items-center flex-column">
                        <label class="mb-0 ps-5 w-100">Period</label>
                        <select class="input rounded h-25px" id="tabSelector" name="period" style="width: 90%">
                            <option value="yearly" selected>Yearly</option>
                            <option value="quarterly">Quarterly</option>
                            <option value="monthly">Monthly</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="card-footer p-3">
                <div class="row">
                    <div class="col-lg-2 col-sm-6">
                        <div class="form-check">
                            <input class="w-15px h-15px" type="checkbox" id="flexCheckChecked" name="total_only">
                            <label class="mb-0 fs-5 ms-n2" for="flexCheckChecked"
                                style="transform: translateY(-8%) scale(0.8);">
                                Total Only
                            </label>
                        </div>
                    </div>
                    <div class="col-lg-10 col-sm-6 mt-1">
                        <div class="d-flex justify-content-end pe-6">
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
            <tbody>
                @foreach($sorted_grouped_data as $monthYear => $employees)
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

                @foreach($employees as $staff_data)
                <tr>
                    <td>{{ $employeeCounter++ }}</td> <!-- Increment counter per month block -->
                    <td>
                        <a href="{{ route('hr.staff.edit', ['staff' => \Illuminate\Support\Facades\Crypt::encrypt($staff_data->id)]) }}">
                            {{ $staff_data->first_name }}
                        </a>
                    </td>
                    <td>
                        <a href="{{ route('hr.staff.edit', ['staff' => \Illuminate\Support\Facades\Crypt::encrypt($staff_data->id)]) }}">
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
            </tbody>
        </table>

    </div>

    
    @push('scripts')
    <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>

    <link rel="stylesheet" href="{{ asset('multiselect/jquery.multiselect.css') }}">
    <script>
        $('.multiselect').multiselect({
            search: true,
            selectAll: true,
            placeholder: 'Select options',
            selectAllText: 'Select All',
            maxHeight: 200,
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