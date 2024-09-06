<x-default-layout>
    @section('title')
        Edit Staff
    @endsection
    <?php
    ?>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#">Create Staff</a></li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header pb-2 ps-5">
                    {{-- {{ Form::model($userDetail, ['route' => ['hr.update.account'], 'method' => 'post', 'enctype' => 'multipart/form-data', 'id' => 'myForm']) }}
                    @csrf --}}
                    {{-- <h5 class="mb-0">{{ __('General Information') }}</h5> --}}
                    {{-- <small> {{ __('Details about your personal information') }}</small> --}}
                    <div class="row pt-4">
                        <div class="col-lg-3 col-sm-6">
                            <div class="my-3 d-flex justify-content-center align-items-center">
                                <div class="w-150px symbol symbol-120px symbol-lg-130px flex-column">
                                    <img id="blah" width="100" onclick="document.getElementById('fileInput').click();" class="uploadBtn w-150px" data-bs-toggle="tooltip"  data-bs-placement="bottom" data-bs-custom-class="custom-tooltip" data-bs-title="Click here to upload image"src="{{ isset($userDetail->user) && !empty($userDetail->user->avatar) ? asset('storage/uploads/avatar/' . $userDetail->user->avatar) : asset('storage/uploads/avatarmalewali_1725455279.png') }}"/>
                                    <input type="file" name="profile" id="fileInput" style="display: none;" />
                                    <button class="deleteBtn rounded px-0 mt-2" >
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 h-20px w-20px">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                          </svg>
            
                                    </button>
                                </div>
                            </div>
                        </div>
            
                        <div class="col-lg-5 col-sm-6">
                            <div class="d-flex justify-content-between align-items-start flex-wrap mb-2 ">
            
                                <div class="d-flex flex-column">
                                    <h2 class="mb-0 p-2"> <strong>
                                        {{-- {{ $userDetail->name }} --}}
                                    </strong></h2>
                                    <h5 class="mb-0 text-muted p-1">
                                        {{-- <i class="fa fa-user"></i>
                                        @php
                                            $positions = null;
                                            if (!is_null($userDetail)) {
                                                $positions = DB::table('positions')
                                                    ->where('id', $userDetail->designation_id)
                                                    ->first();
                                            }
                                        @endphp
                                        {{ $positions->name ?? 'N/A' }} --}}
                                    </h5>
            
            
            
                                    <h5 class="mb-0 text-muted p-1"> <i class="fa fa-envelope" aria-hidden="true"></i>
                                        {{-- {{ $userDetail->email }}</h5> --}}
                                    <h5 class="mb-0 text-muted p-1">
                                        <i class="fa fa-map-marker" aria-hidden="true"></i>
                                        {{-- @php
                                            if (isset($userDetail) && $userDetail) {
                                                $airports = DB::table('users')
                                                    ->where('id', $userDetail->user_id)
                                                    ->first();
            
                                                if ($airports) {
                                                    $airport_name = DB::table('airports')
                                                        ->where('id', $airports->airport_id)
                                                        ->first();
                                                    if ($airport_name) {
                                                        echo '<span class="badge text-muted">' .
                                                            $airport_name->iata_code .
                                                            '</span>'; // Assuming 'iata_code' is the field you want to display
                                                    } else {
                                                        echo '<span class="badge text-muted">No Airports found</span>';
                                                    }
                                                } else {
                                                    echo '<span class="badge text-muted">No Airports found</span>';
                                                }
                                            } else {
                                                echo '<span class="badge text-muted">User details not available</span>';
                                            }
                                        @endphp --}}
                                    </h5>
            
                                </div>
                            </div>
                            <div class="d-flex flex-wrap flex-stack">
                                <div class="d-flex flex-column flex-grow-1 pe-8">
                                    <div class="d-flex flex-wrap">
                                        <div class="border border-gray-300 border-dashed rounded min-w-125px py-1 px-3 mx-1 mb-3">
                                            <div class="d-flex align-items-center">
                                                <div class="fs-6 fw-bold">11</div>
                                            </div>
                                            <div class="fw-semibold fs-7 text-gray-500">Authorized Airlines</div>
                                        </div>
                                        <div class="border border-gray-300 border-dashed rounded min-w-125px py-1 px-3 mx-1 mb-3">
                                            <div class="d-flex align-items-center">
                                                <div class="fs-6 fw-bold"></div>
                                            </div>
                                            <div class="fw-semibold fs-7 text-gray-500">KPIs</div>
                                        </div>
                                        <div class="border border-gray-300 border-dashed rounded min-w-125px py-1 px-3 mx-1 mb-3">
                                            <div class="d-flex align-items-center">
                                                <div class="fs-6 fw-bold">25</div>
                                            </div>
                                            <div class="fw-semibold fs-7 text-gray-500">SLA Performed</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
            
            
                        </div>
                        <div class="col-lg-4 col-sm-6 border-start">
                            <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
            
                                <div class="d-flex flex-column">
                                    <h4 class="mb-0 p-2">Reports To {{ $employeesReportingTo->name ?? 'N/A' }}</h4>
            
                                    <h5 class="mb-0 text-muted p-1">
                                        <i class="fa fa-user"></i>
                                        {{-- @php
                                            $positions = null;
                                            if($employeesReportingTo) {
                                                $positions = DB::table('positions')->where('id', $employeesReportingTo->designation_id)->first();
                                            }
                                        @endphp
                                        {{ $positions->name ?? 'N/A' }} --}}
                                    </h5>
            
                                    <h5 class="mb-0 text-muted p-1"> <i class="fa fa-envelope" aria-hidden="true"></i>
                                        {{-- {{ $employeesReportingTo->email ?? 'N/A' }} --}}
                                    </h5>
            
                                    <h5 class="mb-0 text-muted p-1">
                                        <i class="fa fa-map-marker" aria-hidden="true"></i>
            
                                        {{-- @php
                                            if ($employeesReportingTo) {
                                                $airports = DB::table('users')
                                                    ->where('id', $employeesReportingTo->user_id)
                                                    ->first();
            
                                                if ($airports) {
                                                    $airport_name = DB::table('airports')
                                                        ->where('id', $airports->airport_id)
                                                        ->first();
                                                    if ($airport_name) {
                                                        echo '<span class="badge text-muted">' .
                                                            $airport_name->iata_code .
                                                            '</span>'; // Assuming 'iata_code' is the field you want to display
                                                    } else {
                                                        echo '<span class="badge text-muted">No Airports found</span>';
                                                    }
                                                } else {
                                                    echo '<span class="badge text-muted">No Airports found</span>';
                                                }
                                            } else {
                                                echo '<span class="badge text-muted">No Employees Reporting To found</span>';
                                            }
                                        @endphp --}}
                                    </h5>
            
                                </div>
            
                            </div>
                        </div>
                        <ul class="nav nav-tabs nav-line-tabs" role="tablist">
                            <li class="nav-item-inner" role="presentation">
                                <a 
                                {{-- href="/hr/staff/{{ \Illuminate\Support\Facades\Crypt::encrypt($employee->id) }}/edit#useradd-Readnsign" --}}
                                    class="{{ request()->is('hr/staff/*/edit*') ? 'active' : '' }} nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 ">
                                    {{ __('General Info') }}
                                </a>
                            </li>
            
                            <li class="nav-item-inner" role="presentation">
                                <a 
                                {{-- href="/hr/read-sign/{{ \Illuminate\Support\Facades\Crypt::encrypt($employee->id) }}" --}}
                                    class="{{ request()->is('hr/read-sign/*') ? 'active' : '' }} nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 ">
                                    {{ __('Read & Sign') }}
                                </a>
                            </li>
                            <li class="nav-item-inner" role="presentation">
                                <a 
                                {{-- href="/staff-service/{{ \Illuminate\Support\Facades\Crypt::encrypt($employee->id) }}" --}}
                                    class="{{ request()->is('staff-service/*') ? 'active' : '' }} nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 ">
                                    {{ __('Services') }}
                                </a>
                            </li>
                            <li class="nav-item-inner" role="presentation">
                                <a href="#licenseapprovals"
                                    class="{{ request()->is('#licenseapprovals') ? 'active' : '' }} nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 ">
                                    {{ __('License Approvals') }}
                                </a>
                            </li>
                            <li class="nav-item-inner" role="presentation">
                                <a href="{{url('/modulespermissions')}}"
                                    class="{{ request()->is('#useradd-1') ? 'active' : '' }} nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 ">
                                    {{ __('Modules Permissions') }}
                                </a>
                            </li>
                            <li class="nav-item-inner" role="presentation">
                                <a href="{{url('/rostershours')}}"
                                    class="{{ request()->is('#useradd-1') ? 'active' : '' }} nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 ">
                                    {{ __('Rosters / Hours') }}
                                </a>
                            </li>
                            <li class="nav-item-inner" role="presentation">
                                <a href="{{url('/officedutiestraining')}}"
                                    class="{{ request()->is('#useradd-1') ? 'active' : '' }} nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 ">
                                    Office Duties / Training
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            
            </div>
            <div class="card-body">
                <div class="row  align-items-center mt-4">
                    <div class="col-lg-2 col-sm-6 d-flex align-items-center">
                        <label class="w-50px me-3">Period</label>
                        <div class="input-group">
                            <select type="text" class="input rounded w-125px h-25px">
                                <option selected="" disabled="">Select Period</option>
                                <option value="1">Period 1</option>
                                <option value="2">Period 2</option>
                                <option value="3">Period 3</option>
                                <option value="4">Period 4</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 d-flex align-items-center">
                        <label class="w-50px me-3">From</label>
                        <div class="input-group">
                            <input required="" type="date" name="text" autocomplete="off"
                                class="input rounded w-125px h-25px" value="">
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 d-flex align-items-center">
                        <label class="w-50px me-3">To</label>
                        <div class="input-group">
                            <input required="" type="date" name="text" autocomplete="off"
                                class="input rounded w-125px h-25px" value="">
                        </div>
                    </div>

                    <div class="col-lg-1 col-sm-6 ps-3">
                        <button class="submitButton">Submit</button>
                    </div>
                </div>
                <div>
                    <h5 class="text-danger">All times in UTC</h5>
                </div>
                <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
                    <li class="nav-item-inner" role="presentation">
                        <a role="tab" aria-selected="true" href="#roster" data-bs-toggle="tab"
                            class="active nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative">
                            Roster
                            <span class="underline"></span>

                        </a>
                    </li>
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                            role="tab" aria-selected="false" href="#office" data-bs-toggle="tab"
                            tabindex="-1">
                            Office Duties
                            <span class="underline"></span>

                        </a>
                    </li>
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                            role="tab" aria-selected="false" href="#total" data-bs-toggle="tab"
                            tabindex="-1">
                            Total
                            <span class="underline"></span>

                        </a>
                    </li>
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                            role="tab" aria-selected="false" href="#daily" data-bs-toggle="tab"
                            tabindex="-1">
                            Daily
                            <span class="underline"></span>

                        </a>
                    </li>
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                            role="tab" aria-selected="false" href="#monthly" data-bs-toggle="tab"
                            tabindex="-1">
                            Monthly
                            <span class="underline"></span>

                        </a>
                    </li>
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                            role="tab" aria-selected="false" href="#yearly" data-bs-toggle="tab"
                            tabindex="-1">
                            Yearly
                        </a>
                    </li>
                </ul>
                <div class="tab-content ">
                    <div class="tab-pane fade show active " id="roster" role="tabpanel"
                        aria-labelledby="flightsTab-tab">
                        <div class="row">
                            <div class="col ms-0 searchCol">
                                <div class="d-flex align-items-center position-relative my-1">
                                    <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <input type="text" data-kt-docs-table-filter="search"
                                        name="datatables-search" class="input rounded py-2 w-250px ps-15"
                                        placeholder="Search ">
                                </div>
                            </div>
                            <div class="col-sm-5 mt-1 m-t-1">
                                <div class="d-flex justify-content-end exportBtns">
                                    <button type="button" class="btn btn-primary btn-sm  me-3"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-exit-down fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Export Report
                                    </button>
                                    <div id="kt_datatable_export_menu"
                                        class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                        data-kt-menu="true">
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3"
                                                data-kt-export="copy">Copy to clipboard</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3"
                                                data-kt-export="excel">Export as Excel</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3"
                                                data-kt-export="csv">Export as CSV</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3"
                                                data-kt-export="pdf">Export as PDF</a>
                                        </div>
                                    </div>
                                    <div id="kt_datatable_export_buttons" class="d-none"></div>
                                    <div data-kt-docs-table-toolbar="base">
                                        <button type="button" class="btn btn-primary btn-sm"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                            <i class="ki-duotone ki-filter fs-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            Filters
                                        </button>
                                        <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                            data-kt-menu="true" id="kt-toolbar-filter">
                                            <div class="px-7 py-5">
                                                <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                            </div>
                                            <div class="separator border-gray-200"></div>
                                            <div class="px-7 py-5">
                                                <section class="mb-10">
                                                    <label
                                                        class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                    <div class="d-flex flex-column flex-wrap fw-semibold">
                                                        <select
                                                            class="form-select form-select-sm form-select-solid"
                                                            name="filter_status" id="filter_status">
                                                            <option selected="" value="Y">Online
                                                            </option>
                                                            <option value="N">Offline</option>&gt;
                                                        </select>
                                                    </div>
                                                </section>

                                                <div class="d-flex justify-content-end">
                                                    <button
                                                        class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                        data-kt-menu-dismiss="true"
                                                        data-kt-docs-table-filter="reset">Reset</button>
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
                        <div class="data-table table-responsive align-middle">
                            <table
                                class="table tableStandard table-bordered table-hover border-dark mt-2 align-middle">
                                <thead class="">
                                    <tr>
                                        <th class="px-5" nowrap="nowrap">Flight Number</th>
                                        <th class="px-5" nowrap="nowrap">Sector</th>
                                        <th class="px-5" nowrap="nowrap">Service Type</th>
                                        <th class="px-5" nowrap="nowrap">Date Time</th>
                                        <th class="px-5" nowrap="nowrap">Service</th>
                                        <th class="px-5" nowrap="nowrap">PLN - Star Date Time</th>
                                        <th class="px-5" nowrap="nowrap">ACT - Star Date Time</th>
                                        <th class="px-5" nowrap="nowrap">PLN - Release Date Time</th>
                                        <th class="px-5" nowrap="nowrap">ACT - Release Date Time</th>
                                        <th class="px-5" nowrap="nowrap">PLN - Duration</th>
                                        <th class="px-5" nowrap="nowrap">ACT - Duration</th>
                                        <th class="px-5" nowrap="nowrap">RMKS</th>
                                        <th class="px-5" nowrap="nowrap">Signature</th>
                                        <th class="px-5" nowrap="nowrap">Date</th>

                                    </tr>
                                </thead>
                                <tbody>

                                    <tr>
                                        <td class="text-nowrap"><a href="#">AZ-407</a></td>
                                        <td class="text-nowrap">FRA-FCO</td>
                                        <td class="text-nowrap">
                                            <div class="label-warning-ActStaff text-light rounded w-75px fs-8 ">
                                                DEPARTURE</div>
                                        </td>
                                        <td class="text-nowrap">2024-02-10 16:55</td>
                                        <td class="text-nowrap"><a href="#">CKIN</a></td>
                                        <td class="text-nowrap">2024-02-10 14:55</td>
                                        <td class="text-nowrap">-</td>
                                        <td class="text-nowrap">2024-02-10 16:10</td>
                                        <td class="text-nowrap">-</td>
                                        <td class="text-nowrap">01:15</td>
                                        <td class="text-nowrap">-</td>
                                        <td class="text-nowrap"></td>
                                        <td class="text-nowrap"></td>
                                        <td class="text-nowrap"></td>
                                    </tr>
                                    <tr>
                                        <td class="text-nowrap"><a href="#">LO-380</a></td>
                                        <td class="text-nowrap">FRA-WAW</td>
                                        <td class="text-nowrap">
                                            <div class="label-warning-ActStaff text-light rounded w-75px fs-8 ">
                                                DEPARTURE</div>
                                        </td>
                                        <td class="text-nowrap">2024-02-10 18:50</td>
                                        <td class="text-nowrap"><a href="#">B-COOR</a></td>
                                        <td class="text-nowrap">2024-02-10 17:50</td>
                                        <td class="text-nowrap">-</td>
                                        <td class="text-nowrap">2024-02-10 18:50</td>
                                        <td class="text-nowrap">-</td>
                                        <td class="text-nowrap">01:00</td>
                                        <td class="text-nowrap">-</td>
                                        <td class="text-nowrap"></td>
                                        <td class="text-nowrap"></td>
                                        <td class="text-nowrap"></td>
                                    </tr>
                                    <tr>
                                        <td class="text-nowrap"><a href="#">LO-380</a></td>
                                        <td class="text-nowrap">FRA-WAW</td>
                                        <td class="text-nowrap">
                                            <div class="label-warning-ActStaff text-light rounded w-75px fs-8 ">
                                                DEPARTURE</div>
                                        </td>
                                        <td class="text-nowrap">2024-02-10 18:50</td>
                                        <td class="text-nowrap"><a href="#">C-COOR</a></td>
                                        <td class="text-nowrap">2024-02-10 16:50</td>
                                        <td class="text-nowrap">-</td>
                                        <td class="text-nowrap">2024-02-10 17:50</td>
                                        <td class="text-nowrap">-</td>
                                        <td class="text-nowrap">01:00</td>
                                        <td class="text-nowrap">-</td>
                                        <td class="text-nowrap"></td>
                                        <td class="text-nowrap"></td>
                                        <td class="text-nowrap"></td>
                                    </tr>
                                    <tr>
                                        <td class="text-nowrap" colspan="14">Showing 1 to 3 of 3 entries</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade " id="office" role="tabpanel"
                        aria-labelledby="flightsTab-tab">
                        <div class="row">
                            <div class="col ms-0 searchCol">
                                <div class="d-flex align-items-center position-relative my-1">
                                    <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <input type="text" data-kt-docs-table-filter="search"
                                        name="datatables-search" class="input rounded py-2 w-250px ps-15"
                                        placeholder="Search ">
                                </div>
                            </div>
                            <div class="col-sm-5 mt-1 m-t-1">
                                <div class="d-flex justify-content-end exportBtns">
                                    <button type="button" class="btn btn-primary btn-sm  me-3"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-exit-down fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Export Report
                                    </button>
                                    <div id="kt_datatable_export_menu"
                                        class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                        data-kt-menu="true">
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3"
                                                data-kt-export="copy">Copy to clipboard</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3"
                                                data-kt-export="excel">Export as Excel</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3"
                                                data-kt-export="csv">Export as CSV</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3"
                                                data-kt-export="pdf">Export as PDF</a>
                                        </div>
                                    </div>
                                    <div id="kt_datatable_export_buttons" class="d-none"></div>
                                    <div data-kt-docs-table-toolbar="base">
                                        <button type="button" class="btn btn-primary btn-sm"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                            <i class="ki-duotone ki-filter fs-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            Filters
                                        </button>
                                        <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                            data-kt-menu="true" id="kt-toolbar-filter">
                                            <div class="px-7 py-5">
                                                <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                            </div>
                                            <div class="separator border-gray-200"></div>
                                            <div class="px-7 py-5">
                                                <section class="mb-10">
                                                    <label
                                                        class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                    <div class="d-flex flex-column flex-wrap fw-semibold">
                                                        <select
                                                            class="form-select form-select-sm form-select-solid"
                                                            name="filter_status" id="filter_status">
                                                            <option selected="" value="Y">Online
                                                            </option>
                                                            <option value="N">Offline</option>&gt;
                                                        </select>
                                                    </div>
                                                </section>

                                                <div class="d-flex justify-content-end">
                                                    <button
                                                        class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                        data-kt-menu-dismiss="true"
                                                        data-kt-docs-table-filter="reset">Reset</button>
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
                        <div class="data-table table-responsive align-middle">
                            <table
                                class="table tableStandard table-bordered table-hover border-dark mt-2 align-middle">
                                <thead class="">
                                    <tr>
                                        <th colspan="">No</th>
                                        <th colspan="">Duty</th>
                                        <th colspan="">Airline</th>
                                        <th colspan="">From</th>
                                        <th colspan="">To</th>
                                        <th colspan="">Duration</th>
                                        <th colspan="">RMKS</th>
                                        <th colspan="">Signature</th>
                                        <th colspan="">Date</th>


                                    </tr>
                                </thead>
                                <tbody>

                                    <tr>
                                        <td>Total</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>00:00</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        <td colspan="9">Showing 1 to 1 of 1 entries</td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                    </div>
                    <div class="tab-pane fade " id="total" role="tabpanel"
                        aria-labelledby="flightsTab-tab">
                        <div class="row">
                            <div class="col ms-0 searchCol">
                                <div class="d-flex align-items-center position-relative my-1">
                                    <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <input type="text" data-kt-docs-table-filter="search"
                                        name="datatables-search" class="input rounded py-2 w-250px ps-15"
                                        placeholder="Search ">
                                </div>
                            </div>
                            <div class="col-sm-5 mt-1 m-t-1">
                                <div class="d-flex justify-content-end exportBtns">
                                    <button type="button" class="btn btn-primary btn-sm  me-3"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-exit-down fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Export Report
                                    </button>
                                    <div id="kt_datatable_export_menu"
                                        class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                        data-kt-menu="true">
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3"
                                                data-kt-export="copy">Copy to clipboard</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3"
                                                data-kt-export="excel">Export as Excel</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3"
                                                data-kt-export="csv">Export as CSV</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3"
                                                data-kt-export="pdf">Export as PDF</a>
                                        </div>
                                    </div>
                                    <div id="kt_datatable_export_buttons" class="d-none"></div>
                                    <div data-kt-docs-table-toolbar="base">
                                        <button type="button" class="btn btn-primary btn-sm"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                            <i class="ki-duotone ki-filter fs-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            Filters
                                        </button>
                                        <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                            data-kt-menu="true" id="kt-toolbar-filter">
                                            <div class="px-7 py-5">
                                                <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                            </div>
                                            <div class="separator border-gray-200"></div>
                                            <div class="px-7 py-5">
                                                <section class="mb-10">
                                                    <label
                                                        class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                    <div class="d-flex flex-column flex-wrap fw-semibold">
                                                        <select
                                                            class="form-select form-select-sm form-select-solid"
                                                            name="filter_status" id="filter_status">
                                                            <option selected="" value="Y">Online
                                                            </option>
                                                            <option value="N">Offline</option>&gt;
                                                        </select>
                                                    </div>
                                                </section>

                                                <div class="d-flex justify-content-end">
                                                    <button
                                                        class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                        data-kt-menu-dismiss="true"
                                                        data-kt-docs-table-filter="reset">Reset</button>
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
                        <div class="data-table table-responsive align-middle">
                            <table
                                class="table tableStandard table-bordered table-hover border-dark mt-2 align-middle">
                                <thead class="">
                                    <tr>
                                        <th colspan="">Total Office Duties</th>
                                        <th colspan="">Total Planned Hours</th>
                                        <th colspan="">Total Actual Hours</th>
                                        <th colspan="">Total Total Hours</th>
                                        <th colspan="">Normal Hours</th>
                                        <th colspan="">Night Shift (NS)</th>
                                        <th colspan="">Weekend (WE)</th>
                                        <th colspan="">Public Holiday (PH)</th>



                                    </tr>
                                </thead>
                                <tbody>

                                    <tr>
                                        <td>0</td>
                                        <td>3.25</td>
                                        <td>0</td>
                                        <td>0</td>
                                        <td>0</td>
                                        <td>0</td>
                                        <td>0</td>
                                        <td>0</td>

                                    </tr>

                                    <tr>
                                        <td colspan="8">Showing 1 to 1 of 1 entries</td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                    </div>
                    <div class="tab-pane fade " id="daily" role="tabpanel"
                        aria-labelledby="flightsTab-tab">
                        Daily
                    </div>
                    <div class="tab-pane fade " id="monthly" role="tabpanel"
                        aria-labelledby="flightsTab-tab">
                        Monthly
                    </div>
                    <div class="tab-pane fade " id="yearly" role="tabpanel"
                        aria-labelledby="flightsTab-tab">

                        Yearly
                    </div>
                </div>
            </div>
        </div>

    </div>

</x-default-layout>
