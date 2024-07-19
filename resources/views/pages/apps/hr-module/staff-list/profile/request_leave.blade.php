    {{-- <div class="card-header">
        <h5 class="mb-0">{{ __('Leave Request') }}</h5>

    </div> --}}
    <div class="card-body pt-2">
        <div class="row ">
            <div class="col ">

                <button data-url="" data-title="{{ __('Apply for Leave') }}" data-size="lg"
                    data-bs-toggle="modal" data-bs-target="#applyLeave" class="submitButton"
                    data-bs-toggle="tooltip" data-bs-original-title="{{ __('Apply for Leave') }}" style="width: 10rem">
                    {{-- <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span> --}}
                    Apply For Leave
            </button>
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
    <div class="modal fade" id="applyLeave" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-ligh" id="editEmailGroupLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Apply for Leave
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-150px">Leave Type</label>
                            <div class="input-group ms-6">
                                <select type="text" class="input rounded">
                                    <option selected="" disabled="">Select Leave
                                        Type</option>
                                    <option value="1">Leave Type 1</option>
                                    <option value="2">Leave Type 2</option>
                                    <option value="3">Leave Type 3</option>
                                    <option value="4">Leave Type 4</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">Attach Document</label>
                            <div class="input-group">
                                <input id="file" name="file" type="file" class="rounded input">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-125px">Period</label>
                            <label class=" ">From</label>
                            <div class="input-group  w-150px ps-3">
                                <input id="file" name="file" type="text" class="rounded input w-125px">
                            </div>
                            <label class="">To</label>
                            <div class="input-group  w-125px ps-3">
                                <input id="text" name="text" type="text" class="rounded input w-125px">
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <div class=" d-flex mt-4">
                        <button class="submitButton submitButton-red">Cancel</button>
                        <button class="submitButton">Apply</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
