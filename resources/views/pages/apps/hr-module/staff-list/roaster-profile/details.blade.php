{{ Form::model($userDetail, ['route' => ['hr.update.account'], 'method' => 'post', 'enctype' => 'multipart/form-data']) }}
@csrf
<div class="card-body">
    <div class="row">
        <div class="col-lg-6 col-sm-6 mt-6">
            <div class="row">
                <div class="col-4">
                    <label class="text-nowrap text-dark" for="work_type">{{ __('Work Type') }}</label>
                </div>
                <div class="col-7 px-0">
                    <input class="input rounded h-30px" name="work_type" type="text" id="work_type"
                        placeholder="{{ __('Enter Work Type') }}" value="{{ $userDetail->work_type }}"
                        autocomplete="off" disabled>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-sm-6 mt-6">
            <div class="row">
                <div class="col-4">
                    {{ Form::label('department_id', __('Select Department'), ['class' => 'text-dark']) }}
                </div>
                <div class="col-7 px-0">
                    <div class="form-icon-user">
                        {{ Form::select('department_id', $departments, null, ['class' => 'input rounded h-30px department_id', 'placeholder' => 'Select Department', 'id' => 'department_id']) }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-sm-6 mt-6">
            <div class="row">
                <div class="col-4">
                    <label for="min_hours" class="text-dark">{{ __('Min Hours') }}</label>
                </div>
                <div class="col-7 px-0">
                    <input class="input rounded h-30px " name="min_hours" type="text" id="min_hours"
                        value="{{ $userDetail->min_hours }}" autocomplete="min_hours" disabled>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-sm-6 mt-6">
            <div class="row">
                <div class="col-4">
                    <label for="max_hours" class="text-dark">{{ __('Max Hours') }}</label>
                </div>
                <div class="col-7 px-0">
                    <input class="input rounded h-30px " name="max_hours" type="text" id="max_hours"
                        value="{{ $userDetail->max_hours }}" autocomplete="max_hours" disabled>

                </div>

            </div>
        </div>

    </div>


</div>
</form>