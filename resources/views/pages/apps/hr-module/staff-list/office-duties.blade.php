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
                <div>
                    <button type="submit" class="btn btn-primary py-1 px-2 fs-7 ms-3">Export</button>
                    <button type="submit" class="btn btn-primary py-1 px-2 fs-7">Edit</button>

                </div>
                <div class="data-table table-responsive align-middle">
                    <table class="table tableStandard table-bordered table-hover border-dark mt-2 align-middle">
                        <thead class="">
                            <tr>
                                <th>No</th>
                                <th>Condition</th>
                                <th>Airline</th>
                                <th>From</th>
                                <th>To</th>
                                <th>RMKS</th>
                                <th>Created at</th>
                                <th>Created by</th>


                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="8"> </td>
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>

    </div>

</x-default-layout>
