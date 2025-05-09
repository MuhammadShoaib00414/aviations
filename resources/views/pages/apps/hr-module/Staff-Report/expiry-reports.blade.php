<div class="row mt-4">
    <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
        <label class="w-60px px-2">Airport</label>
        <select class="input w-115px rounded h-25px">
            <option value="airline1">EDDF | FRA</option>
            <option value="airline2">EDDH | HAM</option>
            <option value="airline3">EDDL | DUS</option>
        </select>
    </div>
    <div class="col-lg-1 col-sm-6 mt-1 d-flex justify-content-end">
        <button type="submit" class="submitButton">
            Submit
        </button>
    </div>
</div>

<ul class="nav nav-tabs nav-line-tabs mb-3 ps-5" role="tablist">
    <li class="nav-item-inner" role="presentation">
        <a role="tab" aria-selected="true" href="#dailyReminder" data-bs-toggle="tab"
            class="nav-link subNav ExpiryReportTabBtn rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent active">
            Daily Reminder
            <span class="underline"></span>
        </a>
    </li>
    @can('7 Days Reminder View')
        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link subNav ExpiryReportTabBtn rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                role="tab" aria-selected="false" href="#7daysReminder" data-bs-toggle="tab" tabindex="-1">
                7 Days Reminder
                <span class="underline"></span>
            </a>
        </li>
    @endcan

    @can('14 Days Reminder View')
        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link subNav ExpiryReportTabBtn rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                role="tab" aria-selected="false" href="#14daysReminder" data-bs-toggle="tab" tabindex="-1">
                14 Days Reminder
                <span class="underline"></span>
            </a>
        </li>
    @endcan

    @can('30 Days Reminder View')
        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link subNav ExpiryReportTabBtn rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                role="tab" aria-selected="false" href="#30daysReminder" data-bs-toggle="tab" tabindex="-1">
                30 Days Reminder
                <span class="underline"></span>
            </a>
        </li>
    @endcan

    @can('60 Days Reminder View')
        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link subNav ExpiryReportTabBtn rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                role="tab" aria-selected="false" href="#60daysReminder" data-bs-toggle="tab" tabindex="-1">
                60 Days Reminder
                <span class="underline"></span>
            </a>
        </li>
    @endcan

    @can('90 Days Reminder View')
        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link subNav ExpiryReportTabBtn rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                role="tab" aria-selected="false" href="#90daysReminder" data-bs-toggle="tab" tabindex="-1">
                90 Days Reminder
                <span class="underline"></span>
            </a>
        </li>
    @endcan
