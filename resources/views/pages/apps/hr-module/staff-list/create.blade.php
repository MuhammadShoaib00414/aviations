<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom-staff.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- Bootstrap CSS -->
    {{-- <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet"> --}}
    <!-- intl-tel-input CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css">
    <link rel="stylesheet" href="{{ asset('hrm/assets/css/plugins/datepicker-bs5.min.css') }}">


    <!-- Include intl-tel-input JS and utils.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js"></script>

    <style>
        .cursor-pointer {
            cursor: pointer;
        }

        .invalid {
            border-color: #bf0707 !important;
        }
    </style>
    @section('title')
        Create Staff
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#">Create Staff</a></li>
            </ul>
        </div>
    </div>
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
                {{ Form::open(['route' => ['hr.staff.store'], 'method' => 'post', 'enctype' => 'multipart/form-data', 'id' => 'myForm']) }}
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="card em-card mt-4">
                            <div class="card-header py-3 h-50px">
                                <h5>{{ __('Personal Detail') }}</h5>
                            </div>
                            <div class="card-body pt-4">
                                <div class="row">
                                    <div class=" col-md-12 ps-14">
                                        <div class="row">
                                            <div class="col-5">
                                                {!! Form::label('name', __('First Name'), ['class' => 'text-dark']) !!}<span class="text-danger pl-1"> *</span>
                                            </div>
                                            <div class="col-5 px-0">
                                                <div class="new_dev">
                                                    {!! Form::text('first_name', old('first_name'), [
                                                        'class' => 'input h-25px rounded new_class',
                                                        'placeholder' => 'Enter employee first name',
                                                    ]) !!}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class=" col-md-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {!! Form::label('name', __('Last Name'), ['class' => 'text-dark']) !!}<span class="text-danger pl-1"> *</span>
                                            </div>
                                            <div class="col-5 px-0">
                                                {!! Form::text('last_name', old('last_name'), [
                                                    'class' => 'input h-25px rounded',
                                                    'placeholder' => 'Enter employee last name',
                                                ]) !!}
                                            </div>
                                        </div>
                                    </div>
                                    <div class=" col-md-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {!! Form::label('name', __('Full Name'), ['class' => 'text-dark']) !!}<span class="text-danger pl-1"> *</span>
                                            </div>
                                            <div class="col-5 px-0">
                                                {!! Form::text('name', old('name'), [
                                                    'class' => 'input h-25px rounded',
                                                    'placeholder' => 'Enter employee name',
                                                ]) !!}
                                            </div>
                                        </div>
                                    </div>

                                    {{-- <div class="col-md-12 ps-14 mt-4">
                                        <div class="">
                                            {!! Form::label('dob', __('Date of Birth'), ['class' => 'text-dark']) !!}<span class="text-danger pl-1"> *</span>
                                            {{ Form::date('dob', null, ['class' => 'input h-25px rounded current_date', 'autocomplete' => 'off', 'placeholder' => 'Select Date of Birth']) }}
                                        </div>
                                    </div> --}}

                                    <div class="col-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {{ Form::label('dob', __('Date of Birth'), ['class' => 'col-text-dark']) }}<span
                                                    class="text-danger pl-1"> *</span>
                                            </div>
                                            <div class="col-5 px-0">
                                                <div class="form-icon-user">
                                                    {{ Form::text('dob', null, ['class' => 'input h-25px rounded d_week current_date datepicker', 'autocomplete' => 'off']) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {{ Form::label('company_doj', __('Date of Joining'), ['class' => 'col-text-dark']) }}
                                                <span class="text-danger pl-1"> *</span>
                                            </div>
                                            <div class="col-5 px-0">
                                                <div class="form-icon-user">
                                                    {{ Form::text('company_doj', null, ['class' => 'input h-25px rounded d_week current_date datepicker', 'autocomplete' => 'off']) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class=" col-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {!! Form::label('email', __('Email'), ['class' => 'text-dark']) !!}<span class="text-danger pl-1"> *</span>
                                            </div>
                                            <div class="col-5 px-0">
                                                {!! Form::email('email', old('email'), [
                                                    'class' => 'input h-25px rounded',
                                                    'placeholder' => 'Enter employee email',
                                                ]) !!}
                                            </div>
                                        </div>
                                    </div>
                                    <div class=" col-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {!! Form::label('password', __('Password'), ['class' => 'text-dark']) !!}<span class="text-danger pl-1"> *</span>
                                            </div>
                                            <div class="col-5 px-0">
                                                {!! Form::password('password', [
                                                    'class' => 'input h-25px rounded',
                                                    'placeholder' => 'Enter employee password',
                                                ]) !!}
                                            </div>
                                        </div>
                                    </div>

                                    {{-- <div class=" col-12 ps-14 mt-4">
                                             <div class="row">
                                            <div class="col-5">

                                            </div>
                                            <div class="col-5 px-0">

                                            </div>
                                        </div>
                                        {{ Form::label('unpaid_leave', __('Unpaid Leave'), ['class' => 'text-dark']) }}
                                        <div class="form-icon-user">

                                            {{ Form::number('unpaid_leave', $leaveType[0]['days'], ['class' => 'input h-25px rounded', 'placeholder' => __('Enter Unpaid Leave'), 'step' => '0.01']) }}

                                        </div>
                                    </div> --}}

                                    <div class=" col-md-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {{ Form::label('annual_leave', __('Annual Leave'), ['class' => 'text-dark']) }}
                                            </div>
                                            <div class="col-5 px-0">
                                                <div class="form-icon-user">
                                                    {{ Form::number('annual_leave', $leaveType[0]['days'], ['class' => 'input h-25px rounded', 'placeholder' => __('Enter Annual Leave'), 'step' => '0.01']) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class=" col-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {{ Form::label('max_hours', __('Max Hours'), ['class' => 'text-dark']) }}
                                            </div>
                                            <div class="col-5 px-0">
                                                <div class="form-icon-user">
                                                    {{ Form::number('max_hours', $maxHour, ['class' => 'input h-25px rounded', 'placeholder' => __('Enter Min Hours'), 'step' => '0.01']) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class=" col-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {{ Form::label('min_hours', __('Min Hours'), ['class' => 'text-dark']) }}
                                            </div>
                                            <div class="col-5 px-0">
                                                <div class="form-icon-user">

                                                    {{ Form::number('min_hours', $minHours, ['class' => 'input h-25px rounded', 'placeholder' => __('Enter Min Hours'), 'step' => '0.01']) }}

                                                </div>
                                            </div>
                                        </div>
                                    </div>



                                    <div class="col-12 ps-14 mt-4">
                                        <div class="row w-100">
                                            <div class="col-5 pe-0">
                                                {!! Form::label('gender', __('Gender'), ['class' => 'text-dark']) !!}
                                            </div>
                                            <div class="col-5 px-0">
                                                <div class="d-flex mt-n3">
                                                    <div class="form-check d-flex ps-2">
                                                        <input type="radio" id="g_male" value="Male"
                                                            name="gender" class="h-40px">
                                                        <label class="form-check-label bg-transparent mt-6 fs-5"
                                                            for="g_male">{{ __('Male') }}</label>
                                                    </div>
                                                    <div class="form-check d-flex ps-5">
                                                        <input type="radio" id="g_female" value="Female"
                                                            name="gender" class="h-40px">
                                                        <label class="form-check-label bg-transparent mt-6 fs-5"
                                                            for="g_female">{{ __('Female') }}</label>
                                                    </div>
                                                    <div class="form-check d-flex ps-5">
                                                        <input type="radio" id="g_diver" value="Diver"
                                                            name="gender" class="h-40px">
                                                        <label class="form-check-label bg-transparent mt-6 fs-5"
                                                            for="g_diver">{{ __('Diver') }}</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-12 ps-14 my-2">
                                        <div class="row w-100">
                                            <div class="col-5 pe-0">
                                                {!! Form::label('Designated Approver', __('Designated Approver'), ['class' => 'text-dark']) !!}
                                            </div>
                                            <div class="col-5 px-0">
                                                <div class="d-flex mt-n3">
                                                    <div class="form-check d-flex ps-2">
                                                        {!! Form::radio('designated_approver', '1', false, [
                                                            'class' => 'h-40px',
                                                            'id' => 'designated_approver_yes',
                                                        ]) !!}
                                                        {!! Form::label('designated_approver_yes', 'Yes', ['class' => 'form-check-label bg-transparent mt-6 fs-5']) !!}
                                                    </div>

                                                    <div class="form-check d-flex ps-8">
                                                        {!! Form::radio('designated_approver', '0', false, [
                                                            'class' => 'h-40px',
                                                            'id' => 'designated_approver_no',
                                                        ]) !!}
                                                        {!! Form::label('designated_approver_no', 'No', ['class' => 'form-check-label bg-transparent mt-6 fs-5']) !!}
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class=" col-12 ps-14">
                                        <div class="row">
                                            <div class="col-5">
                                                {!! Form::label('name', __('ID Card Number'), ['class' => 'text-dark']) !!}
                                            </div>
                                            <div class="col-5 px-0">
                                                {!! Form::number('id_card', old('id_card'), [
                                                    'class' => 'input h-25px rounded',

                                                    'placeholder' => 'Enter id card number',
                                                ]) !!}
                                            </div>
                                        </div>
                                    </div>
                                    <div class=" col-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {{ Form::label('id_card_expiry', __('ID Card Expiry'), ['class' => 'col-text-dark']) }}
                                            </div>
                                            <div class="col-5 px-0">
                                                <div class="form-icon-user">
                                                    {{ Form::text('id_card_expiry', null, [
                                                        'class' => 'input h-25px rounded d_week current_date datepicker',
                                                        'autocomplete' => 'off',
                                                        'required' => 'required'
                                                    ]) }}
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {!! Form::label('address', __('Address'), ['class' => 'text-dark']) !!}
                                            </div>
                                            <div class="col-5 px-0">
                                                {!! Form::textarea('address', old('address'), [
                                                    'class' => 'input rounded',
                                                    'rows' => 1,
                                                    'placeholder' => 'Enter employee address',
                                                ]) !!}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card em-card mt-4">
                            <div class="card-header py-3 h-50px">
                                <h5>{{ __('Company Detail') }}</h5>
                            </div>
                            <div class="card-body pt-4 employee-detail-create-body">
                                <div class="row">
                                    @csrf
                                    {{-- $employeesId --}}
                                    <div class="col-12 ps-14">
                                        <div class="row">
                                            <div class="col-5">
                                                {!! Form::label('employee_id', __('Employee ID'), ['class' => 'text-dark']) !!}
                                            </div>
                                            <div class="col-5 px-0">
                                                {!! Form::text('employee_id', old('employee_id'), [
                                                    'class' => 'input h-25px rounded',
                                                    'placeholder' => 'Enter employee ID',
                                                ]) !!}
                                            </div>
                                        </div>
                                    </div>



                                    {{-- <div class=" col-md-12 ps-14 mt-4">
                                        {!! Form::label('phone', __('Phone'), ['class' => 'text-dark']) !!}
                                        {!! Form::text('phone', old('phone'), [
                                            'class' => 'input h-25px rounded',
                                            'id' => 'phonenumber',
                                            'maxlength' => '12',
                                            'pattern' => '\d{1,12}',
                                            'inputmode' => 'numeric',
                                            'title' => 'Please enter a valid phone number',
                                            'oninput' => 'this.value = this.value.replace(/[^0-9]/g, "")',
                                            'onkeypress' => 'if(event.key < "0" || event.key > "9") event.preventDefault();',
                                        ]) !!}
                                    </div>

                                    <div class="col-12 ps-14 mt-4 col-md-12 ps-14 mt-4">
                                        <div class="">
                                            <label class="col-text-dark text-dark"
                                                for="personal_mobile">{{ __('Mobile (Personal)') }}</label>
                                            <input class="input h-25px rounded" name="personal_mobile" type="text"
                                                id="personal_mobile" value="" autocomplete="off" maxlength="12"
                                             inputmode="numeric"
                                                title="Please enter a valid phone number"
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                                onkeypress="">
                                        </div>
                                    </div> --}}

                                    <div class=" col-md-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {!! Form::label('phone', __('Phone'), ['class' => 'text-dark']) !!}
                                            </div>
                                            <div class="col-5 px-0">
                                                <input type="tel" id="phone" class="input h-25px rounded"
                                                    maxlength="15" value="{{ old('phone') }}"
                                                    title="Please enter a valid phone number with country code"
                                                    oninput="this.value = this.value.replace(/[^0-9+]/g, '')"
                                                    onkeypress="">
                                                <input type="hidden" id="phoneHidden" name="phone">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 ps-14 mt-4 col-md-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                <label class="col-text-dark text-dark"
                                                    for="personal_mobile">{{ __('Mobile (Personal)') }}</label>
                                            </div>
                                            <div class="col-5 px-0">
                                                <input type="tel" class="input h-25px rounded"
                                                    id="personal_mobile" value="{{ old('personal_mobile') }}"
                                                    autocomplete="off" maxlength="15"
                                                    title="Please enter a valid phone number with country code"
                                                    oninput="this.value = this.value.replace(/[^0-9+]/g, '')"
                                                    onkeypress="">
                                                <input type="hidden" id="personalMobileHidden"
                                                    name="personal_mobile">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                <label class="col-text-dark text-dark"
                                                    for="mobile_company">{{ __('Mobile (Company)') }}</label>
                                            </div>
                                            <div class="col-5 px-0">
                                                <input class="input h-25px rounded" type="text"
                                                    id="mobile_company" value="{{ old('mobile_company') }}"
                                                    autocomplete="off" maxlength="12" inputmode="numeric"
                                                    title="Please enter a valid phone number"
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                                    onkeypress="">
                                                <input type="hidden" id="mobileCompanyHidden" name="mobile_company">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                <label class="col-text-dark text-dark"
                                                    for="emergency_contact_name">{{ __('Emergency Contact Name') }}</label>
                                            </div>
                                            <div class="col-5 px-0">
                                                <input class="input h-25px rounded" name="emergency_contact_name"
                                                    type="text" id="emergency_contact_name" value=""
                                                    autocomplete="off">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                <label class="col-text-dark text-dark"
                                                    for="emergency_contact_number">{{ __('Emergency Contact Num') }}</label>
                                            </div>
                                            <div class="col-5 px-0">
                                                <input type="tel" class="input h-25px rounded"
                                                    id="emergency_contact_number"
                                                    value="{{ old('emergency_contact_number') }}" autocomplete="off"
                                                    maxlength="15"
                                                    title="Please enter a valid phone number with country code"
                                                    oninput="this.value = this.value.replace(/[^0-9+]/g, '')"
                                                    onkeypress="">
                                                <input type="hidden" id="emergencyContactNumberHidden"
                                                    name="emergency_contact_number">

                                            </div>
                                        </div>
                                    </div>





                                    <div class=" col-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {{ Form::label('department_id', __('Select Department'), ['class' => 'text-dark']) }}
                                                <span class="text-danger pl-1"> *</span>
                                            </div>
                                            <div class="col-5 px-0">
                                                <div class="form-icon-user">
                                                    {{ Form::select('department_id', $departments, null, ['class' => 'input h-25px rounded department_id', 'placeholder' => 'Select Department', 'id' => 'department_id']) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>



                                    {{-- <div class=" col-md-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {{ Form::label('designation_id', __('Select Position'), ['class' => 'text-dark']) }}
                                            </div>
                                            <div class="col-5 px-0">
                                                <div class="form-icon-user designation_div">
                                                    \ Form::select('designation_id', $designations, null, ['class' => 'input h-25px rounded', 'id' => 'designation_id', 'placeholder' => 'Select Position']) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class=" col-md-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {{ Form::label('airports_id', __('Reports To'), ['class' => 'text-dark']) }}
                                            </div>
                                            <div class="col-5 px-0">
                                                <div class="form-icon-user">
                                                    <select name="report_id" id="report_id"
                                                        class="input h-25px rounded ">
                                                            @foreach ($users as $user)
                                                            <option value="{{ $user->id }}">
                                                                {{ $user->name ?? '' }} -
                                                                {{ $user->designation->name ?? '' }} -
                                                                {{ $user->branch->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                </div>
                                            </div>
                                        </div>
                                    </div> --}}
                                    <div class="col-md-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {{ Form::label('designation_id', __('Select Position'), ['class' => 'text-dark']) }}
                                                <span class="text-danger pl-1"> *</span>
                                            </div>
                                            <div class="col-5 px-0">
                                                <div class="form-icon-user designation_div">
                                                    {{ Form::select('designation_id', $designations, null, ['class' => 'input h-25px rounded designation_id', 'id' => 'designation_id', 'placeholder' => 'Select Position']) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {{ Form::label('report_id', __('Reports To'), ['class' => 'text-dark']) }}
                                            </div>
                                            <div class="col-5 px-0">
                                                <div class="form-icon-user">
                                                    <select name="report_id" id="report_id"
                                                        class="input h-25px rounded">
                                                        <option value=""> {{ __('Select Report To') }}  </option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {{ Form::label('alternate_report_to', __('Alternate Report To'), ['class' => 'text-dark']) }}
                                            </div>
                                            <div class="col-5 px-0">
                                                <div class="form-icon-user">
                                                    <select name="alternate_report_to" id="alternate_report_to"
                                                        class="input h-25px rounded">
                                                        <option value="">
                                                            {{ __('Select Alternate Reports To') }} </option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-md-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {{ Form::label('airports_id', __('Select Station/Airport'), ['class' => 'text-dark']) }}<span
                                                    class="text-danger pl-1"> *</span>
                                            </div>
                                            <div class="col-5 px-0">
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

                                    <div class=" col-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {{ Form::label('city', __('Enter Location (City)'), ['class' => 'text-dark']) }}
                                            </div>
                                            <div class="col-5 px-0">
                                                <div class="form-icon-user">
                                                    <input  type="text"   class="input h-25px rounded" name="city"
                                                   value="" placeholder="Enter Location (city)"
                                                    autocomplete="off">

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class=" col-12 ps-14 mt-4" id="companyInput">
                                        <div class="row">
                                            <div class="col-5">
                                                {!! Form::label('company', __('Company'), ['class' => 'text-dark']) !!}
                                            </div>
                                            <div class="col-5 px-0">
                                                {!! Form::text('company', '', [
                                                    'class' => 'input h-25px rounded',

                                                    'placeholder' => 'Enter Company',
                                                ]) !!}
                                            </div>
                                        </div>
                                    </div>


                                    <div class=" col-12 ps-14 mt-4" id="companySelect" style="display:none;">
                                        <div class="row">
                                            <div class="col-5">
                                                {{ Form::label('company_id', __('Select Company'), ['class' => 'col-text-dark text-dark']) }}
                                            </div>
                                            <div class="col-5 px-0">
                                                <div class="form-icon-user">
                                                    <select name="company_id" id="company_id"
                                                        class="input h-25px rounded">
                                                        @foreach ($companies as $company)
                                                            <option value="{{ $company->id }}"> {{ $company->name }}
                                                            </option>
                                                        @endforeach

                                                    </select>
                                                    {{-- {{ Form::select('company_id', $airports, null, ['class' => 'input h-25px rounded airports_id', 'placeholder' => 'Select Station/Airport', 'id' => 'airports_id']) }} --}}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class=" col-md-12 ps-14 mt-2">
                                        <div class="row">
                                            <div class="col-5">
                                                {!! Form::label('contractor', __('Contractor'), ['class' => 'text-dark mt-3']) !!}
                                            </div>
                                            <div class="col-5 px-0">
                                                <div class="d-flex" style="gap:15px;">
                                                    <div class="d-flex">
                                                        {!! Form::radio('contractor', 'yes', old('contractor') === 'yes', [
                                                            'class' => 'h-40px',
                                                            'id' => 'contractor_yes',
                                                        ]) !!}
                                                        {!! Form::label('contractor_yes', 'Yes', ['class' => 'form-check-label bg-transparent mt-6 fs-5']) !!}
                                                    </div>
                                                    <div class="d-flex">
                                                        {!! Form::radio('contractor', 'no', old('contractor') === 'no', [
                                                            'class' => 'h-40px',
                                                            'id' => 'contractor_no',
                                                        ]) !!}
                                                        {!! Form::label('contractor_no', 'No', ['class' => 'form-check-label bg-transparent mt-6 fs-5']) !!}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>



                                    {{-- <div class="">
                                        {!! Form::label('company_doj', __('Company Date Of Joining'), ['class' => '  text-dark']) !!}
                                        {{ Form::date('company_doj', null, ['class' => 'input h-25px rounded current_date', 'autocomplete' => 'off', 'placeholder' => 'Select company date of joining']) }}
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
                                        <div class=" col-12 ps-14 mt-4 d-flex">
                                            <div class="row">
                                                <div class="col-5">
                                                    <div class="float-left">
                                                        <label for="document"
                                                            class="float-left pt-1 text-dark">{{ $document->name }}
                                                            @if ($document->is_ == 1)
                                                                <span class="text-danger">*</span>
                                                            @endif
                                                        </label>
                                                    </div>

                                                </div>
                                                <div class="col-5 px-0">
                                                    <div class="float-right">
                                                        <input type="hidden" name="emp_doc_id[{{ $document->id }}]"
                                                            id="" value="{{ $document->id }}">
                                                        <div class="choose-files">
                                                            <label for="document[{{ $document->id }}]">
                                                                <div class=" bg-primary document cursor-pointer"> <i
                                                                        class="ti ti-upload "></i>{{ __('Choose file here') }}
                                                                </div>
                                                                <input type="file"
                                                                    class="input h-25px rounded file @error('document') is-invalid @enderror"
                                                                    @if ($document->is_ == 1)  @endif
                                                                    name="document[{{ $document->id }}]"
                                                                    id="document[{{ $document->id }}]"
                                                                    data-filename="{{ $document->id . '_filename' }}"
                                                                    onchange="document.getElementById('{{ 'blah' . $key }}').src = window.URL.createObjectURL(this.files[0])">
                                                            </label>
                                                            <img id="{{ 'blah' . $key }}" src=""
                                                                width="50%" />
                                                            {{-- <a><p class="{{ $document->id . '_filename' }} "></p></a> --}}
                                                            {{-- <span style="color: black" id="fileName" class="{{ $document->id . '_filename' }} "></span> --}}

                                                        </div>

                                                    </div>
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
                                    <div class=" col-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {!! Form::label('account_holder_name', __('Account Holder Name'), ['class' => 'text-dark']) !!}
                                            </div>
                                            <div class="col-5 px-0">
                                                {!! Form::text('account_holder_name', old('account_holder_name'), [
                                                    'class' => 'input h-25px rounded',
                                                    'placeholder' => 'Enter account holder name',
                                                ]) !!}
                                            </div>
                                        </div>

                                    </div>
                                    <div class=" col-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {!! Form::label('account_number', __('Account Number'), ['class' => 'text-dark']) !!}
                                            </div>
                                            <div class="col-5 px-0">
                                                {!! Form::number('account_number', old('account_number'), [
                                                    'class' => 'input h-25px rounded',
                                                    'placeholder' => 'Enter account number',
                                                ]) !!}
                                            </div>
                                        </div>

                                    </div>
                                    <div class=" col-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {!! Form::label('bank_name', __('Bank Name'), ['class' => 'text-dark']) !!}
                                            </div>
                                            <div class="col-5 px-0">
                                                {!! Form::text('bank_name', old('bank_name'), [
                                                    'class' => 'input h-25px rounded',
                                                    'placeholder' => 'Enter bank name',
                                                ]) !!}
                                            </div>
                                        </div>

                                    </div>
                                    <div class=" col-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {!! Form::label('bank_identifier_code', __('Bank Identifier Code'), ['class' => 'text-dark']) !!}
                                            </div>
                                            <div class="col-5 px-0">
                                                {!! Form::text('bank_identifier_code', old('bank_identifier_code'), [
                                                    'class' => 'input h-25px rounded',
                                                    'placeholder' => 'Enter bank identifier code',
                                                ]) !!}
                                            </div>
                                        </div>
                                    </div>
                                    <div class=" col-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {!! Form::label('branch_location', __('station'), ['class' => 'text-dark']) !!}
                                            </div>
                                            <div class="col-5 px-0">
                                                {!! Form::text('branch_location', old('branch_location'), [
                                                    'class' => 'input h-25px rounded',
                                                    'placeholder' => 'Enter branch station',
                                                ]) !!}
                                            </div>
                                        </div>
                                    </div>
                                    <div class=" col-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {!! Form::label('tax_payer_id', __('Tax Payer Id'), ['class' => 'text-dark']) !!}
                                            </div>
                                            <div class="col-5 px-0">
                                                {!! Form::text('tax_payer_id', old('tax_payer_id'), [
                                                    'class' => 'input h-25px rounded',
                                                    'placeholder' => 'Enter tax payer id',
                                                ]) !!}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="float-end">
                <button type="button" id="validateAndSubmitBtn" class="submitButton">{{ 'Create' }}</button>
            </div>
            </form>
        </div>
    </div>
</x-default-layout>

<!-- jQuery -->
{{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> --}}
<!-- libphonenumber JS (for validation) -->
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/google-libphonenumber/8.12.25/libphonenumber.js"></script> --}}

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js"></script>

    <script src="{{ asset('hrm/datetimepicker/jquery.datetimepicker.full.min.js') }}"></script>
    <script>
        jQuery(document).ready(function() {
            // 'use strict';

            jQuery('#from_date').datetimepicker({
                format: 'Y-m-d',
                // onShow:function( ct ){
                //  this.setOptions({
                //   maxDate:jQuery('#date_timepicker_end').val()?jQuery('#date_timepicker_end').val():false
                //  })
                // },
                timepicker: false
            });

            jQuery(".cancellation_received_at").datetimepicker({
                format: 'Y-m-d H:i',
                step: 5,
            });

            function initDateTimePicker() {
                jQuery(".datetimepicker-input").datetimepicker({
                    format: 'Y-m-d H:i',
                    step: 5,
                    closeOnDateSelect: true,
                    // onChangeDateTime: function(ct, $i) {
                    //     var formattedDate = moment(ct).format("DMMMYY H:mm").toUpperCase();
                    //     if (formattedDate != "Invalid date") {
                    //         $(this).parent().find('.datetimepicker-view.active').focus().html(formattedDate).blur();
                    //     }
                    //     $(this).parent().find('.datetimepicker-view.active').css({'display':'flex','align-items':'center'});
                    //     $(this).parent().find('.datetimepicker-view.active').removeClass('active');
                    //     $(this).parent().find('.datetimepicker-input.active').attr('type', 'hidden');
                    // }
                });
            }

            jQuery(document).ready(function() {
                jQuery('.selectAllCheckbox').change(function() {
                    var flight_for = jQuery(this).attr('flight-for');
                    jQuery('.' + flight_for + '-select-checkbox').prop('checked', jQuery(this).prop(
                        'checked'));
                });

                jQuery(document).on('change', '.select-checkbox', function() {
                    var flight_for = jQuery(this).attr('flight-for');

                    if (jQuery('.' + flight_for + '-select-checkbox:checked').length === jQuery(
                            '.' + flight_for + '-select-checkbox').length) {
                        jQuery("." + flight_for + "-selectAllCheckbox").prop('checked', true);
                    } else {
                        jQuery("." + flight_for + "-selectAllCheckbox").prop('checked', false);
                    }
                });
            });

            //Edit Flight Begin
            $(document).on('click', '.editFlight', function() {
                var flight_id = $(this).attr('data-id');
                var edit_from = $(this).attr('edit-from');
                var flight_info = $(this).attr('flight-info');
                $("#edit_heading").text('Edit Flight (' + flight_info + ')')
                $("#edit_flight_id").val(flight_id);
                $("#eidt_action_from").val(edit_from);

                $.ajax({
                    url: "{{ route('flights.editFlight') }}",
                    method: 'GET',
                    data: {
                        'flight_id': flight_id,
                    },
                    success: function(data) {
                        $("#editReponseBody").empty();
                        $("#editReponseBody").html(data);
                        $('[data-control="select2"]').select2({
                            dropdownParent: "#edit_flight_form"
                        })
                        initDateTimePicker();
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                            .responseJSON.message : "Failed to remove flight";
                        toastr.error("Error", errorMessage, '');
                    }
                });

                $('#editFlightModal').modal('show');

            });

            $("#edit_flight_form").submit(function(e) {
                e.preventDefault();
                var form_fields = $(this).serializeArray();
                var manualFlightNoValue = $('#manualFlightNo').is(':checked') ? '1' : '';
                form_fields.push({
                    name: 'manualFlightNo',
                    value: manualFlightNoValue
                });

                var action_from = $("#eidt_action_from").val() ?? "";
                $.ajax({
                    url: "{{ route('flights.updateFlight') }}",
                    method: 'POST',
                    data: form_fields,
                    success: function(data) {
                        if (data.status == false) {
                            toastr.error("Error", data.message, '');
                        } else {
                            $("#editFlightModal").modal('hide');
                            $("#edit_flight_form")[0].reset();
                            toastr.success("Success", data.message, '');
                            if (action_from == "Live") {
                                loadLiveFlights();
                            } else if (action_from == "Cancel") {
                                loadCancelFlights();
                            } else if (action_from == "AutoCreated") {
                                loadAutoCreatedlights();
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                            .responseJSON.message : "Failed to remove flight";
                        toastr.error("Error", errorMessage, '');
                    }
                });
            });

            $(document).on('click', '#manualFlightNo', function() {
                $("#toggleInput").slideToggle(500);
            });
            //Edit Flight End

            //Cancel Multiple Flight Begin
            $(document).on('click', '.cancelFlightMultiple', function() {
                var action_from = $(this).attr("action-from");
                var checkedIds = []; // Array to store checked checkbox IDs
                $('.select-checkbox:checked').each(function() {
                    checkedIds.push($(this)
                        .val()); // Push the value (ID) of checked checkboxes into the array
                });

                if (checkedIds.length > 0) {
                    $('#cancelMultipleFlightModal').modal("show");
                    $("#cm_action_from").val(action_from);
                    $("#cm_flight_ids").val(checkedIds);

                } else {
                    toastr.error("Error", "Please checked the checkbox first", '');
                }
            });

            $("#cancel_multiple_flight_form").submit(function(e) {
                e.preventDefault();

                var cancellation_reason = $('#cm_cancellation_reason').val() ?? '';
                var cancellation_received_at = $('#cm_cancellation_received_at').val() ?? '';
                var sod_completed = $('#cm_sod_completed').prop('checked') ? 1 : '';;
                var flight_ids = $('#cm_flight_ids').val() ?? '';
                var action_from = $("#cm_action_from").val() ?? "";

                $.ajax({
                    url: "{{ route('flight-watch.cancel_multiple_flights') }}",
                    method: 'POST',
                    data: {
                        'flight_ids': flight_ids,
                        'cancellation_reason': cancellation_reason,
                        'cancellation_received_at': cancellation_received_at,
                        'sod_completed': sod_completed,
                        'updated_by_id': "{{ \Auth::user()->id }}"
                    },
                    success: function(data) {
                        if (data.status == false) {
                            toastr.error("Error", data.message, '');
                        } else {
                            $("#cancelMultipleFlightModal").modal('hide');
                            toastr.success("Success", data.message, '');
                            $("#cancel_multiple_flight_form")[0].reset();
                            $("." + action_from + "-selectAllCheckbox").prop('checked', false);
                            if (action_from == "Live") {
                                loadLiveFlights();
                            } else if (action_from == "Cancel") {
                                loadCancelFlights();
                            } else if (action_from == "AutoCreated") {
                                loadAutoCreatedlights();
                            } else if (action_from == "Remove") {
                                loadRemoveFlights();
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                            .responseJSON.message : "Failed to remove flight";
                        toastr.error("Error", errorMessage, '');
                    }
                });
            });
            //Cancel Multiple Flight End

            //Remove Multiple Flights Begin
            $(document).on('click', '.removeFlightMultiple', function() {
                var action_from = $(this).attr("action-from");
                var checkedIds = []; // Array to store checked checkbox IDs
                $('.select-checkbox:checked').each(function() {
                    checkedIds.push($(this).val());
                });

                if (checkedIds.length > 0) {
                    $('#removeMultipleFlightModal').modal("show");
                    $("#rm_action_from").val(action_from);
                    $("#rm_flight_ids").val(checkedIds);

                } else {
                    toastr.error("Error", "Please checked the checkbox first", '');
                }
            });

            $("#remove_multiple_flight_form").submit(function(e) {
                e.preventDefault();

                var removal_reason = $('#rm_removal_reason').val() ?? '';
                var flight_ids = $('#rm_flight_ids').val() ?? '';
                var action_from = $("#rm_action_from").val() ?? "";

                $.ajax({
                    url: "{{ route('flight-watch.remove_multiple_flights') }}",
                    method: 'POST',
                    data: {
                        'flight_ids': flight_ids,
                        'removal_reason': removal_reason,
                        'updated_by_id': "{{ \Auth::user()->id }}"
                    },
                    success: function(data) {
                        if (data.status == false) {
                            toastr.error("Error", data.message, '');
                        } else {
                            $("#removeMultipleFlightModal").modal('hide');
                            $("#remove_multiple_flight_form")[0].reset();
                            toastr.success("Success", data.message, '');
                            $("." + action_from + "-selectAllCheckbox").prop('checked', false);
                            if (action_from == "Live") {
                                loadLiveFlights();
                            } else if (action_from == "Cancel") {
                                loadCancelFlights();
                            } else if (action_from == "AutoCreated") {
                                loadAutoCreatedlights();
                            } else if (action_from == "Remove") {
                                loadRemoveFlights();
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                            .responseJSON.message : "Failed to remove flight";
                        toastr.error("Error", errorMessage, '');
                    }
                });
            });
            //Remove Multiple Flights Begin

            //Restore Multiple Flights Begin
            $(document).on('click', '.restoreFlightMultiple', function() {
                var action_from = $(this).attr("action-from");
                var checkedIds = []; // Array to store checked checkbox IDs
                $('.' + action_from + '-select-checkbox:checked').each(function() {
                    checkedIds.push($(this)
                        .val()); // Push the value (ID) of checked checkboxes into the array
                });

                if (checkedIds.length > 0) {
                    $('#restoreMultipleFlightModal').modal("show");
                    $("#restore_m_action_from").val(action_from);
                    $("#restore_m_flight_ids").val(checkedIds);

                } else {
                    toastr.error("Error", "Please checked the checkbox first", '');
                }
            });

            $("#restore_multiple_flight_form").submit(function(e) {
                e.preventDefault();
                var flight_ids = $('#restore_m_flight_ids').val() ?? '';
                var action_from = $("#restore_m_action_from").val() ?? "";

                $.ajax({
                    url: "{{ route('flight-watch.restore_multiple_flights') }}",
                    method: 'POST',
                    data: {
                        'flight_ids': flight_ids,
                        'updated_by_id': "{{ \Auth::user()->id }}"
                    },
                    success: function(data) {
                        if (data.status == false) {
                            toastr.error("Error", data.message, '');
                        } else {
                            $("#restoreMultipleFlightModal").modal('hide');
                            $("#restore_multiple_flight_form")[0].reset();
                            toastr.success("Success", data.message, '');
                            $("." + action_from + "-selectAllCheckbox").prop('checked', false);
                            if (action_from == "Live") {
                                loadLiveFlights();
                            } else if (action_from == "Cancel") {
                                loadCancelFlights();
                            } else if (action_from == "AutoCreated") {
                                loadAutoCreatedlights();
                            } else if (action_from == "Remove") {
                                loadRemoveFlights();
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                            .responseJSON.message : "Failed to remove flight";
                        toastr.error("Error", errorMessage, '');
                    }
                });
            });
            //Restore Multiple Flights End

            //Restore Flight Begin
            $(document).on('click', '.restoreFlight', function() {
                var flight_id = $(this).attr('data-id');
                var flight_datetime = $(this).attr('data-date');
                var restore_from = $(this).attr('restore-from');
                var flight_info = $(this).attr('flight-info');
                $("#restore_heading").text('Restore Flight (' + flight_info + ')')
                $("#r_flight_id").val(flight_id);
                $("#r_flight_datetime").val(flight_datetime);
                $("#restore_from").val(restore_from);
                $('#restoreFlightModal').modal('show');
            });

            $("#restore_flight_form").submit(function(e) {
                e.preventDefault();
                var flight_id = $('#r_flight_id').val() ?? '';
                var flight_datetime = $('#r_flight_datetime').val() ?? '';
                var restore_from = $("#restore_from").val() ?? "";

                $.ajax({
                    url: "{{ route('flight-watch.restore_flight') }}",
                    method: 'POST',
                    data: {
                        'flight_datetime': flight_datetime,
                        'flight_id': flight_id,
                        'updated_by_id': "{{ \Auth::user()->id }}"
                    },
                    success: function(data) {
                        if (data.status == false) {
                            toastr.error("Error", data.message, '');
                        } else {
                            $("#restoreFlightModal").modal('hide');
                            $("#restore_flight_form")[0].reset();
                            toastr.success("Success", data.message, '');
                            if (restore_from == "Live") {
                                loadLiveFlights();
                            } else if (restore_from == "Cancel") {
                                loadCancelFlights();
                            } else if (restore_from == "Remove") {
                                loadRemoveFlights();
                            } else if (restore_from == "AutoCreated") {
                                loadAutoCreatedlights();
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                            .responseJSON.message : "Failed to remove flight";
                        toastr.error("Error", errorMessage, '');
                    }
                });
            });
            //Restore Flight End

            //Remove Flight Begin
            $(document).on('click', '.removeFlight', function() {
                var flight_id = $(this).attr('data-id');
                var flight_datetime = $(this).attr('data-date');
                var remove_from = $(this).attr('remove-from');
                var flight_info = $(this).attr('flight-info');
                $("#remove_heading").text('Remove Flight (' + flight_info + ')')
                $("#r_flight_id").val(flight_id);
                $("#r_flight_datetime").val(flight_datetime);
                $("#remove_from").val(remove_from);
                $('#removeFlightModal').modal('show');
                if (remove_from == "Live") {
                    $("#removal_reason").closest('.col-md-12 ps-14').find('.text-danger').show();
                    // $("#removal_reason").attr('', '');
                } else {
                    $("#removal_reason").closest('.col-md-12 ps-14').find('.text-danger').hide();
                    $("#removal_reason").removeAttr('');
                }
            });

            $("#remove_flight_form").submit(function(e) {
                e.preventDefault();
                var removal_reason = $('#removal_reason').val() ?? '';
                var flight_id = $('#r_flight_id').val() ?? '';
                var flight_datetime = $('#r_flight_datetime').val() ?? '';
                var remove_from = $("#remove_from").val() ?? "";

                $.ajax({
                    url: "{{ route('flight-watch.remove_flight') }}",
                    method: 'POST',
                    data: {
                        'flight_datetime': flight_datetime,
                        'flight_id': flight_id,
                        'removal_reason': removal_reason,
                        'updated_by_id': "{{ \Auth::user()->id }}"
                    },
                    success: function(data) {
                        if (data.status == false) {
                            toastr.error("Error", data.message, '');
                            // if (data.error_code == "error_exception") {
                            // } else {
                            //     $("#error_note_1").text(data.message);
                            // }
                        } else {
                            $("#removeFlightModal").modal('hide');
                            $("#remove_flight_form")[0].reset();
                            toastr.success("Success", data.message, '');
                            if (remove_from == "Live") {
                                loadLiveFlights();
                            } else if (remove_from == "Cancel") {
                                loadCancelFlights();
                            } else if (remove_from == "AutoCreated") {
                                loadAutoCreatedlights();
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                            .responseJSON.message : "Failed to remove flight";
                        toastr.error("Error", errorMessage, '');
                    }
                });

            });
            //Remove Flight End

            //Cancel Flight Begin
            $(document).on('click', '.cancelFlight', function() {
                var flight_id = $(this).attr('data-id');
                var flight_datetime = $(this).attr('data-date');
                var cancel_from = $(this).attr('cancel-from');
                var flight_info = $(this).attr('flight-info');
                $("#heading").text('Cancel Flight (' + flight_info + ')')
                $("#c_flight_id").val(flight_id);
                $("#c_flight_datetime").val(flight_datetime);
                $("#cancel_from").val(cancel_from);
                $('#cancelFlightModal').modal('show');
                if (cancel_from == "Live") {
                    $("#cancellation_reason").closest('.col-md-12 ps-14').find('.text-danger').show();
                    $("#cancellation_reason").attr('', '');

                    $("#cancellation_received_at").closest('.col-md-12 ps-14').find('.text-danger').show();
                    $("#cancellation_received_at").attr('', '');
                } else {
                    $("#cancellation_reason").closest('.col-md-12 ps-14').find('.text-danger').hide();
                    $("#cancellation_reason").removeAttr('');

                    $("#cancellation_received_at").closest('.col-md-12 ps-14').find('.text-danger').hide();
                    $("#cancellation_received_at").removeAttr('');
                }
            });

            $("#cancel_flight_form").submit(function(e) {
                e.preventDefault();
                // var form_fields =   $(this).serializeArray();
                // console.log(form_fields);

                var cancellation_reason = $('#cancellation_reason').val() ?? '';
                var cancellation_received_at = $('#cancellation_received_at').val() ?? '';
                var sod_completed = $('#sod_completed').prop('checked') ? 1 : '';;
                var flight_id = $('#c_flight_id').val() ?? '';
                var flight_datetime = $('#c_flight_datetime').val() ?? '';
                var cancel_from = $("#cancel_from").val() ?? "";

                $.ajax({
                    url: "{{ route('flight-watch.cancel_flight') }}",
                    method: 'POST',
                    data: {
                        'flight_datetime': flight_datetime,
                        'flight_id': flight_id,
                        'cancellation_reason': cancellation_reason,
                        'cancellation_received_at': cancellation_received_at,
                        'sod_completed': sod_completed,
                        'updated_by_id': "{{ \Auth::user()->id }}"
                    },
                    success: function(data) {
                        if (data.status == false) {
                            toastr.error("Error", data.message, '');
                            // if (data.error_code == "error_exception") {
                            // } else {
                            //     $("#error_note_1").text(data.message);
                            // }
                        } else {
                            $("#cancelFlightModal").modal('hide');
                            $("#cancel_flight_form")[0].reset();
                            toastr.success("", data.message, '');
                            if (cancel_from == "Live") {
                                loadLiveFlights();
                            } else if (cancel_from == "Remove") {
                                loadRemoveFlights();
                            } else if (cancel_from == "AutoCreated") {
                                loadAutoCreatedlights();
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                            .responseJSON.message : "Failed to cancel flight";
                        toastr.error("Error", errorMessage, '');
                    }
                });

            });
            //Cancel Flight End

        });
    </script>
@endpush
<script>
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
            let formattedNumber = itiInstance.getNumber(intlTelInputUtils.numberFormat.INTERNATIONAL).replace(
                /^\+?[0-9]{1,3}/, '');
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
    let emergencyContactNumberiti = initializeIntlTelInput(document.querySelector("#emergency_contact_number"),
        "#emergencyContactNumberHidden");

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

    $('input[type="file"]').change(function(e) {
        var file = e.target.files[0].name;
        var file_name = $(this).attr('data-filename');
        $('.' + file_name).append(file);
    });
</script>
<script>
    // $(document).ready(function() {
    //     var b_id = $('#city').val();
    //     // getDepartment(b_id);
    // });
    // $(document).on('change', 'select[name=city]', function() {
    //     var city = $(this).val();
    // });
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
                    $('#report_id').append('<option value="' + data.reportToPositionId + '" selected>' + data
                        .name_position + '</option>');
                } else {
                    $('#report_id').append('<option  value=""  selected>' + 'N/A' + '</option>');
                }
                if (data.alternate_name_position) {
                    $('#alternate_report_to').append('<option value="' + data.alternateReportToPositionId + '" selected>' + data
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

</script>

<script>
    jQuery(document).ready(function() {
        var now = new Date();
        var month = (now.getMonth() + 1).toString().padStart(2, '0');
        var day = now.getDate().toString().padStart(2, '0');
        var today = now.getFullYear() + '-' + month + '-' + day;
        jQuery('.current_date').val(today);
    });
    jQuery(document).ready(function() {
        function toggleFields() {
            if (jQuery('#contractor_yes').prop('checked')) {
                jQuery('#companyInput').hide();
                jQuery('#companySelect').show();
            } else {
                jQuery('#companyInput').show();
                jQuery('#companySelect').hide();
            }
        }

        toggleFields();

        jQuery('input[type="radio"][name="contractor"]').change(function() {
            toggleFields();
        });
    });
</script>

<style>
    .iti.iti--allow-dropdown.iti--separate-dial-code {
        width: 100% !important;
    }
</style>
