@push('styles')
    <style>
        .tableStandard td {
            padding: 3px 8px !important;
        }

        .dt-buttons.btn-group.flex-wrap {
            display: none !important;
        }
    </style>
@endpush
<ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
    <li class="nav-item-inner ms-2" role="presentation">
        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active"
            role="tab" aria-selected="false" href="#StaffListLoad" data-bs-toggle="tab" tabindex="-1">
            Staff List
            <span class="underline"></span>
        </a>
    </li>
    <li class="nav-item-inner ms-2" role="presentation">
        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab"
            aria-selected="false" href="#FlightsLoad" data-bs-toggle="tab" tabindex="-1">
            Flights
            <span class="underline"></span>
        </a>
    </li>
    <li class="nav-item-inner ms-2" role="presentation">
        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab"
            aria-selected="false" href="#SettingsLoad" data-bs-toggle="tab" tabindex="-1">
            Settings
            <span class="underline"></span>
        </a>
    </li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade  show active" id="StaffListLoad" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="data-table table-responsive align-top">
            <table class="table tableStandard table-bordered border-dark mt-2 align-top">
                <thead class="">
                    <tr>
                        <th class="px-5 align-middle">No</th>
                        <th nowrap="nowrap" class="px-5 align-middle">Details</th>
                        <th class="w-75 align-middle">Roster</th>
                    </tr>
                </thead>
                <tbody>

                    @php
                        $i = 1;
                    @endphp

                    @foreach ($groupedRosters as $employeeId => $employeeRosters)
                        @php
                            $employee = \App\Models\HRM\Employee::where('id', $employeeId)->first();
                        @endphp
                        <tr>
                            <td style="padding: 3px 8px!important;" class=" text-center">{{ $loop->iteration }}</td>
                            <td style="padding: 8px !important;" class="w-100 ps-0">
                                <div class="row">
                                    <div class="col-lg-2 col-sm-12">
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
                                        <div class="staff-img d-flex align-items-start">
                                            <img src='{{ $profileImage }}' height="55px"
                                                class="align-self-start rounded">
                                        </div>
                                        <div class="BlueBg text-light mt-2 text-center rounded w-55px">
                                            @php
                                                $roster = $employeeRosters->first()->roster;
                                                $airport_name = \App\Models\Admin\Airport::find($roster->airport_id);
                                            @endphp

                                            {{ $airport_name->iata_code ?? 'N/A' }}
                                        </div>
                                        <p class="mb-0 py-2 text-start"> @php
                                            $positions = null;
                                            if (!is_null($employee)) {
                                                $positions = DB::table('positions')
                                                    ->where('id', $employee->designation_id)
                                                    ->first();
                                            }
                                        @endphp
                                            {{ $positions->name ?? 'N/A' }}
                                        </p>
                                    </div>

                                    <div class="col-lg-10 col-sm-12">
                                        <div class="row">
                                            <div class="col-lg-5 col-sm-12 ps-5">
                                                <div class="fs-8 text-start text-wrap">
                                                    <p class="mb-0">{{ $employee?->first_name }}
                                                        {{ $employee?->last_name }}</p>
                                                    Max Weekly:
                                                    <div class="text-warning fw-bold">{{ $employee?->max_hours / 4 }}:00
                                                    </div>
                                                    Shifts:
                                                    <span class="text-warning fw-bold">3</span>
                                                </div>
                                            </div>
                                            <div class="col-lg-7 col-sm-12 d-flex justify-content-end">
                                                <div class="d-flex flex-column align-items-center w-150px">
                                                    <div class="d-flex justify-content-between w-100">
                                                        <div class="h-40px fs-8">
                                                            Max Monthly:
                                                            <div class="text-warning fw-bold  text-center">
                                                                {{ $employee?->max_hours }}:00
                                                            </div>
                                                        </div>
                                                        <div class="h-40px fs-8">
                                                            Actual:
                                                            <div class="text-warning fw-bold  text-center">00:00</div>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center flex-column mt-3 w-150px">
                                                        @php
                                                            $progressPercentage = min(
                                                                10,
                                                                ($employee?->max_hours / 100) * 4,
                                                            );
                                                        @endphp
                                                        <div
                                                            class="d-flex justify-content-between fw-bold fs-8 text-dark opacity-75 w-150px mt-auto mb-2">
                                                            <span>Monthly Progress</span>
                                                            <span>{{ $progressPercentage }}%</span>
                                                        </div>
                                                        <div class="h-8px mx-3 w-150px bg-dark bg-opacity-50 rounded">
                                                            <div class="bg-warning rounded h-8px" role="progressbar"
                                                                style="width: {{ $progressPercentage }}%;"
                                                                aria-valuenow="{{ $progressPercentage }}"
                                                                aria-valuemin="0" aria-valuemax="100"></div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td style="padding: 3px 0px!important;" class="p-0">
                                <div class="data-table table-responsive align-middle">

                                    @include('pages.apps.hr-module.staff-roaster.partial.roster-staff-list')

                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="tab-pane fade  " id="FlightsLoad" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="data-table table-responsive align-top">
            @include('pages.apps.hr-module.staff-roaster.partial.flights')
        </div>
    </div>
    <div class="tab-pane fade  " id="SettingsLoad" role="tabpanel" aria-labelledby="flightsTab-tab">
        @include('pages.apps.hr-module.staff-roaster.partial.general-settings')
    </div>
