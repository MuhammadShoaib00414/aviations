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

        #ms-list-5 button span {
            padding-left: 10px
        }

        .un-checked-check {
            display: none;
        }

        div#approvedstaff_table_length {
            position: absolute !important;
            right: 0 !important;
        }

        div#approvedstaff_tables_edit_length {
            position: absolute !important;
            right: 0 !important;
        }

        div.dataTables_wrapper div.dataTables_filter {
            text-align: left !important;
        }

        div#approvedstaff_table_edit {
            width: 100%;
        }

        .table th,
        .table td {
            white-space: nowrap;
            /* Prevent wrapping of content */
            text-align: center;
            /* Align text to center */
        }

        .table th {
            min-width: 120px;
            /* Set minimum width for header columns */
        }

        .table td {
            min-width: 100px;
            text-align: center
                /* Set minimum width for data columns */
        }

        td.sorting_1.dtfc-fixed-left {
            text-align: center;
        }
        div#approvedstaff_tables_edit_info {
    display: none;
}

        span.theme-avtar {

            left: -83px !important;
            position: absolute !important;
            margin-top: 15px !important;
            font-size: bold !important;
        }

        div#approvedstaff_table_info {
            display: none;
        }

        #approvedstaff_table,
        #approvedstaff_tables_edit {
            width: 100%;
        }

        .dataTables_wrapper {
            width: 100%;
            overflow: auto;
        }
    </style>

    @if ($mode == 'edit')

        <div class="add-button px-1 ms-2 d-flex pb-3 pt-4  row">
            <div class="col-lg-3">
                <select id="employeeSelection" type="text"
                    class="multiselect border-0 w-100 h-30px bg-opacity-10 bg-primary me-3" multiple>
                    @php
                        // Fetch necessary data upfront to minimize database queries inside the loop
                        $users = \DB::table('users')
                            ->whereIn('id', $employees->pluck('user_id'))
                            ->get()
                            ->keyBy('id');

                        $airports = \DB::table('airports')
                            ->where('handling_airport', 1)
                            ->whereIn('id', $users->pluck('airport_id'))
                            ->get()
                            ->keyBy('id');


                    @endphp

                    @foreach($employees->sortBy('name') as $employee_airport)
                                        @php
                                            $staff_exist = \DB::table('staff_airport')
                                                ->where('employee_id', $employee_airport->id)
                                                ->where('airline_id', $airlineId)
                                                ->first();

                                            $user = $users->get($employee_airport->user_id);
                                            $airport = $airports->get($user->airport_id ?? null);
                                        @endphp
                                @if($airport && !$staff_exist)
                                    <option value="{{ $employee_airport->id }}" data-airport-id="{{ $airport->id }}">
                                        {{ $airport->iata_code . ' - ' . $employee_airport->first_name . ' ' . $employee_airport->last_name}}
                                    </option>
                                @endif
                    @endforeach


                </select>
            </div>

            <div class="col-lg-4">
                <button type="button" id="authorizeAccessButtons" class="btn btn-primary btn-sm text-nowrap">Authorize
                    Access</button>
            </div>
        </div>
    @endif

    <div class="">
        <div class="" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="row mt-2 p-3">
                <div class="col-lg-3">
                    <input type="text" id="searchInput" onkeyup="filterTable()" name="datatables-search"
                        class="input rounded py-2 ps-4 h-30px" placeholder="Search" style="display: none;">
                </div>
                <div class="col searchCol ">
                    <div class="d-flex align-items-center position-relative">
                        <i>
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" id="searchInput" onkeyup="filterTable()" name="datatables-search"
                            class="input rounded py-2 w-250px ps-4 h-30px" placeholder="Search" style="display: none;">
                    </div>
                </div>
                <div class="col-md-12 mt-1 ">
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
                    <button type="button" onclick="toggleTables()" id="editButton"
        class="submitButton h-30px submitButton-green w-115px d-flex justify-content-between align-items-center text-nowrap px-1 float-end me-0 mt-3">
    Edit <i class="fa-edit fa-solid"></i>
