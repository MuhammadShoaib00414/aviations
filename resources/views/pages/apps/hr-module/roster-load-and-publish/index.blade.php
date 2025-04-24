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
        </style>
        <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('datetimepicker/jquery.datetimepicker.css') }}">
    @endpush

    <div class="d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="secondStep w-250px">Roster Load And Publish</a></li>
            </ul>
        </div>
    </div>
    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row">
                <h4 class="text-muted">Filter Criteria</h4>
                <hr class="m-0">
                <div class="col-lg-2 col-sm-6 mt-4">
                    <label class="mb-0 w-60px ms-2">Airport</label>
                    <select class="input  rounded h-25px">
                        <option>EDDF | FRA</option>
                        <option>EDDH | HAM</option>
                        <option>EDDL | DUS</option>
                    </select>
                </div>
                <div class="col-lg-2 col-sm-6 mt-4">
                    <div>
                        <label class=" fs-7 my-0 ms-2">From</label>
                    </div>
                    <input class="datepicker  input  rounded h-25px">
                </div>
                <div class="col-lg-2 col-sm-6 mt-4">
                    <label class="my-0 ms-2">To </label>
                    <input class="datepicker input  rounded h-25px" id="input4">
                </div>
            </div>
        </div>
        <div class="card-footer p-3">
            <div class="col-sm-12 mt-1 ">
                <div class="d-flex justify-content-end pe-6">
                    <button type="submit"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4">
                        Reset
                        <i class="fa-refresh fa-solid"></i> </button>
                    <button type="submit"
                        class="submitButton h-30px d-flex justify-content-between align-items-center w-95px me-0">
                        Search <i class="fa-search fa-solid"></i>
                    </button>
                </div>
            </div>
        </div>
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
                <tr>
                    <td>1</td>
                    <td>14256</td>
                    <td>FRA</td>
                    <td>2025-04-10</td>
                    <td>2025-04-12</td>
                    <td>Arti Kapoor</td>
                    <td>2025-04-19</td>
                    <td></td>
                    <td></td>
                    <td class="text-center"><button class="editBtn rounded">Publish</button></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>45689</td>
                    <td>MUC</td>
                    <td>2025-04-05</td>
                    <td>2025-04-08</td>
                    <td>Asha Vijayan</td>
                    <td>2025-04-17</td>
                    <td>Asha Vijayan</td>
                    <td>2025-04-18</td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="greenBtn rounded-start">View details</button>
                            <button class="deleteBtn rounded-end">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>89523</td>
                    <td>DUS</td>
                    <td>2025-03-28</td>
                    <td>2025-03-31</td>
                    <td>Bahattin Furuncu</td>
                    <td>2025-04-15</td>
                    <td></td>
                    <td></td>
                    <td class="text-center"><button class="editBtn rounded">Publish</button></td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>12356</td>
                    <td>HAM</td>
                    <td>2025-03-22</td>
                    <td>2025-03-24</td>
                    <td>Catalina Elizabeta Arsenescu</td>
                    <td>2025-04-14</td>
                    <td>Aswathy Njattuvetty Asokan</td>
                    <td>2025-04-15</td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="greenBtn rounded-start">View details</button>
                            <button class="deleteBtn rounded-end">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>15489</td>
                    <td>FRA</td>
                    <td>2025-04-01</td>
                    <td>2025-04-03</td>
                    <td>Berke Aksoy</td>
                    <td>2025-04-13</td>
                    <td>Arun Raj Veedu</td>
                    <td>2025-04-14</td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="greenBtn rounded-start">View details</button>
                            <button class="deleteBtn rounded-end">Delete</button>
                        </div>
                    </td>
                </tr>
            </tbody>

        </table>
    </div>
    <div class="container-fluid mt-5">
        <div class="row mt-4 ps-4">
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
                           // $currentDate = \Carbon\Carbon::now()->format('d/M/y');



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
                                ? \Carbon\Carbon::parse( $value->published_on)->format('d/M/y')
                                :\Carbon\Carbon::now()->format('d/M/y');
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
                        class="submitButton submitButton-yellow w-100px mt-1">Load Flights</button>
                    @if (isset($selectedRoster))
                        @php
                            $rosterStatus = DB::table('rosters')
                                ->where('id', $selectedRoster->id)
                                ->where('type', '=', 1)
                                ->first();
                        @endphp
                        @if ($rosterStatus && $rosterStatus->status == 0)
                            <button type="button" id="publishBtn"
                                class="submitButton submitButton-green w-100px mt-1">Publish</button>
                        @endif
                    @endif
                </div>
            </div>
        </div>

        @if (request()->has('key'))
            @include('pages.apps.hr-module.staff-roaster.partial.staff-list')
        @endif
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                // Load Flights button click event
                document.getElementById('loadFlightsBtn').addEventListener('click', function() {
                    // Get the selected value from the dropdown
                    var selectedValue = document.getElementById('flightSelect').value;

                    // Check if a value is selected
                    if (selectedValue) {
                        // Redirect to the URL with the selected key
                        window.location.href = "roster-load-and-publish?key=" + selectedValue;
                    } else {
                        alert('Please select a flight first.');
                    }
                });

                // Publish button click event
                $('#publishBtn').on('click', function() {
                    var selectedOption = $('#flightSelect').val();

                    if (selectedOption) {
                        $.ajax({
                            url: '{{ route('admin.updateStatus') }}',
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                key: selectedOption
                            },
                            success: function(response) {
                                alert('Roster has been published successfully!');
                                setTimeout(function() {
                                    window.location.href =
                                        '{{ url('roster-load-and-publish') }}';
                                }, 2000);
                            },
                            error: function(xhr) {
                                alert('An error occurred: ' + xhr.responseText);
                            }
                        });
                    } else {
                        alert('Please select an option.');
                    }
                });
            });
        </script>
    @endpush
</x-default-layout>
