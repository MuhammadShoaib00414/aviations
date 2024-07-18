<style>
    .bg-primary.profile.text-xs {
        cursor: pointer;
    }

    .hidden {
        display: none;
    }

    .invalid {
        border-color: #bf0707;
    }

    .choices[data-type*="select-one"] .choices__inner {
        padding-bottom: 0px !important;
    }

    .choices__inner {
        padding: 0px 3px !important;
        min-height: 28px !important;
    }

    .choices__list--multiple .choices__item {
        padding: 1px 3px !important;
    }

    .choices[data-type*="select-multiple"] .choices__button,
    .choices[data-type*="text"] .choices__button {
        margin: 0px !important;
    }

    .choices__input {
        border: 0px !important
    }

    .choices__input:focus {
        border: 0px !important
    }
</style>
@php
    // use Illuminate\Support\Facades\DB;
    // $report_user = \App\Models\Employee::where('id', $userDetail->report_id)->first();
    // $reported_to_airport = DB::table('airport_employee')
    //     ->where('employee_id', $report_user->id)
    //     ->get(); //\App\Models\Airport::where('id', $report_user->airport_id)->first();
    // $reported_airport = DB::table('airports')->wherein('id', $reported_to_airport->pluck('airport_id'))->get();
@endphp
<!-- Bootstrap CSS -->
{{-- <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet"> --}}

<!-- intl-tel-input CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css">

<!-- Include intl-tel-input JS and utils.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js"></script>

<!-- Include flags sprites CSS -->
{{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/img/flags.png"> --}}


<div class="card-body">
    <div class="d-flex flex-wrap flex-sm-nowrap">
        {{ Form::model($userDetail, ['route' => ['hr.update.account'], 'method' => 'post', 'enctype' => 'multipart/form-data', 'id' => 'myForm']) }}
        @csrf
        <div class="row">


            <div class="row">
                <div class=" col-lg-6 col-sm-6">
                    <div class="row w-100">
                        <div class="col-5 pe-0">
                            <label class="text-nowrap text-dark">{{ __('First Name') }}</label><span
                                class="text-danger pl-1"> *</span>
                        </div>
                        <div class="col-6 px-0">
                            <div class="input-group">
                                <input class="input rounded h-25px  @error('name') is-invalid @enderror"
                                    name="first_name" type="text" id="name"
                                    placeholder="{{ __('Enter Your First Name') }}"
                                    value="{{ $userDetail->first_name }}" autocomplete="name">
                                @error('name')
                                    <span class="invalid-feedback text-danger text-xs"
                                        role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class=" col-lg-6 col-sm-6">
                    <div class="row w-100">
                        <div class="col-5 pe-0">
                            <label class="text-nowrap text-dark">{{ __('Last Name') }}</label><span
                                class="text-danger pl-1"> *</span>
                        </div>
                        <div class="col-6 px-0">
                            <div class="input-group">
                                <input class="input rounded h-25px @error('name') is-invalid @enderror" name="last_name"
                                    type="text" id="name" placeholder="{{ __('Enter Your Last Name') }}"
                                    value="{{ $userDetail->last_name }}" autocomplete="name">
                                @error('name')
                                    <span class="invalid-feedback text-danger text-xs"
                                        role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-4 col-lg-6 col-sm-12">
                    <div class="row w-100">
                        <div class="col-5 pe-0">
                            <label class="text-nowrap text-dark">{{ __('Full Name') }}</label><span
                                class="text-danger pl-1"> *</span>
                        </div>
                        <div class="col-6 px-0">
                            <div class="input-group">
                                <input class="input rounded h-25px @error('name') is-invalid @enderror" name="name"
                                    type="text" id="name" value="{{ $userDetail->name }}" autocomplete="off">
                                @error('name')
                                    <span class="invalid-feedback text-danger text-xs"
                                        role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-4 col-lg-6 col-sm-6">
                    <div class="row w-100">
                        <div class="col-5 pe-0">
                            <label class="text-nowrap text-dark" for="work_type">{{ __('Work Type') }}</label>
                        </div>
                        <div class="col-6 px-0">
                            <input class="input rounded h-25px" name="work_type" type="text" id="work_type"
                                placeholder="{{ __('Enter Work Type') }}" value="{{ $userDetail->work_type }}"
                                autocomplete="off">
                        </div>
                    </div>
                </div>
                <div class="mt-4 col-lg-6 col-sm-6">
                    <div class="row w-100">
                        <div class="col-5 pe-0">
                            {{ Form::label('dob', __('Date Of Birth'), ['class' => 'text-nowrap text-dark']) }}
                            {{-- <span class="text-danger pl-1"> *</span> --}}
                        </div>
                        <div class="col-6 px-0">
                            <div class="form-icon-user">
                                {{ Form::text('dob', null, ['class' => 'input rounded h-25px d_week current_date datepicker', 'autocomplete' => 'off']) }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-4 col-lg-6 col-sm-6">
                    <div class="row w-100">
                        <div class="col-5 pe-0">
                            {{ Form::label('company_doj', __('Date of Joining'), ['class' => 'text-nowrap text-dark']) }}
                            {{-- <span class="text-danger pl-1"> *</span> --}}
                        </div>
                        <div class="col-6 px-0">
                            <div class="form-icon-user">
                                {{ Form::text('company_doj', null, ['class' => 'input rounded h-25px d_week current_date datepicker', 'autocomplete' => 'off']) }}
                            </div>
                        </div>
                    </div>
                </div>
             
                <div class="mt-4 col-lg-6 col-sm-6">
                    <div class="row w-100">
                        <div class="col-5 pe-0">
                            <label class="text-nowrap text-dark" for="personal_mobile">{{ __('Phone') }}</label>
                        </div>
                        <div class="col-6 px-0">
                            <input type="tel" id="phone" class="input rounded h-25px" maxlength="15"
                                value="{{ $userDetail->phone }}"
                                title="Please enter a valid phone number with country code"
                                oninput="this.value = this.value.replace(/[^0-9+]/g, '')" onkeypress="">
                            <input type="hidden" id="phoneHidden" name="phone" value="{{ $userDetail->phone }}">
                        </div>
                    </div>
                </div>
                <div class="mt-4 col-lg-6 col-sm-6">
                    <div class="row w-100">
                        <div class="col-5 pe-0">
                            <label class="text-nowrap text-dark"
                                for="personal_mobile">{{ __('Mobile (Personal)') }}</label>
                        </div>
                        <div class="col-6 px-0">
                            <input type="tel" class="input rounded h-25px" name="personal_mobile"
                                id="personal_mobile" value="{{ $userDetail->personal_mobile }}" autocomplete="off"
                                maxlength="15" title="Please enter a valid phone number with country code"
                                oninput="this.value = this.value.replace(/[^0-9+]/g, '')" onkeypress="">
                            <input type="hidden" id="personalMobileHidden" name="personal_mobile"
                                value="{{ $userDetail->personal_mobile }}">
                        </div>
                    </div>
                </div>
                <div class="mt-4 col-lg-6 col-sm-6">
                    <div class="row w-100">
                        <div class="col-5 pe-0">
                            <label class="text-nowrap text-dark"
                                for="mobile_company">{{ __('Mobile (Company)') }}</label>
                        </div>
                        <div class="col-6 px-0">
                            <input class="input rounded h-25px" type="text" id="mobile_company"
                                value="{{ $userDetail->mobile_company }}" autocomplete="off" maxlength="15"
                                inputmode="numeric" title="Please enter a valid phone number"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')" onkeypress="">
                            <input type="hidden" id="mobileCompanyHidden" name="mobile_company"
                                value="{{ $userDetail->mobile_company }}">
                        </div>
                    </div>
                </div>
                <div class="mt-4 col-lg-6 col-sm-6">
                    <div class="row w-100">
                        <div class="col-5 pe-0">
                            <label class=" text-dark"
                                for="emergency_contact_name">{{ __('Emergency Contact Name') }}</label>
                        </div>
                        <div class="col-6 px-0">
                            <input class="input rounded h-25px" name="emergency_contact_name" type="text"
                                id="emergency_contact_name" value="{{ $userDetail->emergency_contact_name }}"
                                autocomplete="off">
                        </div>
                    </div>
                </div>
                <div class="mt-4 col-lg-6 col-sm-6">
                    <div class="row w-100">
                        <div class="col-5 pe-0">
                            <label class=" text-dark"
                                for="emergency_contact_number">{{ __('Emergency Contact Num') }}</label>
                        </div>
                        <div class="col-6 px-0">
                            <input class="input rounded h-25px" type="text" id="emergency_contact_number"
                                value="{{ $userDetail->emergency_contact_number }}" autocomplete="off"
                                maxlength="15" inputmode="numeric" title="Please enter a valid phone number"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')" onkeypress="">
                            <input type="hidden" id="emergencyContactNumberHidden" name="emergency_contact_number"
                                value="{{ $userDetail->emergency_contact_number }}">
                        </div>
                    </div>
                </div>


                {{-- <div class="mt-4 col-lg-6 col-sm-6">
                    <div class="row w-100">
                        <div class="col-5 pe-0">

                        </div>
                        <label class="text-nowrap text-dark" for="phone">{{ __('Phone') }}</label>
                        <input class="input rounded h-25px" name="phone" type="text" id="phone"
                            placeholder="{{ __('Enter Phone') }}" value="{{ $userDetail->phone }}"
                            autocomplete="off">
                    </div>
                </div>

                <div class="mt-4 col-lg-6 col-sm-6">
                    <div class="row w-100">
                        <div class="col-5 pe-0">

                        </div>
                        <label class="text-nowrap text-dark"
                            for="personal_mobile">{{ __('Mobile (Personal)') }}</label>
                        <input class="input rounded h-25px" name="personal_mobile" type="text" id="personal_mobile"
                            placeholder="{{ __('Enter Personal Mobile') }}"
                            value="{{ $userDetail->personal_mobile }}" autocomplete="off">
                    </div>
                </div>
                <div class="mt-4 col-lg-6 col-sm-6">
                    <div class="row w-100">
                        <div class="col-5 pe-0">

                        </div>
                        <label class="text-nowrap text-dark"
                            for="mobile_company">{{ __('Mobile (Company)') }}</label>
                        <input class="input rounded h-25px" name="mobile_company" type="text" id="mobile_company"
                            placeholder="{{ __('Enter Personal Mobile') }}"
                            value="{{ $userDetail->mobile_company }}" autocomplete="off">
                    </div>
                </div> --}}
                {{-- <div class="mt-4 col-lg-6 col-sm-6">
                    <div class="row w-100">
                        <div class="col-5 pe-0">
                            {{ Form::label('airports_id', __('Select Station/Airport'), ['class' => 'text-dark']) }}<span
                                class="text-danger pl-1"> *</span>
                        </div>
                        <div class="col-6 px-0">
                            <div class="form-icon-user ">
                                <select name="airports_id[]" id="airports_id" class="input rounded h-60px select2"
                                    multiple="multiple">
                                    @forelse ($allAirports as $row)
                                        <option value="{{ $row->id }}"
                                            {{ in_array($row->id, old('airports_id', $userDetail->airports->pluck('id')->toArray())) ? 'selected' : '' }}>
                                            {{ $row->iata_code }}</option>
                                    @empty
                                        <option value="">No Airports found</option>
                                    @endforelse
                                </select>


                            </div>
                        </div>
                    </div>
                </div> --}}
                <div class="mt-4 col-lg-6 col-sm-6">
                    <div class="row w-100">
                        <div class="col-5 pe-0">
                            {{ Form::label('airports_id', __('Select Station/Airport'), ['class' => 'text-dark']) }}<span
                                class="text-danger pl-1"> *</span>
                        </div>
                        <div class="col-6 px-0">
                            <div class="form-icon-user">
                                <select name="airports_id" id="airports_id"
                                    class="input h-25px rounded">
                                    @foreach ($airports as $airport)
                                        <option value="{{ $airport->id }}">
                                            {{ $airport->iata_code }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 col-lg-6 col-sm-6">
                    <div class="row w-100">
                        <div class="col-5 pe-0">
                            {{ Form::label('branch_id', __('Select Location'), ['class' => 'text-dark']) }}<span
                                class="text-danger pl-1"> *</span>
                        </div>
                        <div class="col-6 px-0">
                            <div class="form-icon-user">
                                {{ Form::select('branch_id', $branches, null, ['class' => 'input rounded h-25px branch_id', 'placeholder' => 'Select Location', 'id' => 'branch_id']) }}

                                {{-- <select name="branch_id" id="branch_id" class="input rounded h-25px">
                                    @foreach ($branches as $branche)
                                        <option value="{{ $branche->id }}"
                                            {{ $userDetail->branche_id === $branche->id ? 'selected' : '' }}>
                                            {{ $branche->name }}</option>
                                    @endforeach

                                </select> --}}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-4 col-lg-6 col-sm-6">
                    <div class="row w-100">
                        <div class="col-5 pe-0">
                            {{ Form::label('department_id', __('Select Department'), ['class' => 'text-dark']) }}
                            <span class="text-danger pl-1"> *</span>
                        </div>
                        <div class="col-6 px-0">
                            <div class="form-icon-user">
                                {{ Form::select('department_id', $departments, null, ['class' => 'input rounded h-25px department_id', 'placeholder' => 'Select Department', 'id' => 'department_id']) }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-4 col-lg-6 col-sm-6">
                    <div class="row w-100">
                        <div class="col-5 pe-0">
                            {{ Form::label('designation_id', __('Select Position'), ['class' => 'text-dark']) }}
                            <span class="text-danger pl-1"> *</span>
                        </div>
                        <div class="col-6 px-0">
                            <div class="form-icon-user">
                                {{ Form::select('designation_id', $designations, null, ['class' => 'input rounded h-25px designation_id', 'placeholder' => 'Select Department', 'id' => 'designation_id']) }}
                            </div>
                        </div>
                    </div>
                </div>


                <div class="mt-4 col-lg-6 col-sm-6">
                    <div class="row w-100">
                        <div class="col-5  pe-0">
                            {{ Form::label('report_id', __('Reports To'), ['class' => 'text-dark']) }}
                        </div>
                        <div class="col-6 px-0">
                            <div class="form-icon-user">
                                <select name="report_id" id="report_id"
                                    class=" input h-25px rounded">
                                    <option value=""> {{ __('Select Report To') }} </option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 col-lg-6 col-sm-6">
                    <div class="row w-100">
                        <div class="col-5  pe-0">
                            {{ Form::label('alternate_report_to', __('Alternate Report To'), ['class' => 'text-dark']) }}
                        </div>
                        <div class="col-6 px-0">
                            <div class="form-icon-user">
                                <select name="alternate_report_to" id="alternate_report_to"
                                    class=" input h-25px rounded">
                                    <option value="">
                                        {{ __('Select Alternate Reports To') }} </option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="mt-4 col-lg-6 col-sm-6">
                    <div class="row w-100">
                        <div class="col-5 pe-0">
                            {{ Form::label('airports_id', __('Reports To'), ['class' => 'text-dark']) }}<span
                                class="text-danger pl-1"> *</span>
                        </div>
                        <div class="col-6 px-0">
                            <div class="form-icon-user">
                                <select name="report_id" id="report_id" class="input rounded h-25px">
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">
                                            {{ $user->name }} - {{ $user->designation->name ?? ' ' }} -
                                            {{ $user->branch->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div> --}}
                {{-- <div class="mt-4 col-lg-6 col-sm-6">
                    <div class="row w-100">
                        <div class="col-5 pe-0">
                            {{ Form::label('designation_id', __('Select Position'), ['class' => 'text-dark']) }}
                        </div>
                        <div class="col-6 px-0">
                            <div class="form-icon-user designation_div h-25px ">
                                {{ Form::select('designation_id', $designations, null, ['class' => 'input rounded h-25px ', 'id' => 'designation_id', 'placeholder' => 'Select Designation']) }}
                            </div>
                        </div>
                    </div>
                </div> --}}
                {{-- <div class="form-group col-md-6">
                    {{ Form::label('unpaid_leave', __('Unpaid Leave'), ['class' => 'text-dark']) }}
                    <div class="form-icon-user">

                        {{ Form::number('unpaid_leave', $userDetail->unpaid_leave, ['class' => 'input rounded h-25px', 'placeholder' => __('Enter Unpaid Leave'), 'step' => '0.01']) }}

                    </div>
                </div> --}}

                <div class="mt-4 col-lg-6 col-sm-6">
                    <div class="row w-100">
                        <div class="col-5 pe-0">
                            {{ Form::label('annual_leave', __('Annual Leave'), ['class' => 'text-dark']) }}
                        </div>
                        <div class="col-6 px-0">
                            <div class="form-icon-user">
                                {{ Form::number('annual_leave', $userDetail->annual_leave, ['class' => 'input rounded h-25px', 'placeholder' => __('Enter Annual Leave'), 'step' => '0.01']) }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- <div class="form-group col-md-6">
                    {{ Form::label('max_hours', __('Max Hours'), ['class' => 'text-dark']) }}
                    <div class="form-icon-user">

                        {{ Form::number('max_hours', $userDetail->max_hours, ['class' => 'input rounded h-25px', 'placeholder' => __('Enter Min Hours'), 'step' => '0.01']) }}
                    </div>
                </div>

                <div class="form-group col-md-6">
                    {{ Form::label('min_hours', __('Min Hours'), ['class' => 'text-dark']) }}
                    <div class="form-icon-user">

                        {{ Form::number('min_hours', $userDetail->min_hours, ['class' => 'input rounded h-25px', 'placeholder' => __('Enter Min Hours'), 'step' => '0.01']) }}

                    </div>
                </div> --}}


                <div class="mt-4 col-lg-6 col-sm-6 {{ $userDetail->contractor == 1 ? 'hidden' : '' }}"
                    id="companyInput">
                    <div class="row w-100">
                        <div class="col-5 pe-0">
                            <label class="text-nowrap text-dark" for="company">{{ __('Company') }}</label>
                        </div>
                        <div class="col-6 px-0">
                            <input class="input rounded h-25px" name="company" type="text" id="company"
                                placeholder="{{ __('Enter Company') }}" value="{{ $userDetail->company }}"
                                autocomplete="off">
                        </div>
                    </div>
                </div>

                <div class="mt-4 col-lg-6 col-sm-6 {{ $userDetail->contractor == 0 ? 'hidden' : '' }}"
                    id="companySelect">
                    <div class="row w-100">
                        <div class="col-5 pe-0">
                            {{ Form::label('company_id', __('Select Company'), ['class' => 'text-nowrap text-dark']) }}
                        </div>
                        <div class="col-6 px-0">
                            <div class="form-icon-user">
                                <select name="company_id" id="company_id" class="input rounded h-25px select2"
                                    required>
                                    @foreach ($companies as $company)
                                        <option value="{{ $company->id }}"
                                            {{ $userDetail->company_id == $company->id ? 'selected' : '' }}>
                                            {{ $company->name }}</option>
                                    @endforeach

                                </select>
                                {{-- {{ Form::select('company_id', $airports, null, ['class' => 'input rounded h-25px airports_id',  'placeholder' => 'Select Station/Airport', 'id' => 'airports_id']) }} --}}
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-md-6 mt-2">
                    <div class="row w-100">
                        <div class="col-5">
                            {!! Form::label('contractor', __('Contractor'), ['class' => 'text-dark mt-3']) !!}
                        </div>
                        <div class="d-flex col-6 px-0" style="gap:15px;">
                            <div class="d-flex">
                                {!! Form::radio('contractor', '1', $userDetail->contractor == 1, [
                                    'class' => ' ',
                                    'id' => 'contractor_yes',
                                ]) !!}
                                {!! Form::label('contractor_yes', 'Yes', ['class' => 'form-check-label bg-transparent mt-6 fs-5']) !!}
                            </div>
                            <div class="d-flex">
                                {!! Form::radio('contractor', '0', $userDetail->contractor == 0, [
                                    'class' => ' ',
                                    'id' => 'contractor_no',
                                ]) !!}
                                {!! Form::label('contractor_no', 'No', ['class' => 'form-check-label bg-transparent mt-6 fs-5']) !!}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mt-2">
                    <div class="row w-100">
                        <div class="col-5 ">
                            {!! Form::label('Designated Approver', __('Designated Approver'), ['class' => 'text-dark mt-3']) !!}
                        </div>
                        <div class="d-flex col-6 px-0" style="gap:15px;">
                            <div class="d-flex">
                                {!! Form::radio('designated_approver', '1', $userDetail->designated_approver == 1, [
                                    'class' => '',
                                    'id' => 'designated_approver_yes',
                                ]) !!}
                                {!! Form::label('designated_approver_yes', 'Yes', ['class' => 'form-check-label bg-transparent mt-6 fs-5']) !!}
                            </div>
                            <div class="d-flex">
                                {!! Form::radio('designated_approver', '0', $userDetail->designated_approver == 0, [
                                    'class' => '',
                                    'id' => 'designated_approver_no',
                                ]) !!}
                                {!! Form::label('designated_approver_no', 'No', ['class' => 'form-check-label bg-transparent mt-6 fs-5']) !!}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mt-2">
                    <div class="row w-100">
                        <div class="col-5">
                            {!! Form::label('gender', __('Gender'), ['class' => 'text-dark mt-3']) !!}<span class="text-danger pl-1 "> *</span>
                        </div>
                        <div class="d-flex col-6 px-0" style="gap:15px;">
                            <div class="d-flex">
                                <input type="radio" id="g_male" value="Male" name="gender" class=""
                                    {{ $userDetail->gender == 'Male' ? 'checked' : '' }}>
                                <label class="form-check-label bg-transparent mt-6 fs-5"
                                    for="g_male">{{ __('Male') }}</label>
                            </div>
                            <div class="d-flex">
                                <input type="radio" id="g_female" value="Female" name="gender" class=""
                                    {{ $userDetail->gender == 'Female' ? 'checked' : '' }}>
                                <label class="form-check-label bg-transparent mt-6 fs-5"
                                    for="g_female">{{ __('Female') }}</label>
                            </div>
                            <div class="d-flex">
                                <input type="radio" id="g_diver" value="Diver" name="gender" class=""
                                    {{ $userDetail->gender == 'Diver' ? 'checked' : '' }}>
                                <label class="form-check-label bg-transparent mt-6 fs-5"
                                    for="g_diver">{{ __('Diver') }}</label>
                            </div>

                        </div>
                    </div>
                </div>

            </div>


            <input type="hidden" name="user_profile" value="profile_info">

            <input type="hidden" name="email" id="email" value="{{ $userDetail->email }}">
            <div class="col-lg-12 text-end">
                <input type="button" id="validateAndSubmitBtn" value="{{ __('Save Changes') }}"
                    class="submitButton" style="width: 7rem !important">
            </div>
        </div>
        </form>

    </div>

</div>
<!-- jQuery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<script>
    $(document).on('change', 'select[name=branch_id]', function() {
        // var branch_id = $(this).val();
    });
    $(document).ready(function() {
        var d_id = $('.designation_id').val();
        getReportsto(d_id);
    });
    $(document).on('change', 'select[name=designation_id]', function() {
        var designation_id = $(this).val();
        getReportsto(designation_id);
    });

    function getReportsto(did) {
        $.ajax({
            url: '{{ route('hr.getreportouser') }}',
            type: 'GET',
            data: {
                "designation_id": did,
                "_token": "{{ csrf_token() }}",
            },
            success: function(data) {
                $('#report_id').empty();
                // $('#report_id').append(
                //     '<option value="" disabled selected>{{ __('Select Report To') }}</option>'
                // );
                $('#alternate_report_to').empty();
                // $('#alternate_report_to').append(
                //     '<option value="" disabled selected>{{ __('Select Alternate Report To') }}</option>'
                // );



                if (data.name_position) {
                    $('#report_id').append('<option value="' + data.id + '" selected>' + data
                        .name_position + '</option>');
                } else {
                    $('#report_id').append('<option  value=""  selected>' + 'N/A' + '</option>');
                }
                if (data.alternate_name_position) {
                    $('#alternate_report_to').append('<option value="' + data.id + '" selected>' + data
                        .alternate_name_position + '</option>');
                } else {
                    $('#alternate_report_to').append('<option  value="" selected>' + 'N/A' + '</option>');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching report to users:', error);
            }
        });
    }
    $(document).ready(function() {
        // Function to initialize intlTelInput for a given input element and hidden input
        function initializeIntlTelInput(inputElement, hiddenInputElement) {
            let itiInstance = window.intlTelInput(inputElement, {
                initialCountry: "auto",
                separateDialCode: true,
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js",
            });

            inputElement.addEventListener("input", function() {
                let hiddenInput = document.querySelector(hiddenInputElement);
                hiddenInput.value = itiInstance.getNumber(intlTelInputUtils.numberFormat.E164);

                // Check validity
                checkPhoneNumberValidity(inputElement, itiInstance);
            });

            return itiInstance;
        }

        // Function to check if the phone number is valid and format it
        function checkPhoneNumberValidity(inputElement, itiInstance) {
            if (inputElement.value.trim() === "") {
                inputElement.classList.remove('invalid');
                return true;
            }

            let isValid = itiInstance.isValidNumber();

            if (isValid) {
                let formattedNumber = itiInstance.getNumber(intlTelInputUtils.numberFormat.INTERNATIONAL)
                    .replace(/^\+?[0-9]{1,3}/, '');
                inputElement.value = formattedNumber;
                inputElement.classList.remove('invalid');
            } else {
                inputElement.classList.add('invalid');
            }

            return isValid;
        }

        // Initialize intlTelInput for all phone number inputs
        let phoneiti = initializeIntlTelInput(document.querySelector("#phone"), "#phoneHidden");
        let mobileCompanyiti = initializeIntlTelInput(document.querySelector("#mobile_company"),
            "#mobileCompanyHidden");
        let personalMobileiti = initializeIntlTelInput(document.querySelector("#personal_mobile"),
            "#personalMobileHidden");
        let emergencyContactNumberiti = initializeIntlTelInput(document.querySelector(
            "#emergency_contact_number"), "#emergencyContactNumberHidden");

        // Function to validate phone numbers and submit the form if valid
        function validateAndSubmitForm() {
            let phoneInput = document.querySelector("#phone");
            let mobileCompanyInput = document.querySelector("#mobile_company");
            let personalMobileInput = document.querySelector("#personal_mobile");
            let emergencyContactNumberInput = document.querySelector("#emergency_contact_number");

            let phoneIsValid = checkPhoneNumberValidity(phoneInput, phoneiti);
            let mobileCompanyIsValid = checkPhoneNumberValidity(mobileCompanyInput, mobileCompanyiti);
            let personalMobileIsValid = checkPhoneNumberValidity(personalMobileInput, personalMobileiti);
            let emergencyContactNumberIsValid = checkPhoneNumberValidity(emergencyContactNumberInput,
                emergencyContactNumberiti);

            // If any phone number is invalid, scroll to the first invalid input
            if (!phoneIsValid || !mobileCompanyIsValid || !personalMobileIsValid || !
                emergencyContactNumberIsValid) {

                if (!phoneIsValid) {
                    focusAndScrollTo(phoneInput);
                } else if (!mobileCompanyIsValid) {
                    focusAndScrollTo(mobileCompanyInput);
                } else if (!personalMobileIsValid) {
                    focusAndScrollTo(personalMobileInput);
                } else if (!emergencyContactNumberIsValid) {
                    focusAndScrollTo(emergencyContactNumberInput);
                }
            } else {
                document.querySelector("#myForm").submit();
            }
        }

        // Function to focus and scroll to an element
        function focusAndScrollTo(element) {
            // element.focus();
            setTimeout(() => {
                let elementPosition = element.getBoundingClientRect().top + window.scrollY;
                let offsetPosition = elementPosition - (window.innerHeight / 2) + (element
                    .offsetHeight / 2);
                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }, 100);
        }

        // Attach the validateAndSubmitForm function to the button click event
        document.querySelector("#validateAndSubmitBtn").addEventListener("click", validateAndSubmitForm);

    });
    $(document).ready(function() {
        var now = new Date();
        var month = (now.getMonth() + 1).toString().padStart(2, '0');
        var day = now.getDate().toString().padStart(2, '0');
        var today = now.getFullYear() + '-' + month + '-' + day;
        $('.current_dates').val(today);
    });

    function triggerFileInput(event) {
        const nearestInput = event.target.nextElementSibling;
        nearestInput.click();
    }

    $(document).ready(function() {
        function toggleFields() {
            if ($('#contractor_yes').prop('checked')) {
                $('#companyInput').hide();
                $('#companySelect').show();
            } else {
                $('#companyInput').show();
                $('#companySelect').hide();
            }
        }

        toggleFields();

        $('input[type="radio"][name="contractor"]').change(function() {
            toggleFields();
        });
    });

    // $(document).ready(function() {
    //     var b_id = $('#branch_id').val();
    //     // getDepartment(b_id);
    // });
    // $(document).on('change', 'select[name=branch_id]', function() {
    //     var branch_id = $(this).val();

    //     // getDepartment(branch_id);
    // });

    // $(document).ready(function() {
    //     var b_id = $('#branch_id').val();
    //     // getDepartment(b_id);
    // });
</script>
<style scoped>
    .flatpickr-calendar.hasTime.noCalendar.animate.open.arrowTop.arrowLeft {
        width: 13% !important;
    }

    .iti.iti--allow-dropdown.iti--separate-dial-code {
        width: 100% !important;
    }
</style>
