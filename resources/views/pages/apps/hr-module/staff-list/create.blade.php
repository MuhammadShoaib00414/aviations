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
                            <div class="card-header min-h-30px py-3 ">
                                <h5 class="mb-0">{{ __('Personal Detail') }}</h5>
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
                                                    {{ Form::text('dob', null, ['class' => 'input h-25px rounded d_week current_date datepicker', 'id' => 'datepicker', 'autocomplete' => 'off']) }}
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
                                                    {{ Form::number('max_hours', $maxHour, ['class' => 'input h-25px rounded', 'placeholder' => __('Enter Max Hours'), 'step' => '0.01']) }}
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
                                                {!! Form::label('gender', __('Gender'), ['class' => 'text-dark']) !!} <span class="text-danger pl-1"> *</span>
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


                                    <div class="col-12 ps-14 my-2" style="display: none;">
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
                                                        'required' => 'required',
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
                            <div class="card-header min-h-30px py-3 ">
                                <h5 class="mb-0">{{ __('Company Detail') }}</h5>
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

                                    {{-- <div class="col-md-12 ps-14 mt-4">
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
                                    </div> --}}

                                    <div class="col-md-12 ps-14 mt-4">
                                        <div class="row">
                                            <div class="col-5">
                                                {{ Form::label('designation_id', __('Select Position'), ['class' => 'text-dark']) }}
                                            </div>
                                            <div class="col-5 px-0">
                                                <div class="form-icon-user">
                                                    <select name="designation_id" id="designation_id"
                                                        class="input h-25px rounded">
                                                        <option value=""> {{ __('Select Position') }} </option>
                                                    </select>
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
                                                        <option value=""> {{ __('Select Report To') }} </option>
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
                                                    <input type="text" class="input h-25px rounded" name="city"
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
@endpush
<script>
    jQuery(document).ready(function() {

        // Optionally set current date
        var now = new Date();
        var month = (now.getMonth() + 1).toString().padStart(2, '0');
        var day = now.getDate().toString().padStart(2, '0');
        var today = now.getFullYear() + '-' + month + '-' + day;
        $('#datepicker').val(today);
    });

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
    function getpositions(did) {
        $.ajax({
            url: '{{ route('hr.getPositions') }}',
            type: 'GET',
            data: {
                "department_id": did,
                "_token": "{{ csrf_token() }}",
            },
            success: function(data) {
                $('#designation_id').empty().append(
                    '<option value="">{{ __('Select Position') }}</option>');

                if (data.length > 0) {
                    $.each(data, function(key, value) {
                        $('#designation_id').append('<option value="' + value.id + '">' + value
                            .name + '</option>');
                    });
                } else {
                    // Clear the "Reports To" and "Alternate Reports To" if no positions are available
                    $('#report_id').empty().append('<option value="">{{ __('N/A') }}</option>');
                    $('#alternate_report_to').empty().append(
                        '<option value="">{{ __('N/A') }}</option>');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching positions:', error);
            }
        });
    }

    function getReportsto(did) {
        if (did) {
            $.ajax({
                url: '{{ route('hr.getreportouser') }}',
                type: 'GET',
                data: {
                    "designation_id": did,
                    "_token": "{{ csrf_token() }}",
                },
                success: function(data) {
                    $('#report_id').empty();
                    $('#alternate_report_to').empty();
                    if (data.name_position) {
                        $('#report_id').append('<option value="' + data.reportToPositionId + '" selected>' +
                            data.name_position + '</option>');
                    } else {
                        $('#report_id').append('<option value="" selected>{{ __('N/A') }}</option>');
                    }
                    if (data.alternate_name_position) {
                        $('#alternate_report_to').append('<option value="' + data
                            .alternateReportToPositionId + '" selected>' + data
                            .alternate_name_position + '</option>');
                    } else {
                        $('#alternate_report_to').append(
                            '<option value="" selected>{{ __('N/A') }}</option>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching report to users:', error);
                }
            });
        } else {
            // Clear "Reports To" and "Alternate Reports To" if no valid position is selected
            $('#report_id').empty().append('<option value="" selected>{{ __('N/A') }}</option>');
            $('#alternate_report_to').empty().append('<option value="" selected>{{ __('N/A') }}</option>');
        }
    }

    $(document).ready(function() {
        var department_id = $('.department_id').val();
        if (department_id) {
            getpositions(department_id);
        }
    });

    $(document).on('change', 'select[name=department_id]', function() {
        var department_id = $(this).val();
        getpositions(department_id);
    });

    $(document).on('change', 'select[name=designation_id]', function() {
        var designation_id = $(this).val();
        getReportsto(designation_id);
    });
</script>

<script>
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