</div>
@push('scripts')
    <script>
        document.getElementById('loadFlightsBtn').addEventListener('click', function() {
            // Get the selected value from the dropdown
            var selectedValue = document.getElementById('flightSelect').value;

            // Check if a value is selected
            if (selectedValue) {
                // Redirect to the URL with the selected key
                window.location.href = "staff-roster" + selectedValue;
            } else {
                alert('Please select a flight first.');
            }
        });

        // Function to enable horizontal scrolling on drag
        function enableHorizontalScrollOnDrag($element) {
            let isDown = false;
            let startX;
            let scrollLeft;

            $element.on('mousedown', function(e) {
                isDown = true;
                startX = e.pageX - $element.offset().left;
                scrollLeft = $element.scrollLeft();
            });

            $element.on('mouseleave mouseup', function() {
                isDown = false;
            });

            $element.on('mousemove', function(e) {
                if (!isDown) return;
                e.preventDefault();
                const x = e.pageX - $element.offset().left;
                const walk = (x - startX) * 2; // Scroll speed multiplier
                $element.scrollLeft(scrollLeft - walk);
            });
        }

        $(document).ready(function() {

            // Target the actual table inside the StaffListLoad div
            var StaffListLoad = $('#StaffListLoad table.tableStandard').DataTable({
                searching: true,
                paging: true,
                fixedHeader: true,
                buttons: false,
                initComplete: function() {
                    const $tableWrapper = $(this).closest('.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody').first();
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Roster",
                        filename: 'Roster_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Roster"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Roster",
                        orientation: 'landscape',
                        pageSize: 'A2',
                        customize: (doc) => {
                            doc.pageMargins = [10, 10, 10, 10]; // Reduce margins
                            doc.content[1].layout = {
                                hLineWidth: () => 0.5,
                                vLineWidth: () => 0.1,
                                paddingLeft: () => 4,
                                paddingRight: () => 4
                            };
                        }
                    }
                ],
                "order": [],
                "columnDefs": [{
                    "orderable": true, // Columns sortable hain
                    "sorting": false, // Initial state me sorting off
                }],
                dom: 'Blfrtip' // Added 'B' to include the buttons in the DOM
            });



            // Initialize datepicker
            $('.datepicker').datetimepicker({
                format: 'Y-m-d',
                timepicker: false,
                scrollMonth: false,
                scrollInput: false
            });


        });
    </script>
@endpush
