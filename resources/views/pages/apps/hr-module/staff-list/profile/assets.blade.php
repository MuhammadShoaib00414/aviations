    {{-- <div class="card-header">
        <h5 class="mb-0">{{ __('Leave Entitlement') }}</h5>

    </div> --}}


    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{ __('Create New Asset') }}</h5>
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
                                {{-- {{ Form::text('purchase_date', null, ['class' => 'form-control d_week current_date datepicker', 'required' => 'required', 'autocomplete' => 'off']) }} --}}
                                {{ Form::text('purchase_date', null, ['class' => 'input rounded h-25px d_week current_date datepicker', 'autocomplete' => 'off']) }}
                            </div>

                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="form-group">
                            {{ Form::label('supported_date', __('Support Until'), ['class' => 'form-label']) }}
                            <div class="form-icon-user">
                                {{-- {{ Form::text('supported_date', null, ['class' => 'form-control d_week current_date datepicker', 'required' => 'required', 'autocomplete' => 'off']) }} --}}
                                {{ Form::text('supported_date', null, ['class' => 'input rounded h-25px d_week current_date datepicker', 'autocomplete' => 'off']) }}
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
                                    {{-- <th class="px-4 py-1">{{ __('Name') }}</th> --}}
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
                                {{-- @foreach ($leaves as $leave)
                                    @if ($leave->status == 'Pending')
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse(\Auth::user()->dateFormat($leave->created_at))->format('Y') }}
                                            </td>


                                            <td>0</td>
                                            <td>{{ !empty($leave->leave_type_id) ? $leave->leaveType->title : '' }}</td>
                                            <td>{{ $leave->total_leave_days }}</td>
                                            <td>0</td>
                                            <td>{{ $leave->leaveType->days }}</td>


                                        </tr>
                                    @endif
                                @endforeach --}}
                                
                                
                                @foreach ($assets as $asset)
                                <tr>
                                    <td>{{ $asset->name }}</td>
                                    {{-- <td>
                                        <div class="avatar-group">
                                            @foreach($asset->users($asset->employee_id) as $user)
                                                <a href="#" class="avatar rounded-circle avatar-sm avatar-group">
                                                    <img alt="" @if(!empty($user->avatar)) src="{{$profile.'/'.$user->avatar}}" @else src="{{asset('/storage/uploads/avatar/avatar.png')}}" @endif data-original-title="{{(!empty($user)?$user->name:'')}}" data-bs-toggle="tooltip" height="30px" width="30px" style="border-radius:50%                " data-original-title="{{(!empty($user)?$user->name:'')}}" class="">
                                                </a>
                                            @endforeach
                                        </div>
                                        <div class="avatar-group">
                                                <a href="#" class="avatar rounded-circle avatar-sm avatar-group">
                                                    <img alt="" src="{{!empty($asset->employee->user->avatar) ? $profile.'/'.$user->avatar : asset('/storage/uploads/avatar/avatar.png')}}" data-original-title="{{(!empty($user)?$user->name:'')}}" data-bs-toggle="tooltip" height="30px" width="30px" style="border-radius:50%">
                                                </a>
                                        </div>

                                    </td> --}}
                                    {{--  <td><img src="{{ $profile .'avatar.png' }}" alt="" height="30px" width="30px"></td>  --}}
                                    <td>{{ \Auth::user()->dateFormat($asset->purchase_date) }}
                                    </td>
                                    <td>
                                        {{ \Auth::user()->dateFormat($asset->supported_date)  }}</td>
                                        <td>{{$asset->asset_id}}</td>
                                    <td>{{ \Auth::user()->priceFormat($asset->amount) }}</td>
                                    <td>{{ $asset->description }}</td>
                                    <td class="Action">
                                        <span>
                                            @can('Edit Assets')
                                                <div class="action-btn bg-info ms-2">
                                                    <a href="#" data-size="lg" class="mx-3 btn btn-sm  align-items-center"
                                                        data-url="{{ route('hr.account-assets.edit', $asset->id) }}"
                                                        data-ajax-popup="true" data-size="md" data-bs-toggle="tooltip" title=""
                                                        data-title="{{ __('Edit Assets') }}"
                                                        data-bs-original-title="{{ __('Edit') }}">
                                                        <i class="fa fa-pencil text-white"></i>
                                                    </a>
                                                </div>
                                            @endcan

                                            @can('Delete Assets')
                                                
                                                <div class="action-btn bg-danger ms-2">
                                                    {{ Form::open(['method' => 'DELETE', 'route' => ['hr.account-assets.destroy', $asset->id], 'id' => 'delete-form-' . $asset->id]) }}
                                                    <a href="#" class="mx-3 btn btn-sm align-items-center bs-pass-para" data-bs-toggle="tooltip" title="{{ __('Delete') }}" onclick="event.preventDefault(); if(confirm('Are you sure you want to delete this asset?')) document.getElementById('delete-form-{{ $asset->id }}').submit();">
                                                        <i class="fa fa-trash text-white"></i>
                                                    </a>
                                                    {{ Form::close() }}
                                                </div>
                                            @endcan
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
