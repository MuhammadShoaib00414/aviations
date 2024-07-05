{{-- <div class="card-header">
    <h5 class="mb-0">{{ __('Profile Details') }}</h5>
</div> --}}
{{ Form::model($userDetail, ['route' => ['hr.update.account'], 'method' => 'post', 'enctype' => 'multipart/form-data']) }}
@csrf
<div class="card-body">
    <div class="row">
        <div class="col-lg-6 col-sm-6">
            <div class="row">
                <div class="col-5">
                    <label class="text-dark">{{ __('Tax Code') }}</label>
                </div>
                <div class="col-7 px-0">
                    <input class="input rounded h-25px" name="tax_code" type="text" id="tax_code"
                    value="{{ $userDetail->tax_code }}" autocomplete="off">

                </div>

            </div>
        </div>

        <div class="col-lg-6 col-sm-6">
            <div class="row">
                <div class="col-5">
                    <label for="passport_no" class="text-dark">{{ __('Passport No') }}</label>
                </div>
                <div class="col-7 px-0">
                    <input class="input rounded h-25px" name="passport_no" type="text" id="passport_no"
                    value="{{ $userDetail->passport_no }}" autocomplete="passport_no">

                </div>

            </div>
        </div>

        {{-- <div class="col-lg-6 col-sm-6 mt-4">
            <div class="row">
                <div class="col-5">
                    name="passport_doi" type="date" id="passport_doi"
                </div>
                <div class="col-7 px-0">
                    <label for="passport_doi"
                    <input class="input rounded h-25px current_dates"

                </div>
                class="text-dark">{{ __('Passport DOI') }}</label>
              value="{{ $userDetail->passport_doi }}"
                    autocomplete="passport_doi">

            </div>
        </div> --}}

        <div class="col-lg-6 col-sm-6 mt-4">

            <div class="row">
                <div class="col-5">
                    {{ Form::label('passport_doi', __('Passport DOI'), ['class' => 'text-dark']) }}
                </div>
                <div class="col-7 px-0">
                    <div class="form-icon-user">
                        {{ Form::text('passport_doi', null, ['class' => 'input rounded h-25px d_week current_date datepicker', 'autocomplete' => 'off']) }}
                    </div>
                </div>

            </div>
        </div>

        <div class="col-lg-6 col-sm-6 mt-4">
            <div class="row">
                <div class="col-5">
                    <label for="passport_dex" class="text-dark">{{ __('Passport DEX') }}</label>
                </div>
                <div class="col-7 px-0">
                    <input class="input rounded h-25px " name="passport_dex" type="text" id="passport_dex"
                    value="{{ $userDetail->passport_dex }}" autocomplete="passport_dex">

                </div>

            </div>
        </div>

        <div class="col-lg-6 col-sm-6 mt-4">
            <div class="row">
                <div class="col-5">
                    <label for="staff_no" class="text-dark">{{ __('Staff No') }}</label>
                </div>
                <div class="col-7 px-0">
                    <input class="input rounded h-25px" name="staff_no" type="text" id="staff_no"
                    value="{{ $userDetail->staff_no }}" autocomplete="staff_no">

                </div>

            </div>
        </div>

        <div class="col-lg-6 col-sm-6 mt-4">
            <div class="row">
                <div class="col-5">
                    <label for="id_card_no" class="text-dark">{{ __('ID Card No') }}</label>
                </div>
                <div class="col-7 px-0">
                    <input class="input rounded h-25px" name="id_card_no" type="text" id="id_card_no"
                    value="{{ $userDetail->id_card_no }}" autocomplete="id_card_no">

                </div>

            </div>
        </div>

        <div class="col-lg-6 col-sm-6 mt-4">
            <div class="row">
                <div class="col-5">
                    <label for="cost_center" class="text-dark">{{ __('Cost Center') }}</label>
                </div>
                <div class="col-7 px-0">
                    <input class="input rounded h-25px" name="cost_center" type="text" id="cost_center"
                    value="{{ $userDetail->cost_center }}" autocomplete="cost_center">

                </div>

            </div>
        </div>

        <div class="col-lg-6 col-sm-6 mt-4">
            <div class="row">
                <div class="col-5">
                    <label for="nationality" class="text-dark">{{ __('Nationality') }}</label>
                </div>
                <div class="col-7 px-0">
                    <input class="input rounded h-25px" name="nationality" type="text" id="nationality"
                    value="{{ $userDetail->nationality }}" autocomplete="nationality">

                </div>

            </div>
        </div>

        <div class="col-lg-6 col-sm-6 mt-4">
            <div class="row">
                <div class="col-5">
                    <label for="place_of_birth" class="text-dark">{{ __('Place of Birth') }}</label>
                </div>
                <div class="col-7 px-0">
                    <input class="input rounded h-25px" name="place_of_birth" type="text" id="place_of_birth"
                    value="{{ $userDetail->place_of_birth }}" autocomplete="place_of_birth">

                </div>

            </div>
        </div>

        <div class="col-lg-6 col-sm-6 mt-4">
            <div class="row">
                <div class="col-5">
                    <label for="city" class="text-dark">{{ __('City') }}</label>
                </div>
                <div class="col-7 px-0">
                    <input class="input rounded h-25px" name="city" type="text" id="city"
                    value="{{ $userDetail->city }}" autocomplete="city">

                </div>

            </div>
        </div>

        <div class="col-lg-6 col-sm-6 mt-4">
            <div class="row">
                <div class="col-5">
                    <label for="address" class="text-dark">{{ __('Address') }}</label>
                </div>
                <div class="col-7 px-0">
                    <input class="input rounded h-25px " name="address" type="text" id="address"
                    value="{{ $userDetail->address }}" autocomplete="address">

                </div>

            </div>
        </div>

        <div class="col-lg-6 col-sm-6 mt-4">
            <div class="row">
                <div class="col-5">
                    <label for="min_hours" class="text-dark">{{ __('Min Hours') }}</label>
                </div>
                <div class="col-7 px-0">
                    <input class="input rounded h-25px " name="min_hours" type="text" id="min_hours"
                    value="{{ $userDetail->min_hours }}" autocomplete="min_hours">

                </div>

            </div>
        </div>

        <div class="col-lg-6 col-sm-6 mt-4">
            <div class="row">
                <div class="col-5">
                    <label for="max_hours" class="text-dark">{{ __('Max Hours') }}</label>
                </div>
                <div class="col-7 px-0">
                    <input class="input rounded h-25px " name="max_hours" type="text" id="max_hours"
                    value="{{ $userDetail->max_hours }}" autocomplete="max_hours">

                </div>

            </div>
        </div>
        <div class="col-lg-6 col-sm-6 mt-4">
            <div class="row">
                <div class="col-5">
                    {{ Form::label('date_of_termination', __('Date Of Termination'), ['class' => 'text-dark']) }}
                </div>
                <div class="col-7 px-0">
                    <div class="form-icon-user">
                        {{ Form::text('date_of_termination', null, ['class' => 'input rounded h-25px d_week current_date datepicker', 'autocomplete' => 'off']) }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-sm-6 mt-4">
            <div class="row">
                <div class="col-5">
                    <label for="reason_of_termination" class="text-dark">{{ __('Reason Of Termination') }}</label>
                </div>
                <div class="col-7 px-0">
                    <input class="input rounded h-25px " name="reason_of_termination" type="text"
                    id="reason_of_termination" value="{{ $userDetail->reason_of_termination }}"
                    autocomplete="reason_of_termination">
                </div>

            </div>
        </div>

        <div class="col-lg-6 col-sm-6 mt-4">
            <div class="row">
                <div class="col-5">
                    <label for="preferred_days_off" class="text-dark">{{ __('Preferred Days Off') }}</label>
                </div>
                <div class="col-7 px-0">
                    <input class="input rounded h-25px " name="preferred_days_off" type="text"
                    id="preferred_days_off" value="{{ $userDetail->preferred_days_off }}"
                    autocomplete="preferred_days_off">
                </div>

            </div>
        </div>
        <input type="hidden" name="email" id="email" value="{{ $userDetail->email }}">
        <input type="hidden" name="user_profile" value="profile_detail">
        <div class="col-lg-12 text-end mt-4">
            <input type="submit" value="{{ __('Save Changes') }}"
            class="submitButton" style="width: 7rem !important">
        </div>
    </div>


</div>
</form>
{{-- <div class="card-header">
    <h5 class="mb-0">{{ __('Profile Details') }}</h5>
</div> --}}

