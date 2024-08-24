@extends('layouts.admin')

@section('page-title')
    {{ __('Create Staff') }}
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Home') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ url('employee') }}">{{ __('Staff') }}</a></li>
    <li class="breadcrumb-item">{{ __('Create Staff') }}</li>
@endsection
<!-- Bootstrap CSS -->
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<!-- intl-tel-input CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css">

<!-- Include intl-tel-input JS and utils.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js"></script>

<!-- Include flags sprites CSS -->
{{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/img/flags.png"> --}}


@section('content')
    <style>
        .cursor-pointer {
            cursor: pointer;
        }
        .invalid {
            border-color: #bf0707;
        }
    </style>


    <div class="row">
        <div class="">
            <div class="">
                <div class="row">

                </div>
                {{ Form::open(['route' => ['employee.store'], 'method' => 'post', 'enctype' => 'multipart/form-data', 'id' => 'myForm']) }}
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="card em-card">
                            <div class="card-header">
                                <h5>{{ __('Personal Detail') }}</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        {!! Form::label('name', __('First Name'), ['class' => 'form-label']) !!}<span class="text-danger pl-1"> *</span>
                                       <div class="new_dev">
                                        {!! Form::text('first_name', old('first_name'), [
                                            'class' => 'form-control new_class',
                                            'placeholder' => 'Enter employee first name',
                                        ]) !!}
                                       </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        {!! Form::label('name', __('Last Name'), ['class' => 'form-label']) !!}<span class="text-danger pl-1"> *</span>
                                        {!! Form::text('last_name', old('last_name'), [
                                            'class' => 'form-control',

                                            'placeholder' => 'Enter employee last name',
                                        ]) !!}
                                    </div>
                                    <div class="form-group col-md-12">
                                        {!! Form::label('name', __('Full Name'), ['class' => 'form-label']) !!}<span class="text-danger pl-1"> *</span>
                                        {!! Form::text('name', old('name'), [
                                            'class' => 'form-control',

                                            'placeholder' => 'Enter employee name',
                                        ]) !!}
                                    </div>

                                    {{-- <div class="col-md-6">
                                        <div class="form-group">
                                            {!! Form::label('dob', __('Date of Birth'), ['class' => 'form-label']) !!}<span class="text-danger pl-1"> *</span>
                                            {{ Form::date('dob', null, ['class' => 'form-control current_date', 'autocomplete' => 'off', 'placeholder' => 'Select Date of Birth']) }}
                                        </div>
                                    </div> --}}

                                    <div class="col-lg-6 col-sm-6">

                                        <div class="form-group">
                                            {{ Form::label('dob', __('Date of Birth'), ['class' => 'col-form-label']) }}<span
                                                class="text-danger pl-1"> *</span>
                                            <div class="form-icon-user">
                                                {{ Form::text('dob', null, ['class' => 'form-control d_week current_date', 'autocomplete' => 'off']) }}
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-6">

                                        <div class="form-group">
                                            {{ Form::label('company_doj', __('Date of Joining'), ['class' => 'col-form-label']) }}<span
                                                class="text-danger pl-1"> *</span>
                                            <div class="form-icon-user">
                                                {{ Form::text('company_doj', null, ['class' => 'form-control d_week current_date', 'autocomplete' => 'off']) }}
                                            </div>

                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        {!! Form::label('email', __('Email'), ['class' => 'form-label']) !!}<span class="text-danger pl-1"> *</span>
                                        {!! Form::email('email', old('email'), [
                                            'class' => 'form-control',

                                            'placeholder' => 'Enter employee email',
                                        ]) !!}
                                    </div>
                                    <div class="form-group col-md-6">
                                        {!! Form::label('password', __('Password'), ['class' => 'form-label']) !!}<span class="text-danger pl-1"> *</span>
                                        {!! Form::password('password', [
                                            'class' => 'form-control',

                                            'placeholder' => 'Enter employee password',
                                        ]) !!}
                                    </div>

                                    {{-- <div class="form-group col-md-6">
                                        {{ Form::label('unpaid_leave', __('Unpaid Leave'), ['class' => 'form-label']) }}
                                        <div class="form-icon-user">

                                            {{ Form::number('unpaid_leave', $leaveType[0]['days'], ['class' => 'form-control', 'placeholder' => __('Enter Unpaid Leave'), 'step' => '0.01']) }}

                                        </div>
                                    </div> --}}

                                    <div class="form-group col-md-12">
                                        {{ Form::label('annual_leave', __('Annual Leave'), ['class' => 'form-label']) }}
                                        <div class="form-icon-user">


                                            {{ Form::number('annual_leave', $leaveType[0]['days'], ['class' => 'form-control', 'placeholder' => __('Enter Annual Leave'), 'step' => '0.01']) }}

                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        {{ Form::label('max_hours', __('Max Hours'), ['class' => 'form-label']) }}
                                        <div class="form-icon-user">

                                            {{ Form::number('max_hours', $maxHour, ['class' => 'form-control', 'placeholder' => __('Enter Min Hours'), 'step' => '0.01']) }}
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        {{ Form::label('min_hours', __('Min Hours'), ['class' => 'form-label']) }}
                                        <div class="form-icon-user">

                                            {{ Form::number('min_hours', $minHours, ['class' => 'form-control', 'placeholder' => __('Enter Min Hours'), 'step' => '0.01']) }}

                                        </div>
                                    </div>



                                    <div class="col-md-6">
                                        <div class="form-group">
                                            {!! Form::label('gender', __('Gender'), ['class' => 'form-label']) !!}
                                            <div class="d-flex radio-check">
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" id="g_male" value="Male" name="gender"
                                                        class="form-check-input">
                                                    <label class="form-check-label "
                                                        for="g_male">{{ __('Male') }}</label>
                                                </div>
                                                <div class="custom-control custom-radio ms-1 custom-control-inline">
                                                    <input type="radio" id="g_female" value="Female" name="gender"
                                                        class="form-check-input">
                                                    <label class="form-check-label "
                                                        for="g_female">{{ __('Female') }}</label>
                                                </div>

                                                <div class="custom-control custom-radio ms-1 custom-control-inline">
                                                    <input type="radio" id="g_diver" value="Diver" name="gender"
                                                        class="form-check-input">
                                                    <label class="form-check-label "
                                                        for="g_diver">{{ __('Diver') }}</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            {!! Form::label('Designated Approver', __('Designated Approver'), ['class' => 'form-label']) !!}
                                            <div class="d-flex" style="gap:15px;">
                                                <div class="form-check">
                                                    {!! Form::radio('designated_approver', '1', [
                                                        'class' => 'form-check-input',
                                                        'id' => 'designated_approver_yes',
                                                    ]) !!}
                                                    {!! Form::label('designated_approver_yes', 'Yes', ['class' => 'form-check-label']) !!}
                                                </div>
                                                <div class="form-check">
                                                    {!! Form::radio('designated_approver', '0', [
                                                        'class' => 'form-check-input',
                                                        'id' => 'designated_approver_no',
                                                    ]) !!}
                                                    {!! Form::label('designated_approver_no', 'No', ['class' => 'form-check-label']) !!}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <br>
                                        {!! Form::label('name', __('ID Card Number'), ['class' => 'form-label']) !!}
                                        {!! Form::text('id_card', old('id_card'), [
                                            'class' => 'form-control',

                                            'placeholder' => 'Enter id card number',
                                        ]) !!}
                                    </div>
                                    <div class="form-group col-md-6">
                                        {{-- <div class="form-group">
                                            {!! Form::label('Date Of ', __('Id Card Expiry'), ['class' => '  form-label']) !!}

                                            {{ Form::date('id_card_expiry', null, ['class' => 'form-control d_week current_date', 'autocomplete' => 'off', 'placeholder' => 'Select company date of joining']) }}
                                        </div> --}}
                                        <div class="form-group">
                                            {{ Form::label('id_card_expiry', __('ID Card Expiry'), ['class' => 'col-form-label pt-3']) }}
                                            <div class="form-icon-user">
                                                {{ Form::text('id_card_expiry', null, ['class' => 'form-control d_week current_date', 'autocomplete' => 'off']) }}
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    {!! Form::label('address', __('Address'), ['class' => 'form-label']) !!}
                                    {!! Form::textarea('address', old('address'), [
                                        'class' => 'form-control',
                                        'rows' => 3,
                                        'placeholder' => 'Enter employee address',
                                    ]) !!}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card em-card">
                            <div class="card-header">
                                <h5>{{ __('Company Detail') }}</h5>
                            </div>
                            <div class="card-body employee-detail-create-body">
                                <div class="row">
                                    @csrf
                                    {{-- $employeesId --}}
                                    <div class="form-group ">
                                        {!! Form::label('employee_id', __('Employee ID'), ['class' => 'form-label']) !!}

                                        {!! Form::text('employee_id', old('employee_id'), [
                                            'class' => 'form-control',
                                            'placeholder' => 'Enter employee ID',
                                        ]) !!}
                                    </div>



                                    {{-- <div class="form-group col-md-12">
                                        {!! Form::label('phone', __('Phone'), ['class' => 'form-label']) !!}
                                        {!! Form::text('phone', old('phone'), [
                                            'class' => 'form-control',
                                            'id' => 'phonenumber',
                                            'maxlength' => '12',
                                            'pattern' => '\d{1,12}',
                                            'inputmode' => 'numeric',
                                            'title' => 'Please enter a valid phone number',
                                            'oninput' => 'this.value = this.value.replace(/[^0-9]/g, "")',
                                            'onkeypress' => 'if(event.key < "0" || event.key > "9") event.preventDefault();',
                                        ]) !!}
                                    </div>

                                    <div class="col-lg-6 col-sm-6 col-md-12">
                                        <div class="form-group">
                                            <label class="col-form-label text-dark"
                                                for="personal_mobile">{{ __('Mobile (Personal)') }}</label>
                                            <input class="form-control" name="personal_mobile" type="text"
                                                id="personal_mobile" value="" autocomplete="off" maxlength="12"
                                             inputmode="numeric"
                                                title="Please enter a valid phone number"
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                                onkeypress="">
                                        </div>
                                    </div> --}}

                                    <div class="form-group col-md-12">
                                        {!! Form::label('phone', __('Phone'), ['class' => 'form-label']) !!}
                                        <input type="tel" id="phone" class="form-control" maxlength="15" value="{{ old('phone') }}"
                                               title="Please enter a valid phone number with country code"
                                               oninput="this.value = this.value.replace(/[^0-9+]/g, '')"
                                               onkeypress="">
                                               <input type="hidden" id="phoneHidden" name="phone">
                                    </div>

                                    <div class="col-lg-6 col-sm-6 col-md-12">
                                        <div class="form-group">
                                            <label class="col-form-label text-dark" for="personal_mobile">{{ __('Mobile (Personal)') }}</label>
                                            <input type="tel" class="form-control" id="personal_mobile" value="{{ old('personal_mobile') }}" autocomplete="off"
                                                   maxlength="15" title="Please enter a valid phone number with country code"
                                                   oninput="this.value = this.value.replace(/[^0-9+]/g, '')"
                                                   onkeypress="">
                                                   <input type="hidden" id="personalMobileHidden" name="personal_mobile">
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-sm-6">
                                        <div class="form-group">
                                            <label class="col-form-label text-dark"
                                                for="mobile_company">{{ __('Mobile (Company)') }}</label>
                                            <input class="form-control" type="text"
                                                id="mobile_company" value="{{ old('mobile_company') }}" autocomplete="off" maxlength="12" inputmode="numeric"
                                                title="Please enter a valid phone number"
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                                onkeypress="">
                                                <input type="hidden" id="mobileCompanyHidden" name="mobile_company">
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-sm-6">
                                        <div class="form-group">
                                            <label class="col-form-label text-dark"
                                                for="emergency_contact_name">{{ __('Emergency Contact Name') }}</label>
                                            <input class="form-control" name="emergency_contact_name" type="text"
                                                id="emergency_contact_name" value="" autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-6">
                                        <div class="form-group">
                                            <label class="col-form-label text-dark"
                                                for="emergency_contact_number">{{ __('Emergency Contact Number') }}</label>
                                            {{-- <input class="form-control" name="emergency_contact_number" type="tel"
                                                id="emergency_contact_numbers" value="" autocomplete="off"
                                                maxlength="12" inputmode="numeric"
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                                onkeypress=""> --}}

                                            <input type="tel" class="form-control" id="emergency_contact_number" value="{{ old('emergency_contact_number') }}" autocomplete="off"
                                                maxlength="15" title="Please enter a valid phone number with country code"
                                                oninput="this.value = this.value.replace(/[^0-9+]/g, '')"
                                                onkeypress="">
                                                <input type="hidden" id="emergencyContactNumberHidden" name="emergency_contact_number">
                                        </div>
                                    </div>



                                    <div class="form-group col-md-6">
                                        {{ Form::label('branch_id', __('Select Location'), ['class' => 'form-label']) }}
                                        <div class="form-icon-user">
                                            {{ Form::select('branch_id', $branches, null, ['class' => 'select2 form-control branch_id', 'placeholder' => 'Select Location', 'id' => 'branch_id']) }}
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        {{ Form::label('department_id', __('Select Department*'), ['class' => 'form-label']) }}
                                        <div class="form-icon-user">
                                            {{ Form::select('department_id', $departments, null, ['class' => 'select2 form-control department_id', 'placeholder' => 'Select Department', 'id' => 'department_id']) }}
                                        </div>
                                    </div>



                                    <div class="form-group col-md-12">
                                        {{ Form::label('designation_id', __('Select Position'), ['class' => 'form-label']) }}

                                        <div class="form-icon-user designation_div">
                                            {{ Form::select('designation_id', $designations, null, ['class' => 'select2 form-control', 'id' => 'designation_id', 'placeholder' => 'Select Position']) }}
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6 d-none">
                                        {{-- {{ Form::label('department_id', __('Select Department*'), ['class' => 'form-label']) }}
                                        <div class="form-icon-user department_div">
                                            {{ Form::select('department_id', $departments, null, ['class' => 'form-control select2 department_id', 'id' => 'department_id', 'placeholder' => 'Select Department']) }}
                                        </div> --}}

                                        {{-- <div class="form-icon-user form-group col-md-6" id="department_id">
                                            {{ Form::label('department_id', __('Department'), ['class' => 'form-label']) }}
                                            <select class="form-control select department_id" name="department_id"
                                                id="department_id" placeholder="Select Department" required>
                                            </select>
                                        </div> --}}

                                    </div>
                                    <div class="form-group col-md-12">
                                        {{ Form::label('airports_id', __('Reports To'), ['class' => 'form-label']) }}

                                        <div class="form-icon-user">
                                            <select name="report_id" id="report_id" class="form-control select2">
                                                @foreach ($users as $user)
                                                    <option value="{{ $user->id }}">
                                                        {{ $user->name ?? '' }} - {{ $user->designation->name ?? '' }} -
                                                        {{ $user->branch->name }}
                                                    </option>
                                                @endforeach

                                            </select>
                                            {{-- {{ Form::select('airports_id', $airports, null, ['class' => 'form-control airports_id', 'placeholder' => 'Select Station/Airport', 'id' => 'airports_id']) }} --}}
                                        </div>
                                    </div>

                                    <div class="form-group col-md-12">
                                        {{ Form::label('airports_id', __('Select Station/Airport'), ['class' => 'form-label']) }}<span
                                            class="text-danger pl-1"> *</span>
                                        <div class="form-icon-user">
                                            <select name="airports_id[]" id="airports_id" class="form-control select2"
                                                multiple="multiple">
                                                @foreach ($airports as $airport)
                                                    <option value="{{ $airport->id }}"> {{ $airport->iata_code }}
                                                    </option>
                                                @endforeach

                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6" id="companyInput">
                                        {!! Form::label('company', __('Company'), ['class' => 'form-label']) !!}
                                        {!! Form::text('company', 'DHS', [
                                            'class' => 'form-control',

                                            'placeholder' => 'Enter Company',
                                        ]) !!}
                                    </div>


                                    <div class="form-group col-lg-6 col-sm-6" id="companySelect" style="display:none;">
                                        {{ Form::label('company_id', __('Select Company'), ['class' => 'col-form-label text-dark']) }}
                                        <div class="form-icon-user">
                                            <select name="company_id" id="company_id" class="form-control select2">
                                                @foreach ($companies as $company)
                                                    <option value="{{ $company->id }}"> {{ $company->name }}</option>
                                                @endforeach

                                            </select>
                                            {{-- {{ Form::select('company_id', $airports, null, ['class' => 'form-control airports_id', 'placeholder' => 'Select Station/Airport', 'id' => 'airports_id']) }} --}}
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6 pb-2">
                                        {!! Form::label('contractor', __('Contractor'), ['class' => 'form-label']) !!}
                                        <div class="d-flex" style="gap:15px;">
                                            <div class="form-check">
                                                {!! Form::radio('contractor', 'yes', old('contractor') === 'yes', [
                                                    'class' => 'form-check-input',
                                                    'id' => 'contractor_yes',
                                                ]) !!}
                                                {!! Form::label('contractor_yes', 'Yes', ['class' => 'form-check-label']) !!}
                                            </div>
                                            <div class="form-check">
                                                {!! Form::radio('contractor', 'no', old('contractor') === 'no', [
                                                    'class' => 'form-check-input',
                                                    'id' => 'contractor_no',
                                                ]) !!}
                                                {!! Form::label('contractor_no', 'No', ['class' => 'form-check-label']) !!}
                                            </div>
                                        </div>
                                    </div>



                                    {{-- <div class="form-group">
                                        {!! Form::label('company_doj', __('Company Date Of Joining'), ['class' => '  form-label']) !!}
                                        {{ Form::date('company_doj', null, ['class' => 'form-control current_date', 'autocomplete' => 'off', 'placeholder' => 'Select company date of joining']) }}
                                    </div> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row d-none">
                    <div class="col-md-6 ">
                        <div class="card em-card">
                            <div class="card-header">
                                <h5>{{ __('Document') }}</h6>
                            </div>
                            <div class="card-body employee-detail-create-body">
                                @foreach ($documents as $key => $document)
                                    <div class="row">
                                        <div class="form-group col-12 d-flex">
                                            <div class="float-left col-4">
                                                <label for="document"
                                                    class="float-left pt-1 form-label">{{ $document->name }} @if ($document->is_required == 1)
                                                        <span class="text-danger">*</span>
                                                    @endif
                                                </label>
                                            </div>
                                            <div class="float-right col-8">
                                                <input type="hidden" name="emp_doc_id[{{ $document->id }}]"
                                                    id="" value="{{ $document->id }}">
                                                <div class="choose-files">
                                                    <label for="document[{{ $document->id }}]">
                                                        <div class=" bg-primary document cursor-pointer"> <i
                                                                class="ti ti-upload "></i>{{ __('Choose file here') }}
                                                        </div>
                                                        <input type="file"
                                                            class="form-control file @error('document') is-invalid @enderror"
                                                            @if ($document->is_required == 1)  @endif
                                                            name="document[{{ $document->id }}]"
                                                            id="document[{{ $document->id }}]"
                                                            data-filename="{{ $document->id . '_filename' }}"
                                                            onchange="document.getElementById('{{ 'blah' . $key }}').src = window.URL.createObjectURL(this.files[0])">
                                                    </label>
                                                    <img id="{{ 'blah' . $key }}" src="" width="50%" />
                                                    {{-- <a><p class="{{ $document->id . '_filename' }} "></p></a> --}}
                                                    {{-- <span style="color: black" id="fileName" class="{{ $document->id . '_filename' }} "></span> --}}

                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 ">
                        <div class="card em-card">
                            <div class="card-header">
                                <h5>{{ __('Bank Account Detail') }}</h5>
                            </div>
                            <div class="card-body employee-detail-create-body">
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        {!! Form::label('account_holder_name', __('Account Holder Name'), ['class' => 'form-label']) !!}
                                        {!! Form::text('account_holder_name', old('account_holder_name'), [
                                            'class' => 'form-control',
                                            'placeholder' => 'Enter account holder name',
                                        ]) !!}

                                    </div>
                                    <div class="form-group col-md-6">
                                        {!! Form::label('account_number', __('Account Number'), ['class' => 'form-label']) !!}
                                        {!! Form::number('account_number', old('account_number'), [
                                            'class' => 'form-control',
                                            'placeholder' => 'Enter account number',
                                        ]) !!}

                                    </div>
                                    <div class="form-group col-md-6">
                                        {!! Form::label('bank_name', __('Bank Name'), ['class' => 'form-label']) !!}
                                        {!! Form::text('bank_name', old('bank_name'), ['class' => 'form-control', 'placeholder' => 'Enter bank name']) !!}

                                    </div>
                                    <div class="form-group col-md-6">
                                        {!! Form::label('bank_identifier_code', __('Bank Identifier Code'), ['class' => 'form-label']) !!}
                                        {!! Form::text('bank_identifier_code', old('bank_identifier_code'), [
                                            'class' => 'form-control',
                                            'placeholder' => 'Enter bank identifier code',
                                        ]) !!}
                                    </div>
                                    <div class="form-group col-md-6">
                                        {!! Form::label('branch_location', __('station'), ['class' => 'form-label']) !!}
                                        {!! Form::text('branch_location', old('branch_location'), [
                                            'class' => 'form-control',
                                            'placeholder' => 'Enter branch station',
                                        ]) !!}
                                    </div>
                                    <div class="form-group col-md-6">
                                        {!! Form::label('tax_payer_id', __('Tax Payer Id'), ['class' => 'form-label']) !!}
                                        {!! Form::text('tax_payer_id', old('tax_payer_id'), [
                                            'class' => 'form-control',
                                            'placeholder' => 'Enter tax payer id',
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="float-end">
                <button type="button"  id="validateAndSubmitBtn" class="btn  btn-primary">{{ 'Create' }}</button>
            </div>
            </form>
        </div>
    </div>
@endsection

<!-- jQuery -->
{{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> --}}
<!-- libphonenumber JS (for validation) -->
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/google-libphonenumber/8.12.25/libphonenumber.js"></script> --}}

@push('script-page')
    <script>


        // Function to initialize intlTelInput for a given input element and hidden input
        function initializeIntlTelInput(inputElement, hiddenInputElement) {
            let itiInstance = window.intlTelInput(inputElement, {
                initialCountry: "auto",
                separateDialCode: true,
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js",
            });

            inputElement.addEventListener("input", function () {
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
                let formattedNumber = itiInstance.getNumber(intlTelInputUtils.numberFormat.INTERNATIONAL).replace(/^\+?[0-9]{1,3}/, '');
                inputElement.value = formattedNumber;
                inputElement.classList.remove('invalid');
            } else {
                inputElement.classList.add('invalid');
            }

            return isValid;
        }

        // Initialize intlTelInput for all phone number inputs
        let phoneiti = initializeIntlTelInput(document.querySelector("#phone"), "#phoneHidden");
        let mobileCompanyiti = initializeIntlTelInput(document.querySelector("#mobile_company"), "#mobileCompanyHidden");
        let personalMobileiti = initializeIntlTelInput(document.querySelector("#personal_mobile"), "#personalMobileHidden");
        let emergencyContactNumberiti = initializeIntlTelInput(document.querySelector("#emergency_contact_number"), "#emergencyContactNumberHidden");

        // Function to validate phone numbers and submit the form if valid
        function validateAndSubmitForm() {
            let phoneInput = document.querySelector("#phone");
            let mobileCompanyInput = document.querySelector("#mobile_company");
            let personalMobileInput = document.querySelector("#personal_mobile");
            let emergencyContactNumberInput = document.querySelector("#emergency_contact_number");

            let phoneIsValid = checkPhoneNumberValidity(phoneInput, phoneiti);
            let mobileCompanyIsValid = checkPhoneNumberValidity(mobileCompanyInput, mobileCompanyiti);
            let personalMobileIsValid = checkPhoneNumberValidity(personalMobileInput, personalMobileiti);
            let emergencyContactNumberIsValid = checkPhoneNumberValidity(emergencyContactNumberInput, emergencyContactNumberiti);

            // If any phone number is invalid, scroll to the first invalid input
            if (!phoneIsValid || !mobileCompanyIsValid || !personalMobileIsValid || !emergencyContactNumberIsValid) {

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
                let offsetPosition = elementPosition - (window.innerHeight / 2) + (element.offsetHeight / 2);
                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }, 100);
        }

        // Attach the validateAndSubmitForm function to the button click event
        document.querySelector("#validateAndSubmitBtn").addEventListener("click", validateAndSubmitForm);

        // const mobileCompanyInput = document.querySelector("#mobile_company");
        // const phoneInput = document.querySelector("#phone");
        // var personalMobileInput = document.querySelector("#personal_mobile");
        // const phoneIti = intlTelInput(phoneInput, {
        //     initialCountry: "auto",
        //     geoIpLookup: function(callback) {
        //         fetch('https://ipinfo.io/json', { headers: { 'Accept': 'application/json' } })
        //         .then(resp => {
        //             if (!resp.ok) {
        //                 throw new Error('Failed to fetch IP info - HTTP status: ' + resp.status);
        //             }
        //             return resp.json();
        //         })
        //         .then(resp => console.log(resp))
        //         .catch(error => console.error('Error fetching IP info:', error));
        //     },
        //     utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
        // });

        // const personalMobileIti = intlTelInput(personalMobileInput, {
        //     initialCountry: "auto",
        //     geoIpLookup: function(callback) {
        //         fetch('https://ipinfo.io/json', { headers: { 'Accept': 'application/json' } })
        //             .then(resp => {
        //                 if (!resp.ok) {
        //                     throw new Error('Failed to fetch IP info');
        //                 }
        //                 return resp.json();
        //             })
        //             .then(resp => callback(resp.country))
        //             .catch(() => callback('us'));
        //     },
        //     utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
        // });

        // const mobileCompanyIti = intlTelInput(mobileCompanyInput, {
        //     initialCountry: "auto",
        //     geoIpLookup: function(callback) {
        //         fetch('https://ipinfo.io/json', { headers: { 'Accept': 'application/json' } })
        //             .then(resp => {
        //                 if (!resp.ok) {
        //                     throw new Error('Failed to fetch IP info');
        //                 }
        //                 return resp.json();
        //             })
        //             .then(resp => callback(resp.country))
        //             .catch(() => callback('us'));
        //     },
        //     utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
        // });

        // // Validate and format the phone numbers on form submit
        // document.querySelector('form').addEventListener('submit', function(e) {
        //     phoneInput.value = phoneIti.getNumber();
        //     personalMobileInput.value = personalMobileIti.getNumber();
        //     console.log(phoneInput.value);return false;
        // });
        $(document).ready(function() {
            // Initialize intl-tel-input

            // var phonenumber = document.querySelector("#phonenumber");
            // window.intlTelInput(phonenumber, {
            //     initialCountry: "auto",
            //     separateDialCode: true,
            //     utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
            // });

            // var emergency_contact_numbers = document.querySelector("#emergency_contact_numbers");
            // window.intlTelInput(emergency_contact_numbers, {
            //     initialCountry: "auto",
            //     separateDialCode: true,
            //     utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
            // });

            // Form submission
            // $('#myForm').submit(function(event) {
            //     event.preventDefault();
            //     var phoneInput = $('#phonenumber');
            //     var phoneNumber = phoneInput.intlTelInput("getNumber");

            //     // Validate phone number
            //     var phoneUtil = i18n.phonenumbers.PhoneNumberUtil.getInstance();
            //     try {
            //         var number = phoneUtil.parse(phoneNumber);
            //         if (!phoneUtil.isValidNumber(number)) {
            //             alert("Invalid phone number!");
            //             return;
            //         }
            //     } catch (e) {
            //         alert("Invalid phone number format!");
            //         return;
            //     }

            //     // Submit the form
            //     // Uncomment the line below to submit the form
            //     // $('#myForm').unbind('submit').submit();
            // });
        });

        $('input[type="file"]').change(function(e) {
            var file = e.target.files[0].name;
            var file_name = $(this).attr('data-filename');
            $('.' + file_name).append(file);
        });
    </script>
    <script>
        $(document).ready(function() {
            var b_id = $('#branch_id').val();
            // getDepartment(b_id);
        });
        $(document).on('change', 'select[name=branch_id]', function() {
            var branch_id = $(this).val();

            // getDepartment(branch_id);
        });

        // function getDepartment(bid) {

        //     $.ajax({
        //         url: '{{ route('monthly.getdepartment') }}',
        //         type: 'POST',
        //         data: {
        //             "branch_id": bid,
        //             "_token": "{{ csrf_token() }}",
        //         },
        //         success: function(data) {

        //             $('.department_ids').empty();
        //           //  var emp_selct = `<select class="form-control department_id" name="department_id" id="choices-multiple"
    //             //                        placeholder="Select Department" required>
    //               //                      </select>`;
        //             // $('.department_div').html(emp_selct);

        //             $('.department_ids').append('<option value=""> {{ __('Select Department') }} </option>');
        //             $.each(data, function(key, value) {
        //                 $('.department_ids').append('<option value="' + key + '">' + value +
        //                     '</option>');
        //             });
        //             new Choices('#choices-multiple', {
        //                 removeItemButton: true,
        //             });
        //         }
        //     });
        // }

        $(document).ready(function() {
            var d_id = $('.department_id').val();
            getDesignation(d_id);
        });

        $(document).on('change', 'select[name=department_id]', function() {
            var department_id = $(this).val();
            getDesignation(department_id);
        });

        function getDesignation(did) {

            $.ajax({
                url: '{{ route('employee.json') }}',
                type: 'POST',
                data: {
                    "department_id": did,
                    "_token": "{{ csrf_token() }}",
                },
                success: function(data) {

                    $('.designation_id').empty();
                    var emp_selct = ` <select class="form-control designation_id" name="designation_id" id="choices-multiple"
                                       placeholder="Select Position" >
                                         </select>`;
                    var emp_selct = `<select class="select2 form-control designation_id" name="designation_id"
                                            placeholder="Select Position">
                                            </select>`;
                    $('.designation_div').html(emp_selct);

                    $('.designation_id').append('<option value=""> {{ __('Select Position') }} </option>');
                    $.each(data, function(key, value) {
                        $('.designation_id').append('<option value="' + key + '">' + value +
                            '</option>');
                    });
                    new Choices('#choices-multiple', {
                        removeItemButton: true,
                    });
                }
            });
        }
    </script>

    <script>
        $(document).ready(function() {
            var now = new Date();
            var month = (now.getMonth() + 1).toString().padStart(2, '0');
            var day = now.getDate().toString().padStart(2, '0');
            var today = now.getFullYear() + '-' + month + '-' + day;
            $('.current_date').val(today);
        });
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
    </script>
@endpush
<style>
    .iti.iti--allow-dropdown.iti--separate-dial-code {
        width: 100% !important;
    }
</style>
