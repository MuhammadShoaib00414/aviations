    {{-- <div class="card-header">
        <h5 class="mb-0">{{ __('Leave Request') }}</h5>

    </div> --}}
    <div class="card-body pt-2">
        <div class="row ">
            <div class="col ">

                <a href="#" data-url="" data-title="{{ __('Apply for Leave') }}" data-size="lg"
                data-bs-toggle="modal" data-bs-target="#exampleModal" class="submitButton pt-2 ps-2"
                data-bs-toggle="tooltip" data-bs-original-title="{{ __('Apply for Leave') }}" style="width: 7rem">
                {{-- <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span> --}}
               Apply For Leave
            </a>
            </div>
            <div class="col">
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
                                    <th class="px-4 py-1">{{ __('Year') }}</th>
                                    <th class="px-4 py-1">{{ __('Entitlement (Days)') }}</th>
                                    <th class="px-4 py-1">{{ __('Leave Type') }}</th>
                                    <th class="px-4 py-1">{{ __('Pandding (Days)') }}</th>
                                    <th class="px-4 py-1">{{ __('Used (Days)') }}</th>
                                    <th class="px-4 py-1">{{ __('Balance (Days)') }}</th>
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
