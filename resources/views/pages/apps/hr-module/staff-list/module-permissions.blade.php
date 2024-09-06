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
                <div class="row">
                    <div class="col-xl-12">

                        <div class="data-table table-responsive align-middle">
                            <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
                                <thead class="">
                                    <tr>
                                        <th colspan="2">Preferences</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Airport</td>
                                        <td class="text-primary text-start">FRA</td>
                                    </tr>
                                    <tr>
                                        <td>Airline</td>
                                        <td class="text-primary d-flex">
                                            <div class="input-group w-100px">
                                                <select type="text" class="input rounded w-150px">
                                                    <option selected="" disabled="">Select Airline</option>
                                                    <option value="1">Airline 1</option>
                                                    <option value="2">Airline 2</option>
                                                    <option value="3">Airline 3</option>
                                                    <option value="4">Airline 4</option>
                                                </select>
                                            </div>
                                            <div class="btn-group btn-group-sx ms-6 p-0" role="group"
                                                aria-label="Basic example">
                                                <button type="button" class="blueBtn rounded-start"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="16"
                                                        height="16" fill="currentColor" class="bi bi-check-lg "
                                                        viewBox="0 0 16 16">
                                                        <path
                                                            d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                                        </path>
                                                    </svg></button>
                                                <button type="button" class="deleteBtn rounded-end"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="16"
                                                        height="16" fill="currentColor"
                                                        class="bi bi-x-lg  w-15px h-16px" viewBox="0 0 16 16">
                                                        <path
                                                            d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                                        </path>
                                                    </svg></button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
    
                        </div>
                        <div class="data-table table-responsive align-middle">
                            <div class="" role="group" aria-label="Basic example">
                                <button type="button" class="greenBtn">Select All</button>
                                <button type="button" class="editBtn ">Deselect All</button>
                                <button type="button" class="blueBtn ">Save</button>
                                <button type="button" class="deleteBtn ">Cancel</button>
                            </div>
                            <table class="table tableStandard table-bordered table-hover border-dark mt-2 align-middle">
                                <thead class="">
                                    <tr>
                                        <th colspan="5">Admin</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Aircraft Registration</td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-" id="exampleCheck1"><span
                                                class="ms-2">View</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Create</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Edit</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Delete</span></td>
                                    </tr>
                                    <tr>
                                        <td>Aircraft Types</td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-" id="exampleCheck1"><span
                                                class="ms-2">View</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Create</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Edit</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Delete</span></td>
                                    </tr>
                                    <tr>
                                        <td>Airline</td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-" id="exampleCheck1"><span
                                                class="ms-2">View</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Create</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Edit</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Delete</span></td>
                                    </tr>
                                    <tr>
                                        <td>Airport</td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-" id="exampleCheck1"><span
                                                class="ms-2">View</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Create</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Edit</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Delete</span></td>
                                    </tr>
                                    <tr>
                                        <td>Department</td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-" id="exampleCheck1"><span
                                                class="ms-2">View</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Create</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Edit</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Delete</span></td>
                                    </tr>
                                    <tr>
                                        <td>Organisaion</td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-" id="exampleCheck1"><span
                                                class="ms-2">View</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Create</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Edit</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Delete</span></td>
                                    </tr>
                                    <tr>
                                        <td>Users Admin</td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-" id="exampleCheck1"><span
                                                class="ms-2">View</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Create</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Edit</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Delete</span></td>
                                    </tr>
                                    <tr>
                                        <td>Flight Numbers</td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-" id="exampleCheck1"><span
                                                class="ms-2">View</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Create</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Edit</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Delete</span></td>
                                    </tr>
                                    <tr>
                                        <td>Delay Codes</td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-" id="exampleCheck1"><span
                                                class="ms-2">View</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Create</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Edit</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Delete</span></td>
                                    </tr>
                                    <tr>
                                        <td>Flights</td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-" id="exampleCheck1"><span
                                                class="ms-2">View</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Create</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Edit</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Delete</span></td>
                                    </tr>
                                    <tr>
                                        <td>Email Notification</td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-" id="exampleCheck1"><span
                                                class="ms-2">View</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Create</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Edit</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Delete</span></td>
                                    </tr>
                                    <tr>
                                        <td>Airline Service</td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-" id="exampleCheck1"><span
                                                class="ms-2">View</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Create</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Edit</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded" id="exampleCheck1"><span
                                                class="ms-2">Delete</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

</x-default-layout>
