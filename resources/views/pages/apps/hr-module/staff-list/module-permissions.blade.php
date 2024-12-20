<x-default-layout>
    <div id="flash-message-container"></div>
    @push('styles')
        <!-- <style>
                .input:focus~label,
                input:valid~label,
                select:valid~label,
                textarea:valid~label {
                    transform: translateY(0%) scale(0.8);
                }

                .tableStandard td,
                #tabgeneral td,
                .airlineDetailsTable td {
                    text-align: center !important;
                }
            </style> -->
        <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('datetimepicker/jquery.datetimepicker.css') }}">
    @endpush
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom-staff.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css">
    <link rel="stylesheet" href="{{ asset('hrm/assets/css/plugins/datepicker-bs5.min.css') }}">


    <!-- Include intl-tel-input JS and utils.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js"></script>

    @php
        $profile = \App\Models\Utility::get_file('uploads/avatar/');

    @endphp
    @push('script-page')
        <script>
            var scrollSpy = new bootstrap.ScrollSpy(document.body, {
                target: '#useradd-sidenav',
                offset: 300
            })
        </script>
    @endpush
    @section('title')
    Edit Staff
    @endsection
    <style>
        .cursor-pointer {
            cursor: pointer;
        }
    </style>
    <?php
    ?>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#">Staff Module </a></li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-12">
            {{ Form::model($userDetail, ['route' => ['hr.update.account'], 'method' => 'post', 'enctype' => 'multipart/form-data', 'id' => 'myForm']) }}
            @csrf

            @if(\Auth::user()->type === 'user')
                @include('pages.apps.hr-module.staff-list.user-profile.employee-header')
            @elseif(\Auth::user()->type === 'roaster')
                @include('pages.apps.hr-module.staff-list.roaster-profile.employee-header')
            @else
                @include('pages.apps.hr-module.staff-list.profile.employee-header')
            @endif
            <div class="card p-5">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="data-tables table-responsives align-middle">
                            <table class="table tableStandard table-bordered border-dark mt-0 align-middle">
                                <thead class="">
                                    <tr>
                                        <th colspan="2">Preferences</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- <tr>
                                        <td>Airport</td>
                                        <td class="text-primary text-start">FRA</td>
                                    </tr> -->
                                    <tr>

                                        <td>Airport</td>
                                        <td class="text-primary d-flex">
                                            <div class="d-flex align-items-center">
                                                @if (count($employee_airport) > 0)
                                                    <div class="me-2 m-02">
                                                        @if (count($employee_airport) > 0)
                                                            @foreach ($airports as $airport)
                                                                @if (in_array($airport->id, $employee_airport))
                                                                    <span class="badge bg-secondary me-1">{{ $airport->iata_code }} , </span>
                                                                @endif
                                                            @endforeach
                                                        @else
                                                            <span class="badge bg-secondary me-1">N/A</span>
                                                        @endif
                                                    </div>
                                                @else
                                                    <span class="badge bg-secondary me-1">N/A</span>
                                                @endif
                                                <div class="input-group w-200px">
                                                    <select name="airports_ids[]" multiple
                                                        class="input rounded multiselect h-20px" required
                                                        id="airports-select">
                                                        @if (isset($employee_airport) && count($employee_airport) > 0)
                                                            @foreach ($airports as $airport)
                                                                <option value="{{ $airport->id }}" {{ in_array($airport->id, $employee_airport) ? 'selected' : '' }}>
                                                                {{ $airport->icao_code }} | {{ $airport->iata_code }}
                                                                </option>
                                                            @endforeach
                                                        @else
                                                            @foreach ($airports as $airport)
                                                                <option value="{{ $airport->id }}">
                                                                {{ $airport->icao_code }} | {{ $airport->iata_code }}
                                                                </option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="btn-group btn-group-sx ms-6 p-0" role="group"
                                                aria-label="Basic example">
                                                <button type="button" id="save-airports-btn"
                                                    class="blueBtn rounded-start">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                        fill="currentColor" class="bi bi-check-lg " viewBox="0 0 16 16">
                                                        <path
                                                            d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                                        </path>
                                                    </svg>
                                                </button>
                                                <!-- <button type="button" class="deleteBtn rounded-end">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                        fill="currentColor" class="bi bi-x-lg w-15px h-16px"
                                                        viewBox="0 0 16 16">
                                                        <path
                                                            d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                                        </path>
                                                    </svg>
                                                </button> -->
                                            </div>

                                        </td>

                                    </tr>
                                    <tr>
                                        <!-- <div class="input-group">
                                            <select name="airline_ids[]" multiple
                                                class="input rounded multiselect h-20px" required>
                                                @foreach ($airlines as $airline)
                                                    <option value="{{ $airline->id }}">
                                                        {{ $airline->iata }} | {{ $airline->icao }} | {{ $airline->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div> -->
                                        <td>Airline</td>
                                        <td class="text-primary d-flex">
                                            <div class="d-flex align-items-center">
                                                @if (count($employee_airline) > 0)
                                                    <div class="me-2">
                                                        @foreach ($airlines as $airline)
                                                            @if (in_array($airline->id, $employee_airline))
                                                                <span class="badge bg-secondary me-1">{{ $airline->iata }} , </span>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <span class="badge bg-secondary me-1">N/A</span>
                                                @endif
                                                <div class="input-group w-200px">
                                                    <select name="airline_ids[]" multiple
                                                        class="input rounded multiselect h-20px" required
                                                        id="airline-select">
                                                        @foreach ($airlines as $airline)
                                                            <option value="{{ $airline->id }}" {{ in_array($airline->id, $employee_airline) ? 'selected' : '' }}>
                                                                {{ $airline->iata }} | {{ $airline->icao }} |
                                                                {{ $airline->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="btn-group btn-group-sx ms-6 p-0" role="group"
                                                aria-label="Basic example">
                                                <button type="button" id="save-airlines-btn"
                                                    class="blueBtn rounded-start">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                        fill="currentColor" class="bi bi-check-lg " viewBox="0 0 16 16">
                                                        <path
                                                            d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                                        </path>
                                                    </svg>
                                                </button>
                                                <!-- <button type="button" class="deleteBtn rounded-end">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                        fill="currentColor" class="bi bi-x-lg w-15px h-16px"
                                                        viewBox="0 0 16 16">
                                                        <path
                                                            d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                                        </path>
                                                    </svg>
                                                </button> -->
                                            </div>

                                        </td>

                                    </tr>
                                </tbody>
                            </table>

                        </div>
                        <div class="data-table table-responsive align-middle" style="display:none">
                            <div class="" role="group" aria-label="Basic example">
                                <button type="button" class="greenBtn">Select All</button>
                                <button type="button" class="editBtn ">Deselect All</button>
                                <button type="button" class="blueBtn ">Save</button>
                                <button type="button" class="deleteBtn ">Cancel</button>
                            </div>
                            <table class="table tableStandard table-bordered border-dark mt-2 align-middle">
                                <thead class="">
                                    <tr>
                                        <th colspan="5">Admin</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Aircraft Registration</td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">View</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Create</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Edit</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Delete</span></td>
                                    </tr>
                                    <tr>
                                        <td>Aircraft Types</td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">View</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Create</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Edit</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Delete</span></td>
                                    </tr>
                                    <tr>
                                        <td>Airline</td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">View</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Create</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Edit</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Delete</span></td>
                                    </tr>
                                    <tr>
                                        <td>Airport</td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">View</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Create</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Edit</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Delete</span></td>
                                    </tr>
                                    <tr>
                                        <td>Department</td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">View</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Create</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Edit</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Delete</span></td>
                                    </tr>
                                    <tr>
                                        <td>Organisaion</td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">View</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Create</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Edit</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Delete</span></td>
                                    </tr>
                                    <tr>
                                        <td>Users Admin</td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">View</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Create</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Edit</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Delete</span></td>
                                    </tr>
                                    <tr>
                                        <td>Flight Numbers</td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">View</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Create</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Edit</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Delete</span></td>
                                    </tr>
                                    <tr>
                                        <td>Delay Codes</td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">View</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Create</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Edit</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Delete</span></td>
                                    </tr>
                                    <tr>
                                        <td>Flights</td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">View</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Create</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Edit</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Delete</span></td>
                                    </tr>
                                    <tr>
                                        <td>Email Notification</td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">View</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Create</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Edit</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Delete</span></td>
                                    </tr>
                                    <tr>
                                        <td>Airline Service</td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">View</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Create</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Edit</span></td>
                                        <td class="text-primary"><input type="checkbox"
                                                class="form-check-input rounded-0 h-15px w-15px"
                                                style="border-radius:3px !important" id="exampleCheck1"><span
                                                class="ms-2">Delete</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
    @push('scripts')

        <script src="{{ asset('datetimepicker/jquery.datetimepicker.full.min.js') }}"></script>
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
        <script>
            function initializeMultiSelect() {
                $('.multiselect').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true,
                    selectAll: true
                });
            }

            function initDateTimePicker() {
                $(".datetimepicker-input").datetimepicker({
                    format: 'Y-m-d H:i',
                    step: 5,
                    closeOnDateSelect: true,
                    onChangeDateTime: function (ct, $i) {
                        var formattedDate = moment(ct).format("DD H:mm");
                        if (formattedDate !== "Invalid date") {
                            $(this).parent().find('.datetimepicker-view.active').focus().html(formattedDate).blur();
                        }
                        $(this).parent().find('.datetimepicker-view.active').css({
                            'display': 'flex',
                            'align-items': 'center'
                        });
                        $(this).parent().find('.datetimepicker-view.active').removeClass('active');
                        $(this).parent().find('.datetimepicker-input.active').attr('type', 'hidden');
                    }
                });
            }
            initDateTimePicker();
            $('.dmyDatepicker').datetimepicker({
                format: 'd-M-Y',
                timepicker: false
            });
            $(document).ready(function () {
                $('.multiselect').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true,
                    selectAll: true
                });

            });


            $(document).ready(function () {
                $('.select2').select2();
                $('#designation_id').select2();
                $('#report_id').select2();
                $('#department_id').select2();
                $('#branch_id').select2();
            });


            $('.datepicker').datetimepicker({
                format: 'Y-m-d',
                timepicker: false
            });

            $(".datetimepicker").datetimepicker({
                format: 'Y-m-d H:i',
                step: 5,
            });
        </script>

        <script>

            $(document).ready(function () {
                $('#save-airlines-btn').on('click', function () {
                    const selectedAirlines = $('#airline-select').val(); // Get selected airline IDs

                    if (!selectedAirlines) {
                        alert('Please select at least one airline.');
                        return;
                    }

                    $.ajax({
                        url: "{{ url('staff-modules-permissions-save-airlines') }}", // Laravel route
                        type: "POST",
                        data: {
                            airline_ids: selectedAirlines,
                            employee_id: "{{ $employee->user_id }}",
                            _token: "{{ csrf_token() }}" // CSRF token for security
                        },
                        dataType: 'json',
                        success: function (response) {
                            if (response.success) {
                                // Update the badge list with the newly selected airlines
                                const updatedAirlines = response.data; // New airline data from the server
                                const badgesContainer = $('.d-flex .me-2'); // Target the badges container
                                badgesContainer.empty(); // Clear the current badges
                                updatedAirlines.forEach(airline => {
                                    badgesContainer.append(
                                        `<span class="badge bg-secondary me-1">${airline.iata}</span>`
                                    );
                                });
                                $.get('/get-flash-message', function (flasherHtml) {
                                    $('#flash-message-container').html(flasherHtml);
                                });
                                $('#airline-select').val(null).trigger('change'); 
                            }
                        },
                        error: function (xhr, status, error) {
                            alert('An error occurred: ' + xhr.responseJSON.message);
                        }
                    });
                });
            });
            

            $(document).ready(function () {
                $('#save-airports-btn').on('click', function () {
                    const selectedAirlines = $('#airports-select').val(); // Get selected airline IDs

                    if (!selectedAirlines) {
                        alert('Please select at least one Airport.');
                        return;
                    }

                    $.ajax({
                        url: "{{ url('staff-modules-permissions-save-airports') }}", // Laravel route
                        type: "POST",
                        data: {
                            type:'airports',
                            airport_ids: selectedAirlines,
                            employee_id: "{{ $employee->user_id }}",
                            _token: "{{ csrf_token() }}" // CSRF token for security
                        },
                        dataType: 'json',
                        success: function (response) {
                            if (response.success) {
                                // Update the badge list with the newly selected airlines
                                const updatedAirlines = response.data; // New airline data from the server
                                const badgesContainer = $('.d-flex .m-02'); // Target the badges container
                                badgesContainer.empty(); // Clear the current badges
                                updatedAirlines.forEach(airport => {
                                    badgesContainer.append(
                                        `<span class="badge bg-secondary me-1">${airport.iata_code}</span>`
                                    );
                                });
                                $.get('/get-flash-message', function (flasherHtml) {
                                    $('#flash-message-container').html(flasherHtml);
                                });
                                $('#airports-select').val(null).trigger('change'); 
                            }
                        },
                        error: function (xhr, status, error) {
                            alert('An error occurred: ' + xhr.responseJSON.message);
                        }
                    });
                });
            });
            

        </script>

    @endpush
</x-default-layout>