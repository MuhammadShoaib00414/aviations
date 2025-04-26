<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        Roster Load And Publish
    @endsection
    @push('styles')
        <style>
            .input:focus~label,
            input:valid~label,
            select:valid~label,
            textarea:valid~label {
                transform: translateY(0%) scale(0.8);
            }

            /* .tableStandard td,
                                        #tabgeneral td,
                                        .airlineDetailsTable td {
                                            text-align: center;
                                        } */

            .select2-results__option {
                font-size: 12px
            }

            .select2-container .select2-selection--single .select2-selection__rendered {
                padding-left: 3px !important;
            }

            .ms-options-wrap {
                display: flex;
                justify-content: center
            }

            #tabreports .select2-container--bootstrap5 .select2-selection__clear {
                right: 1rem !important;
            }

            .select2-container--bootstrap5 .select2-selection__clear {
                display: block;
                height: 0.7rem;
                width: 0.7rem;
                top: 60%;
                right: 1rem;
                position: absolute;
                transform: translateY(-90%) !important;
            }

            .dtfh-floatingparent.dtfh-floatingparenthead {
                top: 0px !important;
            }

            .tableStandard td {
                padding: 3px 8px !important;
            }
            .custom-padding{
                padding: 3px !important;
                border-radius: 5px !important;
            }
            .gap-10{
                gap: 10px !important;
            }
            
            /* Pagination Styles */
            .pagination {
                display: flex;
                list-style: none;
                padding: 0;
                margin: 0;
            }
            
            .pagination li {
                margin: 0 2px;
            }
            
            .pagination li a, .pagination li span {
                display: inline-block;
                padding: 6px 12px;
                border-radius: 4px;
                background-color: #f5f8fa;
                color: #3f4254;
                text-decoration: none;
                font-size: 0.9rem;
            }
            
            .pagination li.active span {
                background-color: #009ef7;
                color: #ffffff;
            }
            
            .pagination li.disabled span {
                color: #b5b5c3;
                pointer-events: none;
            }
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
                background-color: rgba(255, 255, 255, 0.7);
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
            
            .table-loader {
                width: 50px;
                height: 50px;
                border: 5px solid #f3f3f3;
                border-top: 5px solid #009ef7;
                border-radius: 50%;
                animation: spin 1s linear infinite;
            }
            
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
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
                <li><a href="#" class="secondStep w-250px">Roster Load And Publish</a></li>
            </ul>
        </div>
    </div>
    @if(!isset($selectedRoster))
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
                                @foreach($airports as $airport)
                                    <option value="{{ $airport->id }}" {{ request('airport_id') == $airport->id ? 'selected' : '' }}>
                                        {{ $airport->iata_code }} | {{ $airport->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 col-sm-6 mt-4">
                            <div>
                                <label class="fs-7 my-0 ms-2">From</label>
                            </div>
                            <input class="datepicker input rounded h-25px" name="from_date" value="{{ request('from_date') }}">
                        </div>
                        <div class="col-lg-2 col-sm-6 mt-4">
                            <label class="my-0 ms-2">To</label>
                            <input class="datepicker input rounded h-25px" name="to_date" value="{{ request('to_date') }}" id="input4">
                        </div>
                        <div class="col-lg-2 col-sm-6 mt-4">
                            <label class="my-0 ms-2">Status</label>
                            <select class="input rounded h-25px" name="status">
                                <option value="">All</option>
                                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Draft</option>
                                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Published</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-footer p-3">
                    <div class="col-sm-12 mt-1 ">
                        <div class="d-flex justify-content-end pe-6">
                            <button type="reset" class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4">
                                Reset
                                <i class="fa-refresh fa-solid"></i>
                            </button>
                            <button type="submit" class="submitButton h-30px d-flex justify-content-between align-items-center w-95px me-0">
                                Search <i class="fa-search fa-solid"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table dataTable no-footer mt-4 tableStandard">
                <thead>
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
                        <th class="px-2 align-middle">Datetime</th>
                        <th class="px-2 align-middle">By</th>
                        <th class="px-2 align-middle">Datetime</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($formattedRosters) && count($formattedRosters) > 0)
                        @foreach($formattedRosters as $index => $roster)
                            <tr>
                                <td>{{ ($formattedRosters->currentPage() - 1) * $formattedRosters->perPage() + $index + 1 }}</td>
                                <td>{{ $roster['roster_id'] }}</td>
                                <td>{{ $roster['airport_code'] }}</td>
                                <td>{{ $roster['from'] }}</td>
                                <td>{{ $roster['to'] }}</td>
                                <td>{{ $roster['created_by'] }}</td>
                                <td>{{ $roster['created_date'] }}</td>
                                <td>{{ $roster['published_by'] }}</td>
                                <td>{{ $roster['published_date'] }}</td>
                                <td class="text-center ">
                                    <div class="btn-group btn-group-sm gap-10">
                                        @if($roster['status'] == 0)
                                            <!-- Draft roster - show Publish button -->
                                            <button class="editBtn rounded publish-btn"
                                                data-id="{{ $roster['encrypted_id'] }}">Publish</button>
                                                <button class="submitButton-orange align-items-center custom-padding text-white">Draft</button>
                                        @else
                                            <!-- Published roster - show View and Delete buttons -->
                                            <a href="{{ url('roster-load-and-publish?key=' . $roster['encrypted_id']) }}"
                                                target="_blank" class="greenBtn rounded-start custom-padding">View</a>
                                            
                                            <button class="deleteBtn rounded-end custom-padding delete-btn" 
                                                data-id="{{ $roster['encrypted_id'] }}">Delete</button>
                                        @endif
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
            
            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    Showing {{ $formattedRosters->firstItem() ?? 0 }} to {{ $formattedRosters->lastItem() ?? 0 }} of {{ $formattedRosters->total() ?? 0 }} entries
                </div>
                <div>
                    {{ $formattedRosters->appends(request()->except('page'))->links() }}
                </div>
            </div>
        </div>
    @endif
    <div class="container-fluid mt-5">
        @if(isset($selectedRoster))
                <div class="row mt-4 ps-4  d-none">
                    <div class="col-lg-4 col-sm-6 d-flex">
                        <label class="w-75px">Flights</label>
                        <div class="input-group">
                            <select id="flightSelect" class="input rounded h-25px">
                                @php
                                    // Get airport IDs and their details
                                    $airportIdsselected = $draftPublishedAirline->pluck('id')->toArray();
                                    $airportIds = $draftPublishedAirline->pluck('airport_id');
                                    $airports = DB::table('airports')
                                        ->whereIn('id', $airportIds)
                                        ->get()
                                        ->keyBy('id');
                                    $selectedRosterId = isset($selectedRoster) && $selectedRoster ? $selectedRoster->id : null;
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
                            <button type="button" id="loadFlightsBtn" class="submitButton submitButton-yellow w-100px mt-1">Load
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
            $(document).ready(function () {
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

                // Show loading overlay when pagination links are clicked
                $(document).on('click', '.pagination a', function(e) {
                    $('#tableLoaderContainer').addClass('show');
                    setTimeout(function() {
                        if ($('#tableLoaderContainer').hasClass('show')) {
                            $('#tableLoaderContainer').removeClass('show');
                        }
                    }, 5000); // Fallback to hide loader after 5 seconds if something goes wrong
                });
                
                // Hide loader when page is fully loaded
                $(window).on('load', function() {
                    $('#tableLoaderContainer').removeClass('show');
                });

                // Publish button click event from dropdown
                $('#publishBtn').on('click', function () {
                    var selectedOption = $('#flightSelect').val();

                    if (selectedOption) {
                        showPublishConfirmation(selectedOption);
                    } else {
                        alert('Please select an option.');
                    }
                });
                
                // Publish button click event from table
                $(document).on('click', '.publish-btn', function () {
                    var rosterId = $(this).data('id');
                    showPublishConfirmation(rosterId);
                });
                
                // Delete button click event
                $(document).on('click', '.delete-btn', function () {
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
                                setTimeout(function () {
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
                                setTimeout(function () {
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