@php
    $employees = \App\Models\HRM\Employee::where('created_by', '=', \Auth::user()->id)->first();
    $leavetypes = \App\Models\HRM\LeaveType::get();
@endphp
{{-- <div class="card-header">
        <h5 class="mb-0">{{ __('Manage Assets') }}</h5>

    </div> --}}
<div class="card-body pt-2">
    <div class="row">
        <div class="col">
            <a data-url="{{ route('hr.account-assets.create') }}" data-ajax-popup="true"
            data-title="{{ __('Create Assets') }}" data-size="lg" data-bs-toggle="tooltip" title=""
            class="rounded border-0 py-2 mt-1 px-3 fw-semibold text-dark bg-body-secondary" data-bs-original-title="{{ __('Create') }}">
            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
            Add Asset
        </a>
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
            <div class="cards">
                <div class="card-header card-body table-border-style">
                    {{-- <h5></h5> --}}
                    <div class="table-responsive">
                        <table class="table tableStandard" id="pc-dt-simple4">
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
                                @foreach ($assets as $asset)
                                    <tr>
                                        <td>{{ $asset->name }}</td>
                                        <td>
                                            <div class="avatar-group">
                                                @foreach ($asset->users($asset->employee_id) as $user)
                                                    <a href="#"
                                                        class="avatar rounded-circle avatar-sm avatar-group">
                                                        <img alt=""
                                                            @if (!empty($user->avatar)) src="{{ $profile . '/' . $user->avatar }}" @else src="{{ asset('/storage/uploads/avatar/avatar.png') }}" @endif
                                                            data-original-title="{{ !empty($user) ? $user->name : '' }}"
                                                            data-bs-toggle="tooltip" height="30px" width="30px"
                                                            style="border-radius:50%                "
                                                            data-original-title="{{ !empty($user) ? $user->name : '' }}"
                                                            class="">
                                                    </a>
                                                @endforeach
                                            </div>

                                        </td>
                                        {{--  <td><img src="{{ $profile .'avatar.png' }}" alt="" height="30px" width="30px"></td>  --}}
                                        <td>{{ \Auth::user()->dateFormat($asset->purchase_date) }}
                                        </td>
                                        <td>
                                            {{ \Auth::user()->dateFormat($asset->supported_date) }}</td>
                                        <td>{{ $asset->asset_id }}</td>
                                        <td>{{ \Auth::user()->priceFormat($asset->amount) }}</td>
                                        <td>{{ $asset->description }}</td>
                                        <td class="Action">
                                            <span>
                                                @can('Edit Assets')
                                                    <div class="action-btn bg-info ms-2">
                                                        <a href="#" data-size="lg"
                                                            class="mx-3 btn btn-sm  align-items-center"
                                                            data-url="{{ route('account-assets.edit', $asset->id) }}"
                                                            data-ajax-popup="true" data-size="md" data-bs-toggle="tooltip"
                                                            title="" data-title="{{ __('Edit Assets') }}"
                                                            data-bs-original-title="{{ __('Edit') }}">
                                                            <i class="ti ti-pencil text-white"></i>
                                                        </a>
                                                    </div>
                                                @endcan

                                                @can('Delete Assets')
                                                    <div class="action-btn bg-danger ms-2">
                                                        {!! Form::open([
                                                            'method' => 'DELETE',
                                                            'route' => ['account-assets.destroy', $asset->id],
                                                            'id' => 'delete-form-' . $asset->id,
                                                        ]) !!}
                                                        <a href="#"
                                                            class="mx-3 btn btn-sm  align-items-center bs-pass-para"
                                                            data-bs-toggle="tooltip" title=""
                                                            data-bs-original-title="Delete" aria-label="Delete"><i
                                                                class="ti ti-trash text-white "></i></a>
                                                        </form>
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
    <div class="row d-none">
        <div class="col-xl-12">

            <div class="card-header card-body table-border-style">
                {{-- <h5></h5> --}}
                <div class="table-responsive">
                    <table class="table" id="pc-dt-simple4">
                        <thead>
                            <tr>
                                <th class="px-4 py-1">{{ __('No') }}</th>
                                <th class="px-4 py-1">{{ __('Name') }}</th>
                                <th class="px-4 py-1">{{ __('Images') }}</th>
                                <th class="px-4 py-1">{{ __('Asset ID') }}</th>
                                <th class="px-4 py-1">{{ __('Assigned Date') }}</th>
                                <th class="px-4 py-1">{{ __('Assignee') }}</th>
                                <th class="px-4 py-1">{{ __('Action)') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>John Doe</td>
                                <td><img src="http://127.0.0.1:8000/storage/uploads/avatar//avatar.png"
                                        class="header-avtar" style="width: 20%; border-radius:50%" alt="Image 1"></td>
                                <td>ASSET001</td>
                                <td>2024-04-25</td>
                                <td>Alice Smith</td>
                                <td>
                                    <button class="btn btn-sm btn-primary">View</button>
                                    <!-- Actions for record 1 -->
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Jane Smith</td>
                                <td><img src="http://127.0.0.1:8000/storage/uploads/avatar//avatar.png"
                                        class="header-avtar" style="width: 20%; border-radius:50%" alt="Image 2"></td>
                                <td>ASSET002</td>
                                <td>2024-04-26</td>
                                <td>Bob Johnson</td>
                                <td>
                                    <!-- Actions for record 2 -->
                                </td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Michael Johnson</td>
                                <td><img src="http://127.0.0.1:8000/storage/uploads/avatar//avatar.png"
                                        class="header-avtar" style="width: 20%; border-radius:50%" alt="Image 3">
                                </td>
                                <td>ASSET003</td>
                                <td>2024-04-27</td>
                                <td>Eve Williams</td>
                                <td>
                                    <!-- Actions for record 3 -->
                                </td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>Sarah Williams</td>
                                <td><img src="http://127.0.0.1:8000/storage/uploads/avatar//avatar.png"
                                        class="header-avtar" style="width: 20%; border-radius:50%" alt="Image 4">
                                </td>
                                <td>ASSET004</td>
                                <td>2024-04-28</td>
                                <td>Charlie Brown</td>
                                <td>
                                    <!-- Actions for record 4 -->
                                </td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>David Brown</td>
                                <td><img src="http://127.0.0.1:8000/storage/uploads/avatar//avatar.png"
                                        class="header-avtar" style="width: 20%; border-radius:50%" alt="Image 5">
                                </td>
                                <td>ASSET005</td>
                                <td>2024-04-29</td>
                                <td>Fiona Taylor</td>
                                <td>
                                    <!-- Actions for record 5 -->
                                </td>
                            </tr>


                        </tbody>
                    </table>
                </div>
            </div>
        </div>


    </div>
</div>
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{ __('Create New Leave') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            {{ Form::open(['url' => 'leave', 'method' => 'post', 'enctype' => 'multipart/form-data']) }}
            <div class="modal-body">


                {!! Form::hidden('employee_id', !empty($employees) ? $employees->id : 0, ['id' => 'employee_id']) !!}
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            {{ Form::label('leave_type_id', __('Leave Type*'), ['class' => 'col-form-label']) }}
                            <select name="leave_type_id" id="leave_type_id" class="form-control select">
                                <option value="">{{ __('Select Leave Type') }}</option>
                                @foreach ($leavetypes as $leave)
                                    <option value="{{ $leave->id }}">{{ $leave->title }} (<p
                                            class="float-right pr-5">
                                            {{ $leave->days }}</p>)</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row pb-2">
                    <div class="col-lg-6 col-md-12">
                        <div class="form-group mb-0">
                            {{ Form::label('profile', __('Attach Document'), ['class' => 'col-form-label']) }}

                            <input type="file" class="form-control" id="profile" name="profile" />

                        </div>
                    </div>
                </div>
                <div class="row" id="modal-body">
                    <div class="col-md-6">
                        <div class="form-group">
                            {{ Form::label('start_date', __('Start Date'), ['class' => 'col-form-label']) }}
                            {{ Form::text('start_date', null, ['class' => 'form-control d_week current_date', 'autocomplete' => 'off', 'id' => 'start_date']) }}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            {{ Form::label('end_date', __('End Date'), ['class' => 'col-form-label']) }}
                            {{ Form::text('end_date', null, ['class' => 'form-control d_week current_date', 'autocomplete' => 'off', 'id' => 'end_date']) }}
                        </div>
                    </div>
                </div>
                <div class="row" id="modal-body">
                    <div class="col-md-12">
                        <div class="form-group">
                            {{ Form::label('total_days', __('Total Days'), ['class' => 'col-form-label']) }}
                            <input type="text" id="total_days" class="form-control " readonly>
                        </div>
                    </div>
                </div>



                @if (isset($setting['is_enabled']) && $setting['is_enabled'] == 'on')
                    <div class="form-group col-md-6">
                        {{ Form::label('synchronize_type', __('Synchroniz in Google Calendar ?'), ['class' => 'form-label']) }}
                        <div class=" form-switch">
                            <input type="checkbox" class="form-check-input mt-2" name="synchronize_type"
                                id="switch-shadow" value="google_calender">
                            <label class="form-check-label" for="switch-shadow"></label>
                        </div>
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn  btn-light" data-bs-dismiss="modal">{{ __('Close') }}</button>
                <input type="submit" value="{{ __('Create') }}" class="btn  btn-primary">
            </div>
            {{ Form::close() }}
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        var now = new Date();
        var month = (now.getMonth() + 1);
        var day = now.getDate();
        if (month < 10) month = "0" + month;
        if (day < 10) day = "0" + day;
        var today = now.getFullYear() + '-' + month + '-' + day;
        $('.current_date').val(today);
    });
    $(document).ready(function() {
        setTimeout(() => {
            var employee_id = $('#employee_id').val();
            if (employee_id) {
                $('#employee_id').trigger('change');
            }
        }, 100);
    });
    $(document).ready(function() {
        function calculateTotalDays() {
            var startDate = $('#start_date').val();
            var endDate = $('#end_date').val();

            if (startDate && endDate) {
                var start = new Date(startDate);
                var end = new Date(endDate);
                if (startDate > endDate) {
                    alert(
                        "The start date cannot be later than the end date. Please choose a valid date range."
                    );
                } else {
                    // Optionally, you can add code here if the dates are valid (e.g., submit a form)
                    // alert("Dates are valid!");
                }


                if (!isNaN(start) && !isNaN(end)) {
                    var timeDiff = end - start;
                    var daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24)) +
                        1; // Add 1 to include the end date in the count
                    $('#total_days').val(daysDiff);
                } else {
                    $('#total_days').val('');
                }
            } else {
                $('#total_days').val('');
            }
        }

        $('#start_date, #end_date , #modal-body').click(function() {
            console.log('ds');
            calculateTotalDays();
        });
    });
</script>
