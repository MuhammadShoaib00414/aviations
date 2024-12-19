<div class="add-search row align-items-center mt-md-1">
    <div id="flash-message-container"></div>
    <style>
        .ms-options-wrap>button:focus,
        .ms-options-wrap>button {
            height: 30px;
        }

        #ms-list-5,
        #ms-list-5 button {
            width: 250px !important;
            height: 30px !important;
        }
        #ms-list-5 button span{
          padding-left: 10px
        }
    </style>

    @if ($mode == 'edit')
        <div class="add-button px-1 ms-2 col-lg-5 d-flex">
            <select id="employeeSelection" type="text"
                class="multiselect border-0 w-250px h-30px bg-opacity-10 bg-primary me-3" multiple>
                @foreach($employees_airports as $employee_airport)
                    <option value="{{ $employee_airport->employee_id }}">
                        {{ $employee_airport->airport_iata . ' - ' . $employee_airport->employee_name }}
                    </option>
                @endforeach

            </select>
            <button type="button" id="authorizeAccessButton" class="btn btn-primary btn-sm text-nowrap ms-2">Authorize
                Access</button>
        </div>
    @endif

    <div class="tab-content">
        <div class="tab-pane fade show active admin-depart-4 tableStandard" role="tabpanel"
            aria-labelledby="flightsTab-tab">
            <div class="row mt-2">
                <div class="col searchCol ">
                    <div class="d-flex align-items-center position-relative">
                        <i>
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" id="approvedairlineOperatorSearch" name="datatables-search" class="input rounded py-2 w-250px ps-4 h-30px" placeholder="Search" fdprocessedid="1ijwd">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 ">
                    <div class="d-flex justify-content-end exportBtns">
                        <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end" fdprocessedid="5ytvr9">
                            <i class="ki-duotone ki-exit-up fs-2">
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
                            <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                                data-kt-menu-placement="bottom-end" fdprocessedid="6e9sr">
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
                                            <select class="form-select form-select-sm form-select-solid"
                                                name="filter_status" id="filter_status">

                                                <option selected="" value="Y">Online</option>
                                                <option value="N">Offline</option>&gt;
                                            </select>
                                        </div>
                                    </section>

                                    <div class="d-flex justify-content-end">
                                        <button
                                            class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                            data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                        <button class="btn-filter-apply btn btn-sm btn-primary"
                                            data-kt-menu-dismiss="true"
                                            data-kt-docs-table-filter="filter">Apply</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        </div>

    </div>
</div>
@php
    // Retrieve user IDs
    $user_ids = DB::table('users')->pluck('id')->toArray();

    // Get services grouped by staff_id and count services per user
    $servicesGroupedByUser = DB::table('staff_airline_slas')
        ->whereIn('staff_id', $user_ids)
        ->select('staff_id', 'service_id')
        ->get()
        ->groupBy('staff_id')
        ->filter(function ($services) {
            return $services->count() > 1; // Keep users with more than one service
        });

    // Extract unique service IDs assigned to users with more than one service
    $filteredServiceIds = $servicesGroupedByUser
        ->flatMap(function ($services) {
            return $services->pluck('service_id');
        })
        ->unique()
        ->toArray();


  

                          $filteredServiceIds = DB::table('airline_sla')
                              ->where('airline_id', 37)
                              ->select('service_id')
                              ->pluck('service_id')
                              ->unique()
                              ->toArray();

                          $staffapproservices = DB::table('services')
                              ->whereIn('id', $filteredServiceIds)
                              ->select('id', 'abbr')
                              ->get();
