    {{-- <div class="card-header">
        <h5 class="mb-0">{{ __('Leave Entitlement') }}</h5>

    </div> --}}


    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{ __('Create New Leave') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>


            {{ Form::open(['url' => 'hr/account-assets', 'method' => 'post']) }}
            <div class="modal-body">


                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6">
                        <div class="form-group">
                            {{ Form::label('employee', __('Employee Name'), ['class' => 'form-label']) }}
                            <div class="form-icon-user">
                                {{-- select2 --}}
                                {{ Form::select('employee_id[]', $employeeassets, null, ['class' => 'form-control selected', 'required' => 'required']) }}
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6">
                        <div class="form-group">
                            {{ Form::label('name', __('Name'), ['class' => 'form-label']) }}
                            <div class="form-icon-user">
                                {{ Form::text('name', null, ['class' => 'form-control', 'placeholder' => __('Enter Asset Name')]) }}
                            </div>

                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="form-group">
                            {{ Form::label('amount', __('Amount'), ['class' => 'form-label']) }}
                            <div class="form-icon-user">
                                {{ Form::number('amount', '', ['class' => 'form-control', 'required' => 'required', 'step' => '0.01', 'placeholder' => __('Enter Amount')]) }}
                            </div>

                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="form-group">
                            {{ Form::label('vendor', __('Vendor'), ['class' => 'form-label']) }}
                            <div class="form-icon-user">
                                {{ Form::text('vendor', null, ['class' => 'form-control', 'placeholder' => __('Enter Asset vendor')]) }}
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="form-group">
                            {{ Form::label('purchase_date', __('Assigned Date'), ['class' => 'form-label']) }}
                            <div class="form-icon-user">
                                {{ Form::text('purchase_date', null, ['class' => 'form-control d_week current_date', 'required' => 'required', 'autocomplete' => 'off']) }}
                            </div>

                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="form-group">
                            {{ Form::label('supported_date', __('Support Until'), ['class' => 'form-label']) }}
                            <div class="form-icon-user">
                                {{ Form::text('supported_date', null, ['class' => 'form-control d_week current_date', 'required' => 'required', 'autocomplete' => 'off']) }}
                            </div>

                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="form-group">
                            {{ Form::label('asset_id', __('Asset ID'), ['class' => 'form-label']) }}
                            <div class="form-icon-user">
                                {{ Form::text('asset_id', null, ['class' => 'form-control', 'placeholder' => __('Enter Asset ID')]) }}
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="form-group">
                            {{ Form::label('category', __('Category'), ['class' => 'form-label']) }}
                            <div class="form-icon-user">
                                {{ Form::text('category', null, ['class' => 'form-control', 'placeholder' => __('Enter Category Name')]) }}
                            </div>

                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="form-group">
                            {{ Form::label('location', __('Location'), ['class' => 'form-label']) }}
                            <div class="form-icon-user">
                                {{ Form::text('location', null, ['class' => 'form-control', 'placeholder' => __('Enter location')]) }}
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="form-group">
                            {{ Form::label('Warranty', __('warranty'), ['class' => 'form-label']) }}
                            <div class="form-icon-user">
                                {{ Form::text('warranty', null, ['class' => 'form-control', 'placeholder' => __('Enter Warranty')]) }}
                            </div>

                        </div>
                    </div>

                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="form-group">
                            {{ Form::label('description', __('Description'), ['class' => 'form-label']) }}
                            <div class="form-icon-user">
                                {{ Form::textarea('description', null, ['class' => 'form-control', 'rows' => '3', 'placeholder' => __('Enter Description')]) }}
                            </div>

                        </div>
                    </div>


                </div>
            </div>
            <div class="modal-footer">
                <input type="button" value="Cancel" class="btn btn-light" data-bs-dismiss="modal">
                <input type="submit" value="{{ __('Create') }}" class="btn btn-primary">
            </div>
            {{ Form::close() }}


        </div>
    </div>
</div>
    <div class="card-body pt-2">
        <div class="row">
            <div class="col-md-2">
                {{-- <a data-url="{{ route('hr.account-assets.create') }}" data-ajax-popup="true"
                    data-title="{{ __('Create Assets') }}" data-size="lg" data-bs-toggle="tooltip" title=""
                    class="rounded border-0 py-2 mt-1 px-3 fw-semibold text-dark bg-body-secondary"
                    data-bs-original-title="{{ __('Create') }}">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add Asset
                </a> --}}
                <div class="mb-5" style="float: inline-end;">
                    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                        data-bs-target="#exampleModal">
                        <span class="rounded me-1 text-white py-1 px-2 greenBtn mb-2">+</span> Add Asset
                    </button>
                </div>

            </div>
            <div class="col pb-1">
                <div class="d-flex justify-content-end">
                    <a href="{{ route('hr.employee.export') }}" data-bs-toggle="tooltip" data-bs-placement="top"
                        data-bs-original-title="{{ __('Export') }}" class="btn btn-sm btn-primary">
                        <i class="ti ti-file-export"></i> Export Report
                    </a>

                    <a href="#" data-url="{{ route('hr.employee.file.import') }}" data-ajax-popup="true"
                        data-title="{{ __('Import  Employee CSV File') }}" data-bs-toggle="tooltip" title=""
                        class="btn btn-sm btn-primary ms-2" data-bs-original-title="{{ __('Import') }}">
                        <i class="ti ti-file"></i> Import Report
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12">

                <div class="card-header card-body table-border-style">
                    {{-- <h5></h5> --}}
                    <div class="table-responsive">
                        <table class="table tableStandard" id="pc-dt-simple6">
                            <thead>
                                <tr>
                                    <th class="px-4 py-1"> {{ __('Name') }}</th>
                                    <th class="px-4 py-1">{{ __('Name') }}</th>
                                    <th class="px-4 py-1"> {{ __('Assigned Date') }}</th>
                                    <th class="px-4 py-1"> {{ __('Support Until') }}</th>
                                    <th class="px-4 py-1"> {{ __('Asset ID') }}</th>
                                    <th class="px-4 py-1"> {{ __('Amount') }}</th>
                                    <th class="px-4 py-1"> {{ __('Description') }}</th>
                                    @if (Gate::check('Edit Assets') || Gate::check('Delete Assets'))
                                        <th class="px-4 py-1" width="200px">{{ __('Action') }}</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($leaves as $leave)
                                    @if ($leave->status == 'Pending')
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse(\Auth::user()->dateFormat($leave->created_at))->format('Y') }}
                                            </td>


                                            <td>0</td>
                                            <td>{{ !empty($leave->leave_type_id) ? $leave->leaveType->title : '' }}
                                            <td>{{ $leave->total_leave_days }}</td>
                                            <td>0</td>
                                            <td>{{ $leave->leaveType->days }}</td>


                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