</button>


                </div>
            </div>


        </div>
    </div>

    <div class="data-table table-responsive align-middle tableStandard" id="approvedstaff_table_default">
        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center w-100" id="approvedstaff_table">
                <thead>
                    <tr>
                        <th class="text-center" scope="col">No.</th>
                        <th class="text-center" scope="col">Picture</th>
                        <th class="text-center" scope="col"> Name</th>
                        <th class="text-center" scope="col">Station</th>
                        <th scope="col">Authorized Airport</th>
                        @foreach($staffServiceedit as $staffapproservice)
                                            @if (in_array($staffapproservice->id, $servicesGroupedByUser))
                                                <th scope="col">{{ $staffapproservice->abbr }}</th>


                                            @endif
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @php $i = 1; @endphp
                                @foreach($employees_staff->sortBy('name') as $employee)
                                                                    @php
                                                                        $staffAssignments = App\Models\StaffAirport::where('employee_id', $employee->id)->get();
                                                                        $staffairlineIds = [$airline_id];//$staffAssignments->unique('airline_id')->pluck('airline_id')->toArray();



                                                                        $staff_sla = \DB::table('airline_sla')
                                                                            ->whereIn('airline_id', $staffairlineIds)
                                                                            ->distinct('service_id')
                                                                            ->pluck('service_id')->toArray();

                                                                        $checkstaffServices = \DB::table('staff_airline_slas')
                                                                            ->whereIn('airline_id', $staffairlineIds)
                                                                            ->whereIn('service_id', $staff_sla)
                                                                            ->groupBy('service_id')
                                                                            ->pluck('service_id')
                                                                            ->toArray();

                                                                        $staffservices = \App\Models\Admin\Service::whereIn('id', $staff_sla)->get();
                                                                        $staff_services_ids = $staffservices->pluck('id')->toArray();
                                                                        $userDetail = App\Models\Employee::with('user', 'airports')->find($employee->id);
                                                                    @endphp



                                                    @foreach($airlines as $airline)
                                                                                    @if (in_array($airline->id, $staffairlineIds))
                                                                                                @php
                                                                                                    $staffAirports = App\Models\StaffAirport::where('employee_id', $employee->id)
                                                                                                        ->where('airline_id', $airline->id)
                                                                                                        ->get();
                                                                                                    $airportIds = $staffAirports->pluck('airport_id')->toArray();

                                                                                                    $assignedAirports = App\Models\Admin\Airport::whereIn('id', $airportIds)
                                                                                                        ->where('handling_airport', 1)
                                                                                                        ->get();

                                                                                                    $airlineRendered = false; // Flag to check if airline info is already rendered
                                                                                                @endphp


                                                                                                @foreach ($airports as $airport)
                                                                                                                                    @php
                                                                                                                                        $filteredService = DB::table('airline_sla')
                                                                                                                                            ->where('airline_id', $airlineId)
                                                                                                                                            ->where('airport_id', $airport?->id)
                                                                                                                                            ->first();

                                                                                                                                        $staffServiceedit_ids_data = DB::table('airline_sla')
                                                                                                                                            ->where('airport_id', $airport?->id)
                                                                                                                                            ->where('airline_id', $airline->id)
                                                                                                                                            ->pluck('service_id')
                                                                                                                                            ->toArray();
                                                                                                                                    @endphp

                                                                                                        @if ($filteredService?->airport_id == $airport?->id)

                                                                                                            <tr>
                                                                                                                <td class="text-center text-nowrap"></td>
                                                                                                                @if (!$airlineRendered)
                                                                                                                    <td class="text-center text-nowrap">
                                                                                                                        <span class="theme-avtar">{{ $i++ }}</span>
                                                                                                                        @php
                                                                                                                            $profileImage = isset($employee->user) && !empty($employee->user->avatar)
                                                                                                                                ? asset('uploads/avatar/' . $employee->user->avatar)
                                                                                                                                : ($employee->gender === 'Female'
                                                                                                                                    ? asset('uploads/avatar/female.jpg')
                                                                                                                                    : asset('uploads/avatar/male.jpg'));
                                                                                                                        @endphp
                                                                                                                        <img class="rounded-circle" width="40" height="40" src="{{ $profileImage }}"
                                                                                                                            alt="Profile Image">
                                                                                                                    </td>
                                                                                                                    <td class="text-center text-nowrap">
                                                                                                                        <a
                                                                                                                            href="{{ route('hr.staff.edit', ['staff' => Illuminate\Support\Facades\Crypt::encrypt($employee->id)]) }}">
                                                                                                                            {{ $employee->name }}
                                                                                                                        </a>
                                                                                                                    </td>
                                                                                                                    <td class="text-center text-nowrap">
                                                                                                                        @php
                                                                                                                            $users = \DB::table('users')->where('id', $employee->user_id)->first();
                                                                                                                            $staffairports = \DB::table('airports')
                                                                                                                                ->where('handling_airport', 1)
                                                                                                                                ->where('id', $users->airport_id)
                                                                                                                                ->first();
                                                                                                                        @endphp
                                                                                                                        {{ $staffairports?->iata_code ?? '' }}
                                                                                                                    </td>
                                                                                                                    @php                        $airlineRendered = true; @endphp
                                                                                                                @else
                                                                                                                    <td></td>
                                                                                                                    <td></td>
                                                                                                                    <td></td>


                                                                                                                @endif

                                                                                                                <td class="text-center">{{ $airport->iata_code }} | {{ $airport->icao_code }}</td>

                                                                                                                @foreach ($staffServiceedit as $key => $service)
                                                                                                                                                        @php
                                                                                                                                                            $user = DB::table('hrm_employees')->where('id', $employee->id)->first();
                                                                                                                                                            $isChecked = DB::table('staff_airline_slas')
                                                                                                                                                                ->where('staff_id', $user->user_id)
                                                                                                                                                                ->where('airline_id', $airline->id)
                                                                                                                                                                ->where('airport_id', $airport->id)
                                                                                                                                                                ->where('service_id', $service->id)
                                                                                                                                                                ->exists() ? 'checked' : '';

                                                                                                                                                            $filteredServicedata = DB::table('airline_sla')
                                                                                                                                                                ->where('airline_id', $airlineId)
                                                                                                                                                                ->where('airport_id', $airport->id)
                                                                                                                                                                ->where('service_id', $service->id)
                                                                                                                                                                ->first();

                                                                                                                                                            $airportservice = DB::table('airline_sla')
                                                                                                                                                                ->where('airline_id', $airlineId)
                                                                                                                                                                ->where('airport_id', $airport->id)
                                                                                                                                                                ->where('service_id', $service->id)
                                                                                                                                                                ->exists();
                                                                                                                                                        @endphp
                                                                                                                    @if (in_array($service->id, $servicesGroupedByUser))
                                                                                                                        <td class="text-center">
                                                                                                                            @if($isChecked)
                                                                                                                                <input class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox"
                                                                                                                                    data-airline-id="{{ $airline->id }}" data-service-id="{{ $service->id }}"
                                                                                                                                    data-airport-id="{{ $airport->id }}" data-user-id="{{ $userDetail?->user?->id }}"
                                                                                                                                    type="checkbox" {{ $isChecked }} style="border-radius: 3px !important;" />
                                                                                                                            @else
                                                                                                                            @endif
                                                                                                                        </td>
                                                                                                                    @endif
                                                                                                                @endforeach
                                                                                                            </tr>

                                                                                                        @endif
                                                                                                @endforeach
                                                                                    @endif
                                                    @endforeach
                                @endforeach

                </tbody>
            </table>
        </div>
    </div>

    <div class="data-table table-responsive align-middle tableStandard" id="approvedstaff_table_edit"
        style="display: none;">
        <div class="table-responsive">
            @php $i = 1; @endphp
                <table class="table table-bordered table-striped text-center w-100" id="approvedstaff_tables_edit">
                <thead>
                    <tr>
                        <th class="text-center" scope="col">No.</th>
                        <th class="text-center" scope="col">Picture</th>
                        <th class="text-center" scope="col"> Name</th>
                        <th class="text-center" scope="col">Station</th>
                        <th scope="col">Authorized Airport</th>
                        @foreach($staffServiceedit as $staffapproservice)
                            <th scope="col">{{ $staffapproservice->abbr }} </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @php $i = 1; @endphp
                                
                                @foreach($employees_staff->sortBy('name') as $employee)
                                                                @php
                                                                    $staffAssignments_edit = App\Models\StaffAirport::where('employee_id', $employee->id)->get();
                                                                    $staffairlineIdsEdit = [$airline_id]; //$staffAssignments_edit->unique('airline_id')->pluck('airline_id')->toArray();

                                                                    $staff_sla_Edit = \DB::table('airline_sla')
                                                                        ->whereIn('airline_id', $staffairlineIdsEdit)
                                                                        ->distinct('service_id')
                                                                        ->pluck('service_id')->toArray();

                                                                    $checkstaffServices = \DB::table('staff_airline_slas')
                                                                        ->whereIn('airline_id', $staffairlineIdsEdit)
                                                                        ->whereIn('service_id', $staff_sla_Edit)
                                                                        ->groupBy('service_id')
                                                                        ->pluck('service_id')
                                                                        ->toArray();

                                                                    $staffservices_edit = \App\Models\Admin\Service::whereIn('id', $staff_sla_Edit)->get();
                                                                    $staff_services_ids = $staffservices_edit->pluck('id')->toArray();
                                                                    $userDetail = App\Models\Employee::with('user', 'airports')->find($employee->id);
                                                                @endphp

                                                    @foreach($airlines as $airline)
                                                                            @if (in_array($airline->id, $staffairlineIdsEdit))
                                                                                        @php
                                                                                            $staffAirports = App\Models\StaffAirport::where('employee_id', $employee->id)
                                                                                                ->where('airline_id', $airline->id)
                                                                                                ->get();
                                                                                            $airportIds = $staffAirports->pluck('airport_id')->toArray();

                                                                                            $assignedAirports = App\Models\Admin\Airport::whereIn('id', $airportIds)
                                                                                                ->where('handling_airport', 1)
                                                                                                ->get();

                                                                                            $airlineRendered = false; // Flag to check if airline info is already rendered
                                                                                        @endphp

                                                                                        @foreach ($airports as $airport)
                                                                                                                    @php
                                                                                                                        $filteredService = DB::table('airline_sla')
                                                                                                                            ->where('airline_id', $airlineId)
                                                                                                                            ->where('airport_id', $airport?->id)
                                                                                                                            ->first();

                                                                                                                        $staffServiceedit_ids_data = DB::table('airline_sla')
                                                                                                                            ->where('airport_id', $airport?->id)
                                                                                                                            ->where('airline_id', $airline->id)
                                                                                                                            ->pluck('service_id')
                                                                                                                            ->toArray();
                                                                                                                    @endphp

                                                                                                @if ($filteredService?->airport_id == $airport?->id)
                                                                                                    <tr>
                                                                                                        <td class="text-center text-nowrap"></td>
                                                                                                        @if (!$airlineRendered)
                                                                                                            
                                                                                                            <td class="text-center text-nowrap">
                                                                                                            <span class="theme-avtar">{{ $i++ }}</span>
                                                                                                                @php
                                                                                                                    $profileImage = isset($employee->user) && !empty($employee->user->avatar)
                                                                                                                        ? asset('uploads/avatar/' . $employee->user->avatar)
                                                                                                                        : ($employee->gender === 'Female'
                                                                                                                            ? asset('uploads/avatar/female.jpg')
                                                                                                                            : asset('uploads/avatar/male.jpg'));
                                                                                                                @endphp
                                                                                                                <img class="rounded-circle" width="40" height="40" src="{{ $profileImage }}"
                                                                                                                    alt="Profile Image">
                                                                                                            </td>
                                                                                                            <td class="text-center text-nowrap">
                                                                                                                <a
                                                                                                                    href="{{ route('hr.staff.edit', ['staff' => Illuminate\Support\Facades\Crypt::encrypt($employee->id)]) }}">
                                                                                                                    {{ $employee->name }}
                                                                                                                </a>
                                                                                                            </td>
                                                                                                            <td class="text-center text-nowrap">
                                                                                                                @php
                                                                                                                    $users = \DB::table('users')->where('id', $employee->user_id)->first();
                                                                                                                    $staffairports = \DB::table('airports')
                                                                                                                        ->where('handling_airport', 1)
                                                                                                                        ->where('id', $users->airport_id)
                                                                                                                        ->first();
                                                                                                                @endphp
                                                                                                                {{ $staffairports?->iata_code ?? '' }}
                                                                                                            </td>
                                                                                                            @php                        $airlineRendered = true; @endphp
                                                                                                        @else
                                                                                                            <td></td>
                                                                                                            <td></td>
                                                                                                            <td></td>

                                                                                                        @endif

                                                                                                        <td class="text-center">{{ $airport->iata_code }} | {{ $airport->icao_code }}</td>

                                                                                                        @foreach ($staffServiceedit as $key => $service)
                                                                                                                                        @php
                                                                                                                                            $user = DB::table('hrm_employees')->where('id', $employee->id)->first();
                                                                                                                                            $isChecked = DB::table('staff_airline_slas')
                                                                                                                                                ->where('staff_id', $user->user_id)
                                                                                                                                                ->where('airline_id', $airline->id)
                                                                                                                                                ->where('airport_id', $airport->id)
                                                                                                                                                ->where('service_id', $service->id)
                                                                                                                                                ->exists() ? 'checked' : '';

                                                                                                                                            $filteredServicedata = DB::table('airline_sla')
                                                                                                                                                ->where('airline_id', $airlineId)
                                                                                                                                                ->where('airport_id', $airport->id)
                                                                                                                                                ->where('service_id', $service->id)
                                                                                                                                                ->first();

                                                                                                                                            $airportservice = DB::table('airline_sla')
                                                                                                                                                ->where('airline_id', $airlineId)
                                                                                                                                                ->where('airport_id', $airport->id)
                                                                                                                                                ->where('service_id', $service->id)
                                                                                                                                                ->exists();
                                                                                                                                        @endphp


                                                                                                            <td class="text-center">

                                                                                                                @if($airportservice)
                                                                                                                    <input class="h-15px w-15px rounded-0 my-1 form-check-input single-checkbox"
                                                                                                                        data-airline-id="{{ $airline->id }}" data-service-id="{{ $service->id }}"
                                                                                                                        data-airport-id="{{ $airport->id }}" data-user-id="{{ $userDetail?->user?->id }}"
                                                                                                                        type="checkbox" {{ $isChecked }} style="border-radius: 3px !important;" />


                                                                                                                @else

                                                                                                                @endif
                                                                                                            </td>

                                                                                                        @endforeach
                                                                                                    </tr>
                                                                                                @endif
                                                                                        @endforeach
                                                                            @endif
                                                    @endforeach
                                @endforeach
                    <div class="d-flex justify-content-end w-100">
                        <button type="button" id="submitSelection"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center d-none">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </tbody>
            </table>
        </div>
    </div>
