<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        Roster Load And Publish
    @endsection
    @push('styles')
        <style>
            button.swal2-cancel.btn.btn-light {
                background: gray !important;
            }

            /* Table loader styles */
            .table-loader-container {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                display: flex;
                justify-content: center;
                align-items: center;
                z-index: 1000;
                visibility: hidden;
                opacity: 0;
                transition: opacity 0.3s, visibility 0.3s;
            }

            .table-loader-container.show {
                visibility: visible;
                opacity: 1;
            }

            .dtfh-floatingparenthead {
                top: 0px !important;
            }

            .table-loader {
                width: 85px;
                padding: 17px;
                aspect-ratio: 1;
                border-radius: 50%;
                background: #3378b9;
                --_m: conic-gradient(#0000 10%, #000), linear-gradient(#000 0 0) content-box;
                -webkit-mask: var(--_m);
                mask: var(--_m);
                -webkit-mask-composite: source-out;
                mask-composite: subtract;
                margin: auto;
                position: relative;
                top: 10%;
                animation: spin 1s linear infinite;
            }

            @keyframes spin {
                0% {
                    transform: rotate(0deg);
                }

                100% {
                    transform: rotate(360deg);
                }
            }

            #rosterTable_wrapper .dataTables_length {
                padding-right: 1.25rem !important
            }

            @if (request()->has('key'))
                [data-kt-app-sidebar-fixed=true] .app-wrapper {
                    margin: 0 !important;
                }
            @endif
        </style>
        <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('datetimepicker/jquery.datetimepicker.css') }}">
    @endpush
    <div id="flash-message-container">
        {!! Flasher::render() !!}
        <!-- Initial message rendering if available -->
    </div>
    <div class="d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="secondStep w-275px">Roster Load And Publish</a></li>
            </ul>
        </div>
    </div>
    @if (!isset($selectedRoster))
        <div class="card my-2">
            <div class="card-body py-3 px-5">
                <form id="filterForm" method="GET" action="{{ url('roster-load-and-publish') }}">
                    <div class="row">
                        <h4 class="text-muted">Filter Criteria</h4>
                        <hr class="m-0">
                        <div class="col-lg-2 col-sm-6 mt-4">
                            <label class="mb-0 w-60px ms-2">Airport</label>
                            <select class="input rounded h-25px" name="airport_id">
                                <option value="">All Airports</option>
                                @foreach ($airports as $airport)
                                    <option value="{{ $airport->id }}"
                                        {{ request('airport_id') == $airport->id ? 'selected' : '' }}>
                                        {{ $airport->iata_code }} | {{ $airport->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 col-sm-6 mt-4">
                            <div>
                                <label class="fs-7 my-0 ms-2">From</label>
                            </div>
                            <input class="datepicker input rounded h-25px" name="from_date"
                                value="{{ request('from_date') }}">
                        </div>
                        <div class="col-lg-2 col-sm-6 mt-4">
                            <label class="my-0 ms-2">To</label>
                            <input class="datepicker input rounded h-25px" name="to_date"
                                value="{{ request('to_date') }}" id="input4">
                        </div>
                        <div class="col-lg-2 col-sm-6 mt-4">
                            <label class="my-0 ms-2">Status</label>
                            <select class="input rounded h-25px" name="status">
                                <option value="">All</option>
                                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Draft</option>
                                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Published
                                </option>
                            </select>
                        </div>
                    </div>
            </div>
            <div class="card-footer p-3">
                <div class="col-sm-12 mt-1 ">
                    <div class="d-flex justify-content-end">
                        <button type="reset"
                            class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4">
                            Reset
                            <i class="fa-refresh fa-solid"></i>
                        </button>
                        <button type="submit"
                            class="submitButton h-30px d-flex justify-content-between align-items-center w-95px">
                            Search <i class="fa-search fa-solid"></i>
                        </button>
                    </div>
                </div>
            </div>
            </form>
        </div>
        <div class="row mt-2">
            <div class="col-12 mt-1 ">
                <div class="d-flex justify-content-end exportBtns mt-1 me-5">
                    <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                        <i class="ki-duotone ki-exit-up fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Export
                    </button>
                    <div id="kt_datatable_export_menu"
                        class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                        data-kt-menu="true">
                        <div class="menu-item px-3">
                            <button class="menu-link px-3 tableExportBtns copyToClipboard1">Copy to
                                Clipboard</button>
                        </div>
                        <div class="menu-item px-3">
                            <button class="menu-link px-3 tableExportBtns exportExcel1">Export to
                                Excel</button>
                        </div>
                        <div class="menu-item px-3">
                            <button class="menu-link px-3 tableExportBtns exportCsv1">Export to
                                CSV</button>
                        </div>
                        <div class="menu-item px-3">
                            <button class="menu-link px-3 tableExportBtns exportPdf1">Export to
                                PDF</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table dataTable no-footer mt-4 tableStandard" id="rosterTable">
                <thead class="h-20px">
                    <tr>
                        <th rowspan="2" class="text-center align-middle text-nowrap px-2 w-1">No</th>
                        <th rowspan="2" class="text-center align-middle text-nowrap px-2">Roster Id</th>
                        <th rowspan="2" class="text-center align-middle text-nowrap px-2">Airport</th>
                        <th rowspan="2" class="text-center align-middle text-nowrap px-2">From</th>
                        <th rowspan="2" class="text-center align-middle text-nowrap px-2">To</th>
                        <th colspan="2" class="text-center align-middle text-nowrap px-2">Created</th>
                        <th colspan="2" class="text-center align-middle text-nowrap px-2">Published</th>
                        <th rowspan="2" class="text-center align-middle text-nowrap px-2">Action</th>
                    </tr>
                    <tr>
                        <th class="px-2 align-middle">By</th>
                        <th class="px-2 align-middle">Time</th>
                        <th class="px-2 align-middle">By</th>
                        <th class="px-2 align-middle">Time</th>
                    </tr>
                </thead>
                <tbody>
                    @if (isset($formattedRosters) && count($formattedRosters) > 0)
                        @foreach ($formattedRosters as $index => $roster)
                            <tr>
                                <td>{{ ($formattedRosters->currentPage() - 1) * $formattedRosters->perPage() + $index + 1 }}
                                </td>
                                <td>{{ $roster['roster_id'] }}</td>
                                <td>{{ $roster['airport_code'] }}</td>
                                <td>{{ $roster['from'] }}</td>
                                <td>{{ $roster['to'] }}</td>
                                <td>{{ $roster['created_by'] }}</td>
                                <td>{{ $roster['created_date'] }}</td>
                                <td>{{ $roster['published_by'] }}</td>
                                <td>{{ $roster['published_date'] }}</td>
                                <td class="text-center ">
                                    <div class="btn-group btn-group-sm">
                                        @php
                                            $buttons = [];
                                        @endphp

                                        @if ($roster['status'] == 0)
                                            <!-- Draft roster -->
                                            @php
                                                $buttons[] =
                                                    '<button class="editBtn rounded publish-btn" data-id="' .
                                                    $roster['encrypted_id'] .
                                                    '">Publish</button>';
                                                $buttons[] =
                                                    '<button class="submitButton-orange w-60px align-items-center custom-padding text-white">Draft</button>';
                                            @endphp
                                        @else
                                            <!-- Published roster -->
                                            @can('Load And Publish View')
                                                @php
                                                    $buttons[] =
                                                        '<a href="' .
                                                        url('roster-load-and-publish?key=' . $roster['encrypted_id']) .
                                                        '" target="_blank">
                    <button class="greenBtn w-50px text-center">View</button>
                </a>';
                                                @endphp
                                            @endcan

                                            @can('Load And Publish Delete')
                                                @php
                                                    $buttons[] =
                                                        '<button class="deleteBtn w-50px custom-padding delete-btn" data-id="' .
                                                        $roster['encrypted_id'] .
                                                        '">Delete</button>';
                                                @endphp
                                            @endcan
                                        @endif

                                        @php
                                            // Apply rounded classes dynamically
                                            $count = count($buttons);
                                            if ($count === 1) {
                                                $buttons[0] = str_replace('w-50px', 'w-50px rounded', $buttons[0]);
                                                $buttons[0] = str_replace('w-60px', 'w-60px rounded', $buttons[0]);
                                            } elseif ($count === 2) {
                                                $buttons[0] = str_replace(
                                                    'w-50px',
                                                    'w-50px rounded-start',
                                                    $buttons[0],
                                                );
                                                $buttons[0] = str_replace(
                                                    'w-60px',
                                                    'w-60px rounded-start',
                                                    $buttons[0],
                                                );
                                                $buttons[1] = str_replace('w-50px', 'w-50px rounded-end', $buttons[1]);
                                                $buttons[1] = str_replace('w-60px', 'w-60px rounded-end', $buttons[1]);
                                            }
                                        @endphp

                                        {!! implode('', $buttons) !!}
                                    </div>

                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="10" class="text-center">No roster data available</td>
                        </tr>
                    @endif
                </tbody>
            </table>

            <!-- Add loader overlay for table -->
            <div id="tableLoaderContainer" class="table-loader-container">
                <div class="table-loader"></div>
            </div>
        </div>
    @endif
    <div class="container-fluid mt-5">
        @if (isset($selectedRoster))
            <div class="row mt-4 ps-4  d-none">
                <div class="col-lg-4 col-sm-6 d-flex">
                    <label class="w-75px">Flights</label>
                    <div class="input-group">
                        <select id="flightSelect" class="input rounded h-25px">
                            @php
                                // Get airport IDs and their details
                                $airportIdsselected = $draftPublishedAirline->pluck('id')->toArray();
                                $airportIds = $draftPublishedAirline->pluck('airport_id');
                                $airports = DB::table('airports')->whereIn('id', $airportIds)->get()->keyBy('id');
                                $selectedRosterId =
                                    isset($selectedRoster) && $selectedRoster ? $selectedRoster->id : null;
                            @endphp
                            <option value="" selected>Select</option>
                            @foreach ($draftPublishedAirline as $key => $value)
                                @php
                                    $airport = $airports->get($value->airport_id);
                                    $statusText = $value->status == 1 ? 'Published' : 'Draft';
                                    $fromDate = \Carbon\Carbon::parse($value->from)->format('d/M/y');
                                    $toDate = \Carbon\Carbon::parse($value->to)->format('d/M/y');
                                    $encryptedId = encrypt($value->id);
                                    $currentDate = $value->published_on
                                        ? \Carbon\Carbon::parse($value->published_on)->format('d/M/y')
                                        : \Carbon\Carbon::now()->format('d/M/y');
                                    // Check if the current value is the selected one
                                    $isSelected = $value->id == $selectedRosterId ? 'selected' : '';
                                @endphp
                                <option value="{{ $encryptedId }}" {{ $isSelected }}>
                                    {{ $airport->iata_code }} | {{ $statusText }} on:
                                    {{ $currentDate }} | From: {{ $fromDate }} To: {{ $toDate }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-6 d-flex">
                    <div class="mt-n2" role="group" aria-label="Basic example">
                        <button type="button" id="loadFlightsBtn"
                            class="submitButton submitButton-yellow w-100px mt-1">Load
                            Flights</button>
                        @if (isset($selectedRoster) && $selectedRoster->status == 0)
                            <button type="button" id="publishBtn"
                                class="submitButton submitButton-green w-100px mt-1">Publish</button>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        @if (request()->has('key'))
            @include('pages.apps.hr-module.staff-roaster.partial.staff-list')
        @endif
    </div>

    @push('scripts')
        <!-- Load SweetAlert and Toastr if not already included in the main layout -->
        <script>
            $(document).ready(function() {
                var rosterTable = $('#rosterTable').DataTable({
                    searching: true,
                    enableExport: true,
                    paging: true,
                    fixedHeader: true,
                    initComplete: function() {
                        const $tableWrapper = $('#rosterTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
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
                        },
                        {
                            extend: 'copyHtml5', // Add Copy Button
                            text: 'Copy to Clipboard', // Customize button text
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        }
                    ],
                    dom: 'lfrtip',
                    drawCallback: function(settings) {
                        var table = this.api();
                        table.column(0, {
                            order: 'applied'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    }

                });
                // Export to CSV
                $('.exportCsv1').on('click', function() {
                    rosterTable.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcel1').on('click', function() {
                    rosterTable.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdf1').on('click', function() {
                    rosterTable.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboard1').on('click', function() {
                    rosterTable.button('.buttons-copy').trigger();
                });
                // Initialize toastr
                // Initialize datepicker
                $('.datepicker').datetimepicker({
                    format: 'Y-m-d',
                    timepicker: false,
                    scrollMonth: false,
                    scrollInput: false
                });

                // Handle form reset
                $('button[type="reset"]').on('click', function(e) {
                    e.preventDefault();
                    $('#filterForm')[0].reset();
                    window.location.href = "{{ url('roster-load-and-publish') }}";
                });

                // Show loading overlay when filter form is submitted
                $('#filterForm').on('submit', function(e) {
                    $('#tableLoaderContainer').addClass('show');
                });
                // Hide loader when page is fully loaded
                $(window).on('load', function() {
                    $('#tableLoaderContainer').removeClass('show');
                });

                // Publish button click event from dropdown
                $('#publishBtn').on('click', function() {
                    var selectedOption = $('#flightSelect').val();

                    if (selectedOption) {
                        showPublishConfirmation(selectedOption);
                    } else {
                        alert('Please select an option.');
                    }
                });

                // Publish button click event from table
                $(document).on('click', '.publish-btn', function() {
                    var rosterId = $(this).data('id');
                    showPublishConfirmation(rosterId);
                });

                // Delete button click event
                $(document).on('click', '.delete-btn', function() {
                    var rosterId = $(this).data('id');
                    showDeleteConfirmation(rosterId);
                });

                // Function to show publish confirmation
                function showPublishConfirmation(rosterId) {
                    Swal.fire({
                        text: 'Are you sure you want to publish this roster?',
                        icon: 'warning',
                        buttonsStyling: false,
                        showCancelButton: true,
                        confirmButtonText: 'Yes, publish it!',
                        cancelButtonText: 'No, cancel',
                        customClass: {
                            confirmButton: 'btn btn-primary me-3',
                            cancelButton: 'btn btn-light'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $('#tableLoaderContainer').addClass('show');
                            publishRoster(rosterId);
                        }
                    });
                }

                // Function to show delete confirmation
                function showDeleteConfirmation(rosterId) {
                    Swal.fire({
                        text: 'Are you sure you want to delete this roster?',
                        icon: 'warning',
                        buttonsStyling: false,
                        showCancelButton: true,
                        confirmButtonText: 'Yes, delete it!',
                        cancelButtonText: 'No, cancel',
                        customClass: {
                            confirmButton: 'btn btn-danger me-3',
                            cancelButton: 'btn btn-light'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $('#tableLoaderContainer').addClass('show');
                            deleteRoster(rosterId);
                        }
                    });
                }

                // Function to publish a roster
                function publishRoster(rosterId) {
                    $.ajax({
                        url: "{{ url('/update-status') }}",
                        method: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            key: rosterId
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#flash-message-container').html(response.flasher);
                                $('#tableLoaderContainer').removeClass('show');
                                setTimeout(function() {
                                    window.location.href = "{{ url('roster-load-and-publish') }}";
                                }, 3000);
                            } else {
                                $('#tableLoaderContainer').removeClass('show');
                                alert('Could not publish roster');
                            }
                        },
                        error: function(xhr, status, error) {
                            $('#tableLoaderContainer').removeClass('show');
                            console.error('Error publishing roster', error);
                            toastr.error("Failed to publish roster.");
                        }
                    });
                }

                // Function to delete a roster
                function deleteRoster(rosterId) {
                    $.ajax({
                        url: "{{ url('/delete-roster') }}",
                        method: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            key: rosterId
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#flash-message-container').html(response.flasher);
                                $('#tableLoaderContainer').removeClass('show');
                                setTimeout(function() {
                                    window.location.href = "{{ url('roster-load-and-publish') }}";
                                }, 2000);
                            } else {
                                $('#tableLoaderContainer').removeClass('show');
                                alert('Could not delete roster');
                            }
                        },
                        error: function(xhr, status, error) {
                            $('#tableLoaderContainer').removeClass('show');
                            console.error('Error deleting roster', error);
                            toastr.error("Failed to delete roster.");
                        }
                    });
                }
            });
        </script>
    @endpush
</x-default-layout>
