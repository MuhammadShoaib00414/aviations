<form method="POST" action="{{ route('hr.update.profile.details') }}" >
    @csrf
    <div class="card-body">
    <div class="row ps-18">
        <div class="col-lg-6 col-sm-6">
            <div class="row">
                <div class="col-4">
                    <label class="text-dark">{{ __('Tax Code') }}</label>
                </div>
                <div class="col-7">
                    <input class="input rounded h-30px" name="tax_code" type="text" id="tax_code"
                        value="{{ $userDetail->tax_code }}" autocomplete="off">

                </div>

            </div>
        </div>

        <div class="col-lg-6 col-sm-6 pe-0">
            <div class="row">
                <div class="col-4">
                    <label for="passport_no" class="text-dark">{{ __('Passport No') }}</label>
                </div>
                <div class="col-7">
                    <input class="input rounded h-30px" name="passport_no" type="text" id="passport_no"
                        value="{{ $userDetail->passport_no }}" autocomplete="passport_no">

                </div>

            </div>
        </div>

        <div class="col-lg-6 col-sm-6 mt-6">

            <div class="row">
                <div class="col-4">
                    {{ Form::label('passport_doi', __('Passport DOI'), ['class' => 'text-dark']) }}
                </div>
                <div class="col-7">
                    <div class="form-icon-user">
                        <input class="input rounded h-30px datetimepicker-input" name="passport_doi" type="text" id="passport_doi"
                               value="{{ $userDetail->passport_doi }}" autocomplete="passport_no">
                    </div>
                </div>

            </div>
        </div>

        <div class="col-lg-6 col-sm-6 mt-6 pe-0">
            <div class="row">
                <div class="col-4">
                    <label for="passport_dex" class="text-dark">{{ __('Passport DEX') }}</label>
                </div>
                <div class="col-7">
                    <input class="input rounded h-30px datetimepicker-input" name="passport_dex" type="text" id="passport_dex"
                        value="{{ $userDetail->passport_dex }}" autocomplete="passport_dex">

                </div>

            </div>
        </div>

        <div class="col-lg-6 col-sm-6 mt-6">
            <div class="row">
                <div class="col-4">
                    <label for="staff_no" class="text-dark">{{ __('Staff No') }}</label>
                </div>
                <div class="col-7">
                    <input class="input rounded h-30px" name="staff_no" type="text" id="staff_no"
                        value="{{ $userDetail->staff_no }}" autocomplete="staff_no">

                </div>

            </div>
        </div>

        <div class="col-lg-6 col-sm-6 mt-6 pe-0">
            <div class="row">
                <div class="col-4">
                    <label for="id_card_no" class="text-dark">{{ __('ID Card No') }}</label>
                </div>
                <div class="col-7">
                    <input class="input rounded h-30px" name="id_card_no" type="text" id="id_card_no"
                        value="{{ $userDetail->id_card_no }}" autocomplete="id_card_no">

                </div>

            </div>
        </div>

        <div class="col-lg-6 col-sm-6 mt-6">
            <div class="row">
                <div class="col-4">
                    <label for="cost_center" class="text-dark">{{ __('Cost Center') }}</label>
                </div>
                <div class="col-7">
                    <input class="input rounded h-30px" name="cost_center" type="text" id="cost_center"
                        value="{{ $userDetail->cost_center }}" autocomplete="cost_center">

                </div>

            </div>
        </div>

        <div class="col-lg-6 col-sm-6 mt-6 pe-0">
            <div class="row">
                <div class="col-4">
                    <label for="nationality" class="text-dark">{{ __('Nationality') }}</label>
                </div>
                <div class="col-7">
                    <input class="input rounded h-30px" name="nationality" type="text" id="nationality"
                        value="{{ $userDetail->nationality }}" autocomplete="nationality">

                </div>

            </div>
        </div>

        <div class="col-lg-6 col-sm-6 mt-6">
            <div class="row">
                <div class="col-4">
                    <label for="place_of_birth" class="text-dark">{{ __('Place of Birth') }}</label>
                </div>
                <div class="col-7">
                    <input class="input rounded h-30px" name="place_of_birth" type="text" id="place_of_birth"
                        value="{{ $userDetail->place_of_birth }}" autocomplete="place_of_birth">

                </div>

            </div>
        </div>

        <div class="col-lg-6 col-sm-6 mt-6 pe-0">
            <div class="row">
                <div class="col-4">
                    <label for="city" class="text-dark">{{ __('City') }}</label>
                </div>
                <div class="col-7">
                    <input class="input rounded h-30px" name="city" type="text" id="city"
                        value="{{ $userDetail->city }}" autocomplete="city">

                </div>

            </div>
        </div>


        <div class="col-lg-6 col-sm-6 mt-6">
            <div class="row">
                <div class="col-4">
                    <label for="min_hours" class="text-dark">{{ __('Min Hours') }}</label>
                </div>
                <div class="col-7">
                    <input class="input rounded h-30px " name="min_hours" type="text" id="min_hours"
                        value="{{ $userDetail->min_hours }}" autocomplete="min_hours">

                </div>

            </div>
        </div>

        <div class="col-lg-6 col-sm-6 mt-6 pe-0">
            <div class="row">
                <div class="col-4">
                    <label for="max_hours" class="text-dark">{{ __('Max Hours') }}</label>
                </div>
                <div class="col-7">
                    <input class="input rounded h-30px " name="max_hours" type="text" id="max_hours"
                        value="{{ $userDetail->max_hours }}" autocomplete="max_hours">

                </div>

            </div>
        </div>
        <div class="col-lg-6 col-sm-6 mt-6">
            <div class="row">
                <div class="col-4">
                    {{ Form::label('date_of_termination', __('Date Of Termination'), ['class' => 'text-dark']) }}
                </div>
                <div class="col-7">
                    <div class="form-icon-user">
                        <input class="input rounded h-30px datetimepicker-input" name="date_of_termination" type="text" id="date_of_termination"
                               value="{{ $userDetail->date_of_termination }}" autocomplete="max_hours">
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-sm-6 mt-6 pe-0">
            <div class="row">
                <div class="col-4">
                    <label for="reason_of_termination" class="text-dark">{{ __('Reason Of Termination') }}</label>
                </div>
                <div class="col-7">
                    <input class="input rounded h-30px " name="reason_of_termination" type="text"
                        id="reason_of_termination" value="{{ $userDetail->reason_of_termination }}"
                        autocomplete="reason_of_termination">
                </div>

            </div>
        </div>
        <div class="col-lg-6 col-sm-6 mt-6">
            <div class="row">
                <div class="col-4">
                    <label for="address" class="text-dark">{{ __('Address') }}</label>
                </div>
                <div class="col-7">
                    <textarea class="input rounded " name="address" type="text" id="address" rows="4"
                        value="{{ $userDetail->address }}" autocomplete="address"></textarea>

                </div>

            </div>
        </div>
        <div class="col-lg-6 col-sm-6 mt-6 pe-0">
            <div class="row">
                <div class="col-4">
                    <label for="preferred_days_off" class="text-dark">{{ __('Preferred Days Off') }}</label>
                </div>
                <div class="col-7">
                    <input class="input rounded h-30px " name="preferred_days_off" type="text"
                        id="preferred_days_off" value="{{ $userDetail->preferred_days_off }}"
                        autocomplete="preferred_days_off">
                </div>

            </div>
        </div>
        <input type="hidden" name="employee_id" value="{{ $EmployeeId}}">
        <input type="hidden" name="user_profile" value="profile_detail">
        @can('General Info Detail Create')
            <div class="col-lg-12 text-end pe-lg-11">
                <input type="submit" value="{{ __('Save Changes') }}" class="submitButton submitButton-green"
                    style="width: 8rem !important">
            </div>
        @endcan

    </div>


</div>
</form>