</div>



@push('scripts')
    <!-- <script src="https://cdn.jsdelivr.net/npm/@flasher/flasher@latest/dist/flasher.min.js"></script> -->

    <script>

        $(document).ready(function () {
            // Initialize the first table
            if (!$.fn.DataTable.isDataTable('#approvedstaff_table')) {
                var staffList1 = $('#approvedstaff_table').DataTable({
                    processing: true,
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                    dom: 'lfrtip',
                    fixedHeader: true,
                    scrollX: true, // Enable horizontal scrolling
                    fixedColumns: {
                        leftColumns: 5 // Freeze the first three columns
                    },
                    language: {
                        info: "_TOTAL_ entries"
                    }
                });

                $('#search-input').on('keyup', function () {
                    staffList1.search($(this).val()).draw();
                });
            }

            // Initialize the second table
            if (!$.fn.DataTable.isDataTable('#approvedstaff_tables_edit')) {
                var staffList2 = $('#approvedstaff_tables_edit').DataTable({
                    processing: true,
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                    dom: 'lfrtip',
                    fixedHeader: true,
                    scrollX: true, // Enable horizontal scrolling
                    fixedColumns: {
                        leftColumns: 5 // Freeze the first three columns
                    },
                    language: {
                        info: "_TOTAL_ entries"
                    }
                });

                $('#search-input').on('keyup', function () {
                    staffList2.search($(this).val()).draw();
                });
            }

            // Adjust DataTable layout when showing the edit table
            $('#editButton').on('click', function () {
                // $('#approvedstaff_table').hide(); // Hide the first table
                // $('#approvedstaff_tables_edit').show(); // Show the edit table

                // Ensure proper column alignment for the edit table
                var table = $('#approvedstaff_tables_edit').DataTable();
                table.columns.adjust().fixedColumns().relayout();
            });
        });

        // $(document).ready(function () {
        //     // Initialize DataTable
        //     const approvedstaff_table_default = $('#approvedstaff_table_default').DataTable({
        //         "pageLength": 10, // Default pagination
        //         "dom": 'lrtip',   // Keeps only pagination and search
        //         "language": {
        //             "paginate": {
        //                 "next": 'Next',
        //                 "previous": 'Previous'
        //             },
        //             "info": "", // Removes "Showing X to Y of Z entries" text
        //             "search": "Search:"
        //         },
        //         "initComplete": function () {
        //             // Hide headers and table body dynamically
        //             $('#approvedstaff_table_default thead').hide();
        //             $('#approvedstaff_table_default tbody').hide();
        //         }
        //     });

        //     // Custom search bar handler
        //     $('#approvedairlineOperatorSearch').on('keyup', function () {
        //         approvedstaff_table_default.search($(this).val()).draw();
        //     });
        // });

        //     $(document).ready(function () {
        //     // Initialize DataTables
        //     const table = $('#approvedstaff_table_default').DataTable({
        //         paging: true,        // Enable pagination
        //         searching: true,     // Enable searching
        //         info: true,          // Display table information
        //         autoWidth: false,    // Disable auto column width adjustment
        //         order: [],           // Disable initial sorting
        //         language: {
        //             search: "Filter records:", // Customize the search label
        //         }
        //     });

        //     // Link the external search input field
        //     $('#approvedairlineOperatorSearch').on('keyup', function () {
        //         table.search(this.value).draw();
        //     });
        // });
        $('#submitSelection').off('click').on('click', function () {
            console.log('Save button clicked');
            var requests = [];

            $('.single-checkbox').each(function () {
                var temp = {};
                temp['isChecked'] = $(this).prop('checked');
                temp['airlineId'] = $(this).data('airline-id');
                temp['serviceId'] = $(this).data('service-id');
                temp['userId'] = $(this).data('user-id');
                temp['airportId'] = $(this).data('airport-id'); // Add airport_id here

                requests.push(temp);
            });

            $.ajax({
                type: 'POST',
                url: '/hr/store-staff-all-services',
                contentType: 'application/json',
                data: JSON.stringify({
                    allCheckboxes: requests,
                    _token: '{{ csrf_token() }}'
                }),
                success: function (response) {
                    $.get('/get-flash-message', function (flasherHtml) {
                        $('#flash-message-container').html(flasherHtml);
                    });
                    setTimeout(function () {
                        location.reload();
                    }, 3000); // Refresh the page after 5 seconds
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

        // Function to update "Select All" checkbox based on row checkboxes
        function updateSelectAllCheckbox(row) {
            var allCheckboxes = row.find('.single-checkbox');
            var allChecked = true;

            allCheckboxes.each(function () {
                if (!$(this).prop('checked')) {
                    allChecked = false;
                    return false;
                }
            });

            row.find('.row-checkbox').prop('checked', allChecked);
        }

        $('tbody tr').each(function () {
            updateSelectAllCheckbox($(this));
        });

        function toggleTables() {
            var table1 = document.getElementById("approvedstaff_table_edit");
            var table2 = document.getElementById("approvedstaff_table_default");
            var submitSelection = document.getElementById("submitSelection");

            // Toggle visibility
            if (table1.style.display === "none") {
                table1.style.display = "block";  // Show table1
                table1.classList.add('d-inline-block');
                table2.style.display = "none";   // Hide table2

                $('#submitSelection').removeClass('d-none');

            } else {
                table1.style.display = "none";   // Hide table1
                table1.classList.remove('d-inline-block');
                table2.style.display = "block";  // Show table2
                $('#submitSelection').addClass('d-none');

            }
        }
        // $('#authorizeAccessButtons').one('click', function () {
        //     console.log('Authorize Access button clicked.');
        //     let selectedOptions = $('#employeeSelection option:selected');
        //     let selectedEmployees = [];
        //     let airportIds = [];

        //     console.log('Selected options:', selectedOptions);

        //     // Gather selected employee IDs and airport IDs
        //     selectedOptions.each(function () {
        //         selectedEmployees.push($(this).val());
        //         airportIds.push($(this).data('airport-id'));
        //     });

        //     console.log('Selected Employees:', selectedEmployees);
        //     console.log('Airport IDs:', airportIds);

        //     if (selectedEmployees.length === 0) {
        //         console.log('No employees selected.');
        //         alert('Please select at least one employee.');
        //         return;
        //     }

        //     console.log('Preparing to send AJAX request.');
        //     $.ajax({
        //         url: '{{ route("admin.authorize.access") }}',
        //         method: 'POST',
        //         data: {
        //             _token: '{{ csrf_token() }}',
        //             employee_ids: selectedEmployees,
        //             airport_ids: airportIds,
        //             airline_id: '{{ $airlineId }}'
        //         },
        //         dataType: 'json',
        //         success: function (response) {
        //             console.log('Server response:', response);
        //             if (response.success) {
        //                 console.log('Access authorized successfully.');
        //                 renderFlashMessage();
        //                 setTimeout(function () {
        //                     location.reload();
        //                 }, 5000); // Refresh the page after 5 seconds
        //                 $('#employeeSelection').val(null).trigger('change');

        //                 // Second AJAX call
        //                 $.ajax({
        //                     url: '/get-additional-data',
        //                     method: 'GET',
        //                     dataType: 'json',
        //                     success: function(response) {
        //                         console.log('Additional data:', response);
        //                         // Handle additional data
        //                     },
        //                     error: function(xhr) {
        //                         console.error("An error occurred while fetching additional data: ", xhr);
        //                         handleError(xhr);
        //                     }
        //                 });
        //             }
        //         },
        //         error: function (xhr) {
        //             console.error("An error occurred: ", xhr);
        //             handleError(xhr);
        //         }
        //     });
        // });


        $(document).ready(function () {
            // Remove any existing click handlers to ensure no duplicate bindings
            $('#authorizeAccessButtons').off('click').one('click', function (e) {
                e.preventDefault(); // Prevent default behavior
                e.stopPropagation(); // Prevent event bubbling

                console.log('Authorize Access button clicked.');

                let selectedOptions = $('#employeeSelection option:selected');
                let selectedEmployees = [];
                let airportIds = [];

                console.log('Selected options:', selectedOptions);

                // Gather selected employee IDs and airport IDs
                selectedOptions.each(function () {
                    selectedEmployees.push($(this).val());
                    airportIds.push($(this).data('airport-id'));
                });

                console.log('Selected Employees:', selectedEmployees);
                console.log('Airport IDs:', airportIds);

                if (selectedEmployees.length === 0) {
                    console.log('No employees selected.');
                    alert('Please select at least one employee.');
                    return;
                }

                console.log('Preparing to send AJAX request.');
                $.ajax({
                    url: '{{ route("admin.authorize.access") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        employee_ids: selectedEmployees,
                        airport_ids: airportIds,
                        airline_id: '{{ $airlineId }}'
                    },
                    dataType: 'json',
                    success: function (response) {
                        console.log('Server response:', response);
                        if (response.success) {
                            console.log('Access authorized successfully.');
                            renderFlashMessage();

                            // Clear the selection
                            $('#employeeSelection').val(null).trigger('change');

                            // Schedule a page reload after 5 seconds
                            setTimeout(function () {
                                location.reload();
                            }, 5000);

                            // Second AJAX call for additional data
                            // fetchAdditionalData();
                        } else {
                            console.error('Authorization failed. Server response:', response);
                        }
                    },
                    error: function (xhr) {
                        console.error("An error occurred: ", xhr);
                        handleError(xhr);
                    }
                });
            });

            // Function to fetch additional data

        });

        function renderFlashMessage() {
            $.get('/get-flash-message', function (flasherHtml) {
                $('#flash-message-container').html(flasherHtml);
            });
        }
        function handleError(xhr) {
            console.error("An error occurred: ", xhr);
            let message = xhr.responseJSON?.message || 'An unexpected error occurred.';
            toastr.error(message);
        }
        function filterTable() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toLowerCase();
            const table = document.getElementById('approvedstaff_table_default');
            const rows = table.getElementsByTagName('tr');

            for (let i = 1; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                let match = false;

                for (let j = 0; j < cells.length; j++) {
                    if (cells[j].innerText.toLowerCase().includes(filter)) {
                        match = true;
                        break;
                    }
                }
                rows[i].style.display = match ? '' : 'none';
            }
        }
        function filterTable() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toLowerCase();
            const table = document.getElementById('approvedstaff_table_edit');
            const rows = table.getElementsByTagName('tr');

            for (let i = 1; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                let match = false;

                for (let j = 0; j < cells.length; j++) {
                    if (cells[j].innerText.toLowerCase().includes(filter)) {
                        match = true;
                        break;
                    }
                }
                rows[i].style.display = match ? '' : 'none';
            }
        }
        function filterTable() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toLowerCase();
            const table = document.getElementById('approvedstaff_tables_edit');
            const rows = table.getElementsByTagName('tr');

            for (let i = 1; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                let match = false;

                for (let j = 0; j < cells.length; j++) {
                    if (cells[j].innerText.toLowerCase().includes(filter)) {
                        match = true;
                        break;
                    }
                }
                rows[i].style.display = match ? '' : 'none';
            }
        }

    </script>
@endpush