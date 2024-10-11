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
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#">Staff Turnover</a></li>
            </ul>
        </div>
    </div>
    <div class="card my-2">
        <form method="GET" action="{{ route('hr.staff_turnover_index') }}">
        <div class="card-body py-3 px-5">
            <div class="row justify-content-center">
                <h4 class="text-muted">Filter Criteria</h4>
                <hr class="m-0">
                <div class="col mx-4 mt-4  ">
                    <label class="mb-0 w-60px fs-7">Airport</label>
                    <select name="airport" class="input rounded h-25px">
                        <option value="">Select Airport</option> <!-- Default option -->
                        @foreach($handling_airlines as $handling_airline)
                        <option value="{{ $handling_airline->iata_code }}" {{ request('airport') == $handling_airline->iata_code ? 'selected' : '' }}>
                            {{ $handling_airline->iata_code }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col mx-4 mt-4 d-flex align-items-center">
                    <input class=" w-15px h-15px mt-5" type="checkbox">
                    <label class="mt-6 fs-4 mb-0">Total Only</label>
                </div>
                <div class="col mx-4 mt-4  ">
                </div>
                <div class="col mx-4 mt-4  ">
                </div>
                <div class="col mx-4 mt-4  ">
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col mx-4 mt-4 ">
                    <div>
                        <label class=" fs-7 my-0 ms-lg-9">From</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <input type="text" autocomplete="off" name="from" class="datepicker input ms-2 rounded h-25px" value="{{ request('from') }}">
                    </div>
                </div>
                <div class="col mx-4 mt-4   ">
                    <label class="my-0 ms-2">To </label>
                    <input type="text" autocomplete="off" name="to" class="datepicker input rounded h-25px" value="{{ request('to') }}">
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class=" fs-7 my-0 ms-lg-9">Year</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <select class="input  rounded h-25px ms-2  ">
                            <option value="flight1">2023</option>
                            <option value="flight2">2022</option>
                            <option value="flight3">2021</option>
                        </select>
                    </div>
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class=" fs-7 my-0 ms-lg-9">Month</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <select class="input  rounded h-25px ms-2  ">
                            <option value="flight1">Jan</option>
                        <option value="flight2">Feb</option>
                        <option value="flight3">Mar</option>
                        </select>
                    </div>
                </div>

                <div class="col mx-4 mt-4   ">
                    <div>
                        <label class=" fs-7 my-0 ms-lg-9">Period</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <select class="input  rounded h-25px ms-2  ">
                            <option>Yearly</option>
                            <option>Monthly</option>
                            <option>Daily</option>
                        </select>
                    </div>
                </div>

            </div>
        </div>
        <div class="card-footer p-3">
            <div class="row justify-content-end pe-lg-6">
                <div class="col-lg-1 col-sm-6 mt-1 px-1 me-2">
                    <button type="submit" class="submitButton mx-0 submitButton-red"  onclick="resetForm()">
                        Reset
                    </button>
                </div>
                <div class="col-lg-1 col-sm-6 mt-1 px-1">
                    <button type="submit" class="submitButton mx-0">
                        Generate
                    </button>
                </div>
            </div>
        </div>
    </form>
    </div>
    <div class="row mt-2">
        <div class="col searchCol ps-lg-10">
            <div class="d-flex align-items-center position-relative my-1">
                <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                    class="input rounded py-2 w-250px ps-15" placeholder="Search">
            </div>
        </div>
        <div class="col-sm-5 mt-1 ">
            <div class="d-flex justify-content-end exportBtns pe-9">
                    <button type="button" class="btn btn-primary btn-sm  me-5" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-exit-down fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export
                </button>
                <div id="kt_datatable_export_menu"
                    class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                    data-kt-menu="true">
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to clipboard</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as Excel</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
                    </div>
                </div>
                <div id="kt_datatable_export_buttons" class="d-none"></div>
                <div data-kt-docs-table-toolbar="base">
                    <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                        <i class="ki-duotone ki-filter fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Filters
                    </button>
                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true"
                        id="kt-toolbar-filter">
                        <div class="px-7 py-5">
                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                        </div>
                        <div class="separator border-gray-200"></div>
                        <div class="px-7 py-5">
                            <section class="mb-10">
                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                    <select class="form-select form-select-sm form-select-solid" name="filter_status"
                                        id="filter_status">

                                        <option selected="" value="Y">Online</option>
                                        <option value="N">Offline</option>&gt;
                                    </select>
                                </div>
                            </section>

                            <div class="d-flex justify-content-end">
                                <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                    data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true"
                                    data-kt-docs-table-filter="filter">Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
                    <td>{{ $staff_data->first_name }}</td>
                    <td>{{ $staff_data->last_name }}</td>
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

    <script>
        function resetForm() {
            // Reset the form fields
            window.location.href = "{{ route('hr.staff_turnover_index') }}";
        }
    </script>
    @endpush

</x-default-layout>