</ul>
<div class="tab-content">
    <div class="tab-pane fade show active" id="dailyReminder" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="data-table table-responsive">
            <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="dailyReminderTable">
                <thead class="text-center">
                    <tr>
                        <th class="px-5 align-middle">No</th>
                        <th class="px-5 align-middle">Picture</th>
                        <th class="px-5 align-middle text-nowrap">First Name</th>
                        <th class="px-5 align-middle text-nowrap">Last Name</th>
                        <th class="px-5 align-middle text-nowrap">User Status</th>
                        <th class="px-5 align-middle">Station</th>
                        <th class="px-5 align-middle">License</th>
                        <th class="px-5 align-middle">Expiry Date</th>
                        <th class="px-5 align-middle">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($employeesWithLicensesToday as $index => $employee)
                        @foreach ($employee->attachLicenses as $license)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @php
                                        if (isset($employee->user) && !empty($employee->user->avatar)) {
                                            $profileImage = asset('uploads/avatar/' . $employee->user->avatar);
                                        } else {
                                            // Check gender and set default image
                                            if ($employee->gender === 'Male') {
                                                $profileImage = asset('uploads/avatar/male.jpg');
                                            } elseif ($employee->gender === 'Female') {
                                                $profileImage = asset('uploads/avatar/female.jpg');
                                            } else {
                                                $profileImage = asset('uploads/avatar/male.jpg'); // Default avatar for unspecified gender
                                            }
                                        }
                                    @endphp
                                    <img src='{{ $profileImage }}' height="35px">
                                </td>
                                <td>
                                    <a href="{{ route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($employee->id)]) }}"
                                        target="_blank">
                                        {{ $employee->first_name ?? 'N/A' }}
                                    </a>
                                </td>

                                <td>
                                    <a href="{{ route('hr.profile.user', ['id' => \Illuminate\Support\Facades\Crypt::encrypt($employee->id)]) }}"
                                        target="_blank">
                                        {{ $employee->last_name ?? 'N/A' }}
                                    </a>
                                </td>

                                <td>{{ $employee->is_active == 1 ? 'Active' : 'Inactive' }}</td>
                                <td>{{ $employee->user->airport->iata_code ?? 'N/A' }}</td>
                                <!-- Loop through all licenses for each employee -->
                                <td>{{ $license->license->name ?? 'N/A' }}</td>
                                <td>{{ $license->dex ?? 'N/A' }}</td>
                                <td>{{ \Carbon\Carbon::parse($license->dex)->diffForHumans() ?? 'N/A' }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>


    <div class="tab-pane fade" id="7daysReminder" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="data-table table-responsive">
            <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="7daysReminderTable">
                <thead class="text-center">
                    <tr>
                        <th>No</th>
                        <th>Picture</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>User Status</th>
                        <th>Station</th>
                        <th>License</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($employeesWithLicenses7Days as $index => $employee)
                        @foreach ($employee->attachLicenses as $license)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @php
                                        if (isset($employee->user) && !empty($employee->user->avatar)) {
                                            $profileImage = asset('uploads/avatar/' . $employee->user->avatar);
                                        } else {
                                            // Check gender and set default image
                                            if ($employee->gender === 'Male') {
                                                $profileImage = asset('uploads/avatar/male.jpg');
                                            } elseif ($employee->gender === 'Female') {
                                                $profileImage = asset('uploads/avatar/female.jpg');
                                            } else {
                                                $profileImage = asset('uploads/avatar/male.jpg'); // Default avatar for unspecified gender
                                            }
                                        }
                                    @endphp
                                    <img src='{{ $profileImage }}' height="35px">
                                </td>
                                <td>{{ $employee->first_name ?? 'N/A' }}</td>
                                <td>{{ $employee->last_name ?? 'N/A' }}</td>
                                <td>{{ $employee->is_active == 1 ? 'Active' : 'Inactive' }}</td>
                                <td>{{ $employee->user->airport->iata_code ?? 'N/A' }}</td>
                                <td>{{ $license->license->name ?? 'N/A' }}</td>
                                <td>{{ $license->dex ?? 'N/A' }}</td>
                                <td>{{ \Carbon\Carbon::parse($license->dex)->diffForHumans() ?? 'N/A' }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>


    <div class="tab-pane fade" id="14daysReminder" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="data-table table-responsive">
            <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="14daysReminderTable">
                <thead class="text-center">
                    <tr>
                        <th>No</th>
                        <th>Picture</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>User Status</th>
                        <th>Station</th>
                        <th>License</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($employeesWithLicenses14Days as $index => $employee)
                        @foreach ($employee->attachLicenses as $license)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @php
                                        if (isset($employee->user) && !empty($employee->user->avatar)) {
                                            $profileImage = asset('uploads/avatar/' . $employee->user->avatar);
                                        } else {
                                            // Check gender and set default image
                                            if ($employee->gender === 'Male') {
                                                $profileImage = asset('uploads/avatar/male.jpg');
                                            } elseif ($employee->gender === 'Female') {
                                                $profileImage = asset('uploads/avatar/female.jpg');
                                            } else {
                                                $profileImage = asset('uploads/avatar/male.jpg'); // Default avatar for unspecified gender
                                            }
                                        }
                                    @endphp
                                    <img src='{{ $profileImage }}' height="35px">
                                </td>
                                <td>{{ $employee->first_name ?? 'N/A' }}</td>
                                <td>{{ $employee->last_name ?? 'N/A' }}</td>
                                <td>{{ $employee->is_active == 1 ? 'Active' : 'Inactive' }}</td>
                                <td>{{ $employee->user->airport->iata_code ?? 'N/A' }}</td>
                                <td>{{ $license->license->name ?? 'N/A' }}</td>
                                <td>{{ $license->dex ?? 'N/A' }}</td>
                                <td>{{ \Carbon\Carbon::parse($license->dex)->diffForHumans() ?? 'N/A' }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>


    <div class="tab-pane fade" id="30daysReminder" role="tabpanel" aria-labelledby="flightsTab-tab"
        id="30daysReminderTable">
        <div class="data-table table-responsive">
            <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="30daysReminderTable">
                <thead class="text-center">
                    <tr>
                        <th>No</th>
                        <th>Picture</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>User Status</th>
                        <th>Station</th>
                        <th>License</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($employeesWithLicenses30Days as $index => $employee)
                        @foreach ($employee->attachLicenses as $license)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @php
                                        if (isset($employee->user) && !empty($employee->user->avatar)) {
                                            $profileImage = asset('uploads/avatar/' . $employee->user->avatar);
                                        } else {
                                            // Check gender and set default image
                                            if ($employee->gender === 'Male') {
                                                $profileImage = asset('uploads/avatar/male.jpg');
                                            } elseif ($employee->gender === 'Female') {
                                                $profileImage = asset('uploads/avatar/female.jpg');
                                            } else {
                                                $profileImage = asset('uploads/avatar/male.jpg'); // Default avatar for unspecified gender
                                            }
                                        }
                                    @endphp
                                    <img src='{{ $profileImage }}' height="35px">
                                </td>
                                <td>{{ $employee->first_name ?? 'N/A' }}</td>
                                <td>{{ $employee->last_name ?? 'N/A' }}</td>
                                <td>{{ $employee->is_active == 1 ? 'Active' : 'Inactive' }}</td>
                                <td>{{ $employee->user->airport->iata_code ?? 'N/A' }}</td>
                                <td>{{ $license->license->name ?? 'N/A' }}</td>
                                <td>{{ $license->dex ?? 'N/A' }}</td>
                                <td>{{ \Carbon\Carbon::parse($license->dex)->diffForHumans() ?? 'N/A' }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>


    <div class="tab-pane fade" id="60daysReminder" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="data-table table-responsive">
            <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="60daysReminderTable">
                <thead class="text-center">
                    <tr>
                        <th>No</th>
                        <th>Picture</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>User Status</th>
                        <th>Station</th>
                        <th>License</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($employeesWithLicenses60Days as $index => $employee)
                        @foreach ($employee->attachLicenses as $license)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @php
                                        if (isset($employee->user) && !empty($employee->user->avatar)) {
                                            $profileImage = asset('uploads/avatar/' . $employee->user->avatar);
                                        } else {
                                            // Check gender and set default image
                                            if ($employee->gender === 'Male') {
                                                $profileImage = asset('uploads/avatar/male.jpg');
                                            } elseif ($employee->gender === 'Female') {
                                                $profileImage = asset('uploads/avatar/female.jpg');
                                            } else {
                                                $profileImage = asset('uploads/avatar/male.jpg'); // Default avatar for unspecified gender
                                            }
                                        }
                                    @endphp
                                    <img src='{{ $profileImage }}' height="35px">
                                </td>
                                <td>{{ $employee->first_name ?? 'N/A' }}</td>
                                <td>{{ $employee->last_name ?? 'N/A' }}</td>
                                <td>{{ $employee->is_active == 1 ? 'Active' : 'Inactive' }}</td>
                                <td>{{ $employee->user->airport->iata_code ?? 'N/A' }}</td>
                                <td>{{ $license->license->name ?? 'N/A' }}</td>
                                <td>{{ $license->dex ?? 'N/A' }}</td>
                                <td>{{ \Carbon\Carbon::parse($license->dex)->diffForHumans() ?? 'N/A' }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>


    <div class="tab-pane fade" id="90daysReminder" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="data-table table-responsive">
            <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="90daysReminderTable">
                <thead class="text-center">
                    <tr>
                        <th>No</th>
                        <th>Picture</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>User Status</th>
                        <th>Station</th>
                        <th>License</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($employeesWithLicenses90Days as $index => $employee)
                        @foreach ($employee->attachLicenses as $license)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @php
                                        if (isset($employee->user) && !empty($employee->user->avatar)) {
                                            $profileImage = asset('uploads/avatar/' . $employee->user->avatar);
                                        } else {
                                            // Check gender and set default image
                                            if ($employee->gender === 'Male') {
                                                $profileImage = asset('uploads/avatar/male.jpg');
                                            } elseif ($employee->gender === 'Female') {
                                                $profileImage = asset('uploads/avatar/female.jpg');
                                            } else {
                                                $profileImage = asset('uploads/avatar/male.jpg'); // Default avatar for unspecified gender
                                            }
                                        }
                                    @endphp
                                    <img src='{{ $profileImage }}' height="35px">
                                </td>
                                <td>{{ $employee->first_name ?? 'N/A' }}</td>
                                <td>{{ $employee->last_name ?? 'N/A' }}</td>
                                <td>{{ $employee->is_active == 1 ? 'Active' : 'Inactive' }}</td>
                                <td>{{ $employee->user->airport->iata_code ?? 'N/A' }}</td>
                                <td>{{ $license->license->name ?? 'N/A' }}</td>
                                <td>{{ $license->dex ?? 'N/A' }}</td>
                                <td>{{ \Carbon\Carbon::parse($license->dex)->diffForHumans() ?? 'N/A' }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>


</div>

@push('scripts')
    <script>
        $(document).ready(function() {

            function InitializeDataTable(element) {

                if ($.fn.DataTable.isDataTable(element)) {
                        $(element).DataTable().destroy();
                    }
                $(element).DataTable({
                    serverSide: false,
                    processing: true,
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    // autoWidth: false,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"],
                    ],
                    dom: 'lfrtip',
                    
                    scrollX: true,
                    order: [
                        [0, 'asc']
                    ]
                })
                const $scrollBody = $('.dataTables_scrollBody');
                enableHorizontalScrollOnDrag($scrollBody);
            }

            // Initialize Datatable when tab is activated
        $(document).on('click', 'a[href="#Expiry-Reports"]', function() {
            setTimeout(function() {
                InitializeDataTable("#dailyReminderTable")
                
            }, 50);
        });

        $(document).on('click','.ExpiryReportTabBtn',function(){

            var TableId = $(this).attr('href');

            InitializeDataTable(`${TableId}Table`)

        })
            
        })
    </script>
@endpush
