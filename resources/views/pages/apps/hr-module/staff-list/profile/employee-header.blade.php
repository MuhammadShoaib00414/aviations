@php
    $allAirports = \App\Models\HRM\Airport::where('handling_airport', 1)->get();
@endphp
@php
    // use Illuminate\Support\Facades\DB;
    // $report_user = \App\Models\Employee::where('id', $userDetail->report_id)->first();
    // $reported_to_airport = DB::table('airport_employee')
    //     ->where('employee_id', $report_user->id)
    //     ->get(); //\App\Models\Airport::where('id', $report_user->airport_id)->first();
    // $reported_airport = DB::table('airports')->wherein('id', $reported_to_airport->pluck('airport_id'))->get();
    $reported_airport  = [];
    if(!empty($userDetail->report_id))
    {
        $report_user = \App\Models\HRM\Employee::where('id', $userDetail->report_id)->first();
        if($report_user){
            $reported_to_airport = DB::table('airport_employee')
                ->where('employee_id', $report_user->id)
                ->get(); //\App\Models\Airport::where('id', $report_user->airport_id)->first();
            $reported_airport = \Illuminate\Support\Facades\DB::table('airports')->whereIn('id', $reported_to_airport->pluck('airport_id'))->get();

        }

    }
@endphp
<div class="card">
    <div class="card-header pb-2">
        {{ Form::model($userDetail, ['route' => ['hr.update.account'], 'method' => 'post', 'enctype' => 'multipart/form-data', 'id' => 'myForm']) }}
        @csrf
        {{-- <h5 class="mb-0">{{ __('General Information') }}</h5> --}}
        {{-- <small> {{ __('Details about your personal information') }}</small> --}}
        <div class="row">
            <div class="col-lg-3 col-sm-6">
                <div class="my-3 ">
                    <div class="symbol symbol-100px symbol-lg-130px d-flex justify-content-center align-items-center flex-column">
                        <img id="blah" width="100"
                            src="{{ isset($userDetail->user) && !empty($userDetail->user->avatar) ?  asset('uploads/avatar/'.$userDetail->user->avatar) : $profile . 'avatar.png' }}" />
                        <div class="form-group">
                            {{-- {{ Form::label('Profile', __('avatar'), ['class' => 'col-form-label']) }} --}}
                            <div class="choose-files p-0 pt-4 ">

                                <label for="profile pb-3">
                                    {{-- <div class="bg-primary profile text-xs " onclick="triggerFileInput(event)"> <i
                                            class="ti ti-upload px-1"></i>{{ __('Choose file here') }}
                                    </div> --}}

                                    <input type="file" class="form-control file p-0 h-25px w-200px" name="profile" id="profile"
                                        onchange="document.getElementById('blah').src = window.URL.createObjectURL(this.files[0])">

                                    {{-- <span class="text-xs text-muted">{{ __('Please upload a valid image file. Size of image should not be more than 2MB.') }}</span> --}}
                                    @error('profile')
                                        <span class="invalid-feedback text-danger text-xs"
                                            role="alert">{{ $message }}</span>
                                    @enderror

                                </label>
                                {{-- <div class="position-absolute translate-middle bottom-0 start-100 mb-6 bg-success rounded-circle border border-4 border-body h-20px w-20px">
                              </div> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 col-sm-6">
                <div class="d-flex justify-content-between align-items-start flex-wrap mb-2 ">

                    <div class="d-flex flex-column">
                        <h2 class="mb-0 p-2"> <strong>{{ $userDetail->name }}</strong></h2>
                        <h5 class="mb-0 text-muted p-1">
                            <i class="fa fa-user"></i>
                            @php
                                $positions = null;
                                if (!is_null($userDetail)) {
                                    $positions = DB::table('positions')->where('id', $userDetail->designation_id)->first();
                                }
                            @endphp
                            {{$positions->name ?? 'N/A'}}
                        </h5>
                        

                           
                        <h5 class="mb-0 text-muted p-1"> <i class="fa fa-envelope" aria-hidden="true"></i>
                            {{ $userDetail->email }}</h5>
                            <h5 class="mb-0 text-muted p-1">
                                <i class="fa fa-map-marker" aria-hidden="true"></i>
                                @php
                                    if (isset($userDetail) && $userDetail) {
                                        $airports = DB::table('users')->where('id', $userDetail->user_id)->first();
                            
                                        if ($airports) {
                                            $airport_name = DB::table('airports')->where('id', $airports->airport_id)->first();
                                            if ($airport_name) {
                                                echo '<span class="badge text-muted">'.$airport_name->iata_code.'</span>'; // Assuming 'iata_code' is the field you want to display
                                            } else {
                                                echo '<span class="badge text-muted">No Airports found</span>';
                                            }
                                        } else {
                                            echo '<span class="badge text-muted">No Airports found</span>';
                                        }
                                    } else {
                                        echo '<span class="badge text-muted">User details not available</span>';
                                    }
                                @endphp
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
            <div class="col-lg-4 col-sm-6 border-start" >
                <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">

                    <div class="d-flex flex-column">
                        <h4 class="mb-0 p-2">Reports To {{ $employeesReportingTo->name ?? '' }}</h4>
                       
                        <h5 class="mb-0 text-muted p-1"> 
                            <i class="fa fa-user"></i>
                            @php
                                $positions = null;
                                if($employeesReportingTo) {
                                    $positions = DB::table('positions')->where('id', $employeesReportingTo->designation_id)->first();
                                }
                            @endphp
                            {{$positions->name ?? 'N/A'}}
                        </h5>
                        
                        <h5 class="mb-0 text-muted p-1"> <i class="fa fa-envelope" aria-hidden="true"></i>
                            {{ $employeesReportingTo->email ?? '' }}</h5>

                            <h5 class="mb-0 text-muted p-1"> 
                                <i class="fa fa-map-marker" aria-hidden="true"></i>
                            
                                @php
                                    if ($employeesReportingTo) {
                                        $airports = DB::table('users')->where('id', $employeesReportingTo->user_id)->first();
                            
                                        if ($airports) {
                                            $airport_name = DB::table('airports')->where('id', $airports->airport_id)->first();
                                            if ($airport_name) {
                                                echo '<span class="badge text-muted">' . $airport_name->iata_code . '</span>'; // Assuming 'iata_code' is the field you want to display
                                            } else {
                                                echo '<span class="badge text-muted">No Airports found</span>';
                                            }
                                        } else {
                                            echo '<span class="badge text-muted">No Airports found</span>';
                                        }
                                    } else {
                                        echo '<span class="badge text-muted">No Employees Reporting To found</span>';
                                    }
                                @endphp
                            </h5>
                            
                    </div>

                </div>
            </div>
            <ul class="nav nav-tabs nav-line-tabs" role="tablist">
                <li class="nav-item-inner" role="presentation">
                    <a href="/hr/staff/{{ \Illuminate\Support\Facades\Crypt::encrypt($employee->id) }}/edit#useradd-Readnsign"
                       class="{{ request()->is('hr/staff/*/edit*') ? 'active' : '' }} nav-link top-button py-0 px-2 fs-6 mt-2 border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0">
                        {{ __('General Info') }}
                    </a>
                </li>

                <li class="nav-item-inner ms-2" role="presentation">
                    <a href="/hr/read-sign/{{ \Illuminate\Support\Facades\Crypt::encrypt($employee->id) }}"
                       class="{{ request()->is('hr/read-sign/*') ? 'active' : '' }} nav-link top-button py-0 px-2 fs-6 mt-2 border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0">
                        {{ __('Read & Sign') }}
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a href="/staff-service/{{ \Illuminate\Support\Facades\Crypt::encrypt($employee->id) }}"
                       class="{{ request()->is('staff-service/*') ? 'active' : '' }} nav-link top-button py-0 px-2 fs-6 mt-2 border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0">
                        {{ __('Services') }}
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a href="#licenseapprovals"
                       class="{{ request()->is('#licenseapprovals') ? 'active' : '' }} nav-link top-button py-0 px-2 fs-6 mt-2 border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0">
                        {{ __('License Approvals') }}
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a href="#useradd-1"
                       class="{{ request()->is('#useradd-1') ? 'active' : '' }} nav-link top-button py-0 px-2 fs-6 mt-2 border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0">
                        {{ __('Modules Permissions') }}
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a href="#useradd-1"
                       class="{{ request()->is('#useradd-1') ? 'active' : '' }} nav-link top-button py-0 px-2 fs-6 mt-2 border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0">
                        {{ __('Rosters / Hours') }}
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a href="#useradd-1"
                       class="{{ request()->is('#useradd-1') ? 'active' : '' }} nav-link top-button py-0 px-2 fs-6 mt-2 border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0">
                        Office Duties / Training
                    </a>
                </li>
            </ul>


        </div>
    </div>

</div>