@endphp
<div class="data-table table-responsive align-middle tableStandard">
    <table class="table  mt-4 align-middle" id="approvedstaff">
        <thead class="text-center">
            <tr class="align-middle">
                <th class="align-middle text-center px-3" scope="col">No.</th>
                <th scope="col" class="text-nowrap px-3">Profile</th>
                <th scope="col" class="text-nowrap px-3">First Name</th>
                <th scope="col" class="text-nowrap px-3">Last Name</th>
                <th scope="col" class="text-nowrap px-3">Station</th>
                @foreach($staffapproservices as $staffapproservice)
                                                    <th scope="col" class="text-nowrap px-3">{{ $staffapproservice->abbr }}</th>
                                                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($employees as $employee)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td></td>
                            <td>
                                <a
                                    href="{{ route('hr.staff.edit', ['staff' => Illuminate\Support\Facades\Crypt::encrypt($employee->id)]) }}">
                                    {{ $employee->first_name }}
                                </a>
                            </td>
                            <td>
                                <a
                                    href="{{ route('hr.staff.edit', ['staff' => Illuminate\Support\Facades\Crypt::encrypt($employee->id)]) }}">
                                    {{ $employee->last_name }}
                                </a>
                            </td>
                            @php
                                if (!empty($employee->user)) {
                                    if (!empty($employee->user->airport)) {
                                        $iataCode = $employee->user->airport->iata_code;
                                    } else {
                                        $iataCode = 'N/A';
                                    }
                                } else {
                                    $iataCode = 'N/A';
                                }
                                // $staffSla = DB::table('staff_airline_slas AS sas')
                                // ->join('airports AS a','sas.airport_id','=','a.id')
                                // ->select('sas.staff_id', 'sas.airport_id','a.iata_code')
                                // ->where('sas.staff_id', $employee->user->id)
                                // ->first();

                                // if (!empty($staffSla)) {
                                // // $airportId = $staffSla->airport_id ?? null;
                                // // $iataCode = $airportId ? ($airportData[(int)$airportId] ?? 'N/A') : 'N/A';
                                // $iataCode = $staffSla->iata_code;

                                // } else {
                                // $iataCode = 'N/A';
                                // }
                            @endphp
                            <td>{{ $iataCode }}</td>
                            <!-- @php
                                            $staffSlas = DB::table('staff_airline_slas')
                                                ->where('staff_id', $employee->user->id)
                                                ->pluck('service_id')->toArray();
                                        @endphp

                                        @foreach($staffapproservices as $staffapproservice)

                                            @if(in_array($staffapproservice->id, $staffSlas))
                                                <td class="text-center text-success">
                                                    ✔
                                                </td>
                                            @else
                                                <td class="text-center text-danger">

                                                </td>
                                            @endif
                                        @endforeach -->
                            @php
                                $staffSlas = DB::table('staff_airline_slas')
                                    ->where('staff_id', $employee->user->id)
                                    ->pluck('service_id')
                                    ->toArray();
                            @endphp
                            @foreach($staffapproservices as $staffapproservice)
                                @if(in_array($staffapproservice->id, $filteredServiceIds))
                                    @if(in_array($staffapproservice->id, $staffSlas))
                                        <td class="text-center text-success">✔</td>
                                    @else
                                        <td class="text-center text-danger"></td>
                                    @endif
                                @endif
                            @endforeach
                        </tr>
            @endforeach
        </tbody>
    </table>
</div>
@push('scripts')
    <!-- <script src="https://cdn.jsdelivr.net/npm/@flasher/flasher@latest/dist/flasher.min.js"></script> -->

    <script>
        $(document).ready(function () {
            if ($.fn.DataTable.isDataTable('#approvedstaff')) {
                $('#approvedstaff').DataTable().destroy();
            }

            var approvedstaff = $('#approvedstaff').DataTable({
                "pageLength": 50,
                "scrollX": true,
                "fixedHeader": true,
                "fixedColumns": {
                    leftColumns: 2
                },
                "language": {
                    "paginate": {
                        "next": 'Next',
                        "previous": 'Previous'
                    },
                    "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                    "lengthMenu": "Show _MENU_ entries",
                    "search": "Search:"
                }
            });

            $('#approvedairlineOperatorSearch').on('keyup', function () {
                approvedstaff.search($('#approvedairlineOperatorSearch').val()).draw();
            });

            $('#authorizeAccessButton').on('click', function () {
                let selectedEmployees = $('#employeeSelection').val();

                if (!selectedEmployees || selectedEmployees.length === 0) {
                    alert('Please select at least one employee.');
                    return;
                }

                $.ajax({
                    url: '{{ route("admin.authorize.access") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        employee_ids: selectedEmployees,
                        airline_id: '{{ $airlineId }}'
                    },
                    dataType: 'json',
                    success: function (response) {
                        console.log('Server response:', response);
                        if (response.success) {
                            // Show flash message
                            $.get('/get-flash-message', function (flasherHtml) {
                                $('#flash-message-container').html(flasherHtml);
                            });

                            // approvedstaff.ajax.reload();

                            $('#employeeSelection').val(null).trigger('change');
                        }
                    },
                    error: function (xhr) {
                        console.error("An error occurred: ", xhr);
                        alert('An error occurred while authorizing access.');
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            toastr.error(xhr.responseJSON.message);
                        } else {
                            toastr.error('An unexpected error occurred.');
                        }
                    }
                });
            });

        });
    </script>
@endpush