<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <div class="d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#">Working Hours</a></li>
            </ul>
        </div>
    </div>

    <br>
    <div class="row">
        <div class="col-3">
            <br>
            @include('pages.apps.hr-module.hrm_setup')
        </div>
        <div class="col-8">

            <div class="tab-content tableStandard">
                <div class="tab-pane fade show active" id="Entitlements" role="tabpanel"
                    aria-labelledby="flightsTab-tab">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="all" role="tabpanel"
                            aria-labelledby="flightsTab-tab">


                            <div class="card">

                                {{ Form::open(['url' => 'hr/working-hours', 'method' => 'post']) }}
                                    <div class="modal-body">

                                    <div class="row">
                                        <div class="col-lg-12 col-md-12 col-sm-12">
                                            <div class="form-group">
                                                {{ Form::label('max_hour', __('Max Hour'), ['class' => 'form-label']) }}
                                                <div class="form-icon-user">
                                                    {{ Form::number('max_hour', $maxHour, ['class' => 'form-control', 'placeholder' => __('Enter Max Hour'), 'step' => '0.01']) }}
                                                </div>
                                                @error('max_hour')
                                                    <span class="invalid-max-hour" role="alert">
                                                        <strong class="text-danger">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-12 col-md-12 col-sm-12">
                                            <div class="form-group">
                                                {{ Form::label('min_hours', __('Min Hours'), ['class' => 'form-label']) }}
                                                <div class="form-icon-user">
                                                    {{ Form::number('min_hours', $minHours, ['class' => 'form-control', 'placeholder' => __('Enter Min Hours'), 'step' => '0.01']) }}
                                                </div>
                                                @error('min_hours')
                                                    <span class="invalid-min-hours" role="alert">
                                                        <strong class="text-danger">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="modal-footer">
                                    <input type="submit" value="{{ __('Update') }}" class="btn btn-primary">
                                </div>
                                {{ Form::close() }}

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


</x-default-layout>
