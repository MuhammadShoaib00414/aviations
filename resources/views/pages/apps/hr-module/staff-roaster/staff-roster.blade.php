<x-fullscreen-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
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
        </style>
        <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('datetimepicker/jquery.datetimepicker.css') }}">
    @endpush

    @section('title')
        Staff Roster
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!}
        <!-- Initial message rendering if available -->
    </div>
    <div class="container-fluid">
        <div class="row justify-content-between align-items-center mt-3 ps-2">
            <div class="col-lg-2 col-sm-6"> @php
                $logo = \App\Models\ClientConfiguration::first();
            @endphp
                <a href="{{ route('dashboard') }}" class="d-flex">
                    <img src="{{ $logo && $logo->logo_path && file_exists(public_path($logo->logo_path)) ? asset($logo->logo_path) : asset('images/default-logo.png') }}"
                        class="mh-70px mw-150px">
                </a>
            </div>
        </div>
        <hr>
       <h1>Staff Roster</h1>
        <div class="tab-content">
            @can('Roster')
                {{-- tab-pane fade show active  --}}
                <div class="tab-pane fade {{ !request()->has('key') ? 'show active' : '' }}" id="Roster" role="tabpanel"
                    aria-labelledby="flightsTab-tab">
                    <form id="generateReportForm">
                        @csrf
                        <div class="row mt-4">
                            <div class="col-lg-2 mt-2 col-sm-6 d-flex mt-2">
                                <div class="w-80px mt-0 text-end pe-3">
                                    Airport
                                </div>
                                <div class="input-group">
                                    <select class="input rounded h-25px" name="airport_id" id="airport_id" required>
                                        <option value="" selected disabled>Select Airport</option>
                                        @foreach ($airports as $airport)
                                            <option value="{{ $airport->id }}" data-iata="{{ $airport->iata_code }}"
                                                data-icao="{{ $airport->icao_code }}">
                                                {{ $airport->iata_code }}|{{ $airport->icao_code }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 mt-2 col-sm-6 d-flex mt-2">
                                <div class="w-90px mt-0 text-end pe-3">
                                    Airline
                                </div>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded" name="airline_ids[]"
                                        data-close-on-select="false" data-placeholder="Select Options"
                                        data-allow-clear="true" id="airline_id" multiple="multiple">
                                        <option value="select-all" class="airline-option">select all</option>
                                        @foreach ($airlines as $airline)
                                            <option value="{{ $airline->id }}" class="airline-option"
                                                data-icao="{{ $airline->icao }}"
                                                data-iata="{{ empty($airline->iata) ? ' ' : $airline->iata }}">
                                                <span>{{ empty($airline->iata) ? ' ' : $airline->iata }}</span> |
                                                <span>{{ $airline->icao }}</span> | {{ $airline->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 mt-2 col-sm-6 d-flex">
                                <div class="w-60px mt-0 text-end pe-3">
                                    From
                                </div>
                                <div class="input-group">
                                    <input required type="text" name="from_date" autocomplete="off"
                                        class="input rounded h-25px current_date datepicker">
                                </div>
                            </div>
                            <div class="col-lg-2 mt-2 col-sm-6 d-flex">
                                <div class="w-60px mt-0 text-end pe-3">
                                    To
                                </div>
                                <div class="input-group">
                                    <input required type="text" name="to_date" autocomplete="off"
                                        class="input rounded h-25px current_date datepicker">
                                </div>
                            </div>
                            <div class="col-lg-1 col-sm-6">
                                <div class="form-check d-flex">
                                    <input class="form-check-input h-20px w-20px mt-2" type="radio" name="time_zone"
                                        value="UTC" checked>
                                    <p class="form-check-label text-dark fs-6 ms-2 mt-2" for="flexRadioDefault2">
                                        UTC
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="d-flex g-2 justify-content-end" role="group" aria-label="Basic example">
                                    <button type="button"
                                        class="submitButton h-30px d-flex justify-content-between align-items-center w-95px"
                                        id="generateReportButton">Generate
                                        <svg version="1.0" xmlns="http://www.w3.org/2000/svg" class="w-22px h-22px"
                                            viewBox="0 0 512.000000 512.000000" fill="white" stroke="white"
                                            preserveAspectRatio="xMidYMid meet">

                                            <g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)"
                                                fill="#ffff">
                                                <path
                                                    d="M3140 4953 c-58 -22 -109 -95 -110 -155 0 -15 18 -62 40 -104 39 -73
                                                                                40 -76 18 -72 -235 51 -365 68 -528 68 -798 0 -1536 -454 -1898 -1168 -309
                                                                                -607 -308 -1318 1 -1926 33 -66 76 -136 94 -157 74 -82 201 -66 255 31 30 55
                                                                                20 119 -35 215 -223 393 -284 880 -168 1332 166 645 702 1163 1351 1307 207
                                                                                45 395 57 588 35 105 -11 282 -46 295 -58 4 -4 -34 -27 -84 -51 -116 -55 -144
                                                                                -89 -144 -171 0 -65 18 -98 76 -137 61 -42 100 -31 399 112 146 70 277 139
                                                                                293 154 34 32 52 88 43 135 -7 37 -283 526 -319 566 -39 42 -117 63 -167 44z">
                                                </path>
                                                <path
                                                    d="M4197 3726 c-109 -39 -136 -138 -71 -256 132 -244 206 -472 233 -722
                                                                                49 -451 -83 -919 -362 -1288 -60 -78 -210 -233 -292 -300 -425 -348 -986 -484
                                                                                -1525 -369 -52 12 -98 24 -103 28 -4 4 33 26 83 50 116 55 145 89 145 172 0
                                                                                96 -58 154 -153 154 -52 -1 -80 -12 -322 -129 -146 -70 -277 -139 -293 -154
                                                                                -34 -32 -52 -88 -43 -135 7 -37 283 -526 319 -566 48 -52 122 -64 188 -31 46
                                                                                24 75 66 85 123 5 35 1 51 -34 119 -23 43 -37 78 -32 78 4 0 46 -9 92 -20 112
                                                                                -27 320 -50 444 -50 1017 0 1894 720 2093 1719 76 377 41 792 -95 1158 -43
                                                                                115 -145 321 -181 364 -47 55 -115 77 -176 55z">
                                                </path>
                                                <path
                                                    d="M2485 3576 c-58 -26 -82 -66 -144 -235 -68 -186 -101 -246 -184 -337
                                                                                -90 -99 -179 -152 -373 -223 -176 -65 -215 -89 -240 -148 -18 -41 -18 -105 0
                                                                                -146 25 -60 64 -84 235 -146 202 -74 254 -104 356 -206 102 -102 132 -154 206
                                                                                -356 38 -104 69 -173 86 -191 74 -77 194 -78 265 -1 18 18 49 86 87 192 74
                                                                                202 104 254 206 356 102 102 154 132 356 206 171 62 210 86 235 146 18 41 18
                                                                                105 0 146 -25 60 -64 84 -235 146 -202 74 -254 104 -356 206 -102 102 -132
                                                                                154 -206 356 -62 171 -86 210 -146 235 -41 18 -109 17 -148 0z m105 -602 c75
                                                                                -142 273 -336 403 -395 34 -15 34 -23 0 -38 -130 -59 -328 -253 -403 -395 -14
                                                                                -25 -27 -46 -30 -46 -3 0 -16 21 -30 46 -75 142 -273 336 -403 395 -34 15 -34
                                                                                23 0 38 130 59 328 253 403 395 14 25 27 46 30 46 3 0 16 -21 30 -46z">
                                                </path>
                                            </g>
                                        </svg>
                                    </button>
                                    <button type="button"
                                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-100px">Save
                                        <i class="fa-save fa-solid"></i>
                                    </button>
                                    <button type="button"
                                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-100px">Reset
                                        <i class="fa-refresh  fa-solid"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="reportResults" class="mt-4"></div>
                        <hr>
                        <div class="row">
                            <div class="col-lg-2 col-sm-6">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6">
                                    Type
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-check d-flex">
                                    <input class="form-check-input h-15px w-15px mt-1" type="radio"
                                        name="flexRadioDefault2" id="flexRadioDefault2">
                                    <p class="form-check-label text-dark fs-6 ms-2" for="flexRadioDefault2">
                                        Auto Roster
                                    </p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 d-flex">
                                <div class="form-check d-flex ps-0">
                                    <input class="h-15px w-15px mt-1" type="checkbox" value="1" id="manual_roster"
                                        name="manual_roster">
                                    <p class="form-check-label text-dark fs-6 ms-2" for="manual_roster">
                                        Manual Roster
                                    </p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 d-flex">
                                <div class="form-check d-flex ps-0">
                                    <input class="h-15px w-15px mt-1" type="checkbox" value="1"
                                        id="include_roster_staff" name="include_roster_staff">
                                    <p class="form-check-label text-dark fs-6 ms-2" for="include_roster_staff">
                                        Include Rostered Staff
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-lg-2 col-sm-6">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6">
                                    Staff Settings
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex">
                                <label class="w-150px mt-1">Max Hours</label>
                                <div class="input-group">
                                    <input required type="text" name="max_hours" autocomplete="off"
                                        class="input rounded w-200px h-25px" id="max_hours" value="4">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex">
                                <label class="w-150px mt-1">Min Hours</label>
                                <div class="input-group">
                                    <input required type="text" name="min_hours" autocomplete="off"
                                        class="input rounded w-200px h-25px" id="min_hours" value="3">
                                </div>
                            </div>

                            <div class="col-lg-4 col-sm-6 d-flex">
                                <label class="w-200px mt-1">Min Rest Time</label>
                                <div class="input-group">
                                    <input required type="text" name="min_res_time" autocomplete="off"
                                        class="input rounded w-200px h-25px" id="min_res_time" value="10.5">
                                </div>
                            </div>
                        </div>
                        <div class="row mt-6">
                            <div class="col-lg-2 col-sm-6">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6">
                                    Other Setting
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex">
                                <div class="form-check d-flex ps-0">
                                    <input class="h-15px w-15px mt-1" type="checkbox" value="1"
                                        id="airport_license" name="airport_license">
                                    <p class="form-check-label text-dark fs-6 ms-2" for="airport_license">
                                        Airport License Check
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex">
                                <div class="form-check d-flex ps-0">
                                    <input class="h-15px w-15px mt-1" type="checkbox" value="1"
                                        id="airline_license" name="airline_license">
                                    <p class="form-check-label text-dark fs-6 ms-2" for="airline_license">
                                        Airline License Check
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-lg-2 col-sm-6">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6">
                                    Manual Staff Assignment
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex">
                                <label class="w-150px mt-1">Date</label>
                                <div class="input-group">
                                    <input required="" type="text" name="text" autocomplete="off"
                                        class="input rounded w-200px h-25px" value="" id="name">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex">
                                <label class="w-100px mt-1">Flights</label>
                                <div class="input-group w-200px">
                                    <select autocomplete="off" class="input rounded w-200px h-25px">

                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 d-flex justify-content-end">
                                <div class="mt-n2 d-flex" role="group" aria-label="Basic example">
                                    <button type="button"
                                        class="submitButton h-30px submitButton-info w-90px d-flex justify-content-between align-items-center ps-3">Load
                                        Flights
                                    </button>
                                    <button type="button"
                                        class="submitButton h-30px submitButton w-100px d-flex justify-content-between align-items-center">Add
                                        Flight
                                        <i class="ki-duotone ki-plus-circle fs-2 text-white">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </button>
                                    <button type="button"
                                        class="submitButton h-30px w-85px d-flex justify-content-between align-items-center">Add
                                        all
                                        <i class="ki-duotone ki-plus-circle fs-2 text-white">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </button>
                                    <button id="saveReportButton"
                                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center text-nowrap">Save
                                        <i class="fa-save fa-solid"></i>
                                    </button>
                                    {{-- <button type="button" class="submitButton h-30px w-100px" id="saveReportButton">Save Changes</button> --}}

                                </div>
                            </div>
                        </div>
                    </form>
                    <hr>
                    <div class="flights-content px-3">
                        <div id="loader" style="display:none;text-align: center;">
                            <img src="https://media0.giphy.com/media/y1ZBcOGOOtlpC/200w.gif?cid=82a1493b7y99egos9cm4yks2287tujcyx51sgri7dhhvmzy1&ep=v1_gifs_related&rid=200w.gif&ct=g"
                                alt="">
                        </div>
                        <div id="reportResult">
                            @include('pages.apps.hr-module.staff-roaster.partial.flights-service')
                        </div>
                        <input type="hidden" name="airport_id" id="airport_id" value="">
                        <input type="hidden" name="airline_ids[]" id="airline_ids" value="">
                        <input type="hidden" name="fromDate" id="from_date" value="">
                        <input type="hidden" name="toDate" id="to_date" value="">
                        <input type="hidden" name="time_zone" id="time_zone" value="">
                        <div class="row">
                            <div class="col-md-12">
                                <button type="button" id="loadMoreBtn" data-next-page="" class="submitButton"> Load
                                    More</button>
                            </div>
                        </div>

                        @include('pages.apps.hr-module.staff-roaster.partial.published-staff-list')
                    </div>
                </div>
            @endcan
           
        </div>

    </div>

  

    @push('scripts')
        <script>
            $(document).ready(function() {
                $(".toggleTable").hide();
                $(".toggleRow").click(function() {
                    $(this).closest('tr').next().find('.toggleTable').slideToggle(500);
                });
            });
        </script>

        <script src="{{ asset('datetimepicker/jquery.datetimepicker.full.min.js') }}"></script>
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
        <script>
            $(document).ready(function() {
                let isTableInitailized = false;
                $('a[href="#TrainingsandOfficeDuties"]').on('shown.bs.tab', function() {
                    if (!isTableInitailized) {
                        isTableInitailized = true;
                        // console.log("clicked")
                        if ($.fn.DataTable.isDataTable('#rosterTable')) {
                            $('#rosterTable').DataTable().destroy();
                        }
                        getEquipmentDetails();
                    }
                });

                function getEquipmentDetails() {
                    if ($.fn.DataTable.isDataTable('#rosterTable')) {
                        $('#rosterTable').DataTable().destroy();
                    }
                    $('#rosterTable').DataTable({
                        processing: true,
                        searching: true,
                        paging: true,
                        scrollX: true,
                        pageLength: 500,
                        lengthMenu: [
                            [10, 25, 50, 100, 500, -1],
                            [10, 25, 50, 100, 500, "All"]
                        ],
                        dom: 'lfrtip',
                        fixedHeader: true,
                        fixedColumns: {
                            leftColumns: 3
                        },
                        ajax: "{{ route('searchListReport') }}",
                        columns: [{
                                data: 'DT_RowIndex',
                                name: 'DT_RowIndex',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'staff_no',
                                name: 'staff_no'
                            },
                            {
                                data: 'first_name',
                                name: 'first_name'
                            },
                            {
                                data: 'last_name',
                                name: 'last_name'
                            },
                            {
                                data: 'position_name',
                                name: 'position_name'
                            },
                            {
                                data: 'costcenter',
                                name: 'costcenter'
                            },
                            {
                                data: 'company',
                                name: 'company'
                            },
                            {
                                data: 'airlinebase',
                                name: 'base'
                            },
                            {
                                data: 'condition_name',
                                name: 'condition_name'
                            },
                            {
                                data: 'airline',
                                name: 'airline'
                            },

                            {
                                data: 'shift',
                                name: 'shift'
                            },
                            {
                                data: 'time_in',
                                name: 'time_in'
                            },
                            {
                                data: 'time_out',
                                name: 'time_out'
                            },
                            {
                                data: 'actual_time_in',
                                name: 'actual_time_in'
                            },
                            {
                                data: 'actual_time_out',
                                name: 'actual_time_out'
                            },
                            {
                                data: 'remark',
                                name: 'remark'
                            },
                            {
                                data: 'created_at',
                                name: 'created_at'
                            },
                            {
                                data: 'updated_at',
                                name: 'updated_at'
                            }
                        ]
                    });
                };

            });
        </script>
        <script>
            $('#airline_id').select2({

                dropdownAutoWidth: true,
                templateResult: formatAirlineOption,
                templateSelection: formatAirlineOption,
                closeOnSelect: false
            });

            function formatAirlineOption(option) {
                if (!option.id) {
                    return option.text;
                }
                if (option.text === "select all") {
                    var $option = $('<div class="airline-option">Select All</div>');
                } else {
                    var $option = $(
                        '<div class="airline-option">' +
                        '<span class="airline-option-iata">' + (option.element.dataset.iata || ' ') + '</span> | ' +
                        '<span class="airline-option-icao">' + option.element.dataset.icao + '</span> | ' +
                        option.text.split('|')[2].trim() +
                        '</div>'
                    );
                }
                return $option;
            }

            $('#airline_id').on('select2:select', function(e) {
                const selectedValue = e.params.data.id;
                const $select = $(this);
                if (selectedValue === "select-all") {
                    $select.find('option').not(':selected').not('[value="select-all"]').prop('selected', true);
                    $select.trigger('change');
                    $select.select2("close");
                }
            });


            $('#airline_id').on('change', function() {
                const $select = $(this);
                const allOptions = $select.find('option:not([value="select-all"])');
                const selectedOptions = $select.val()?.length || 0;
                const allSelected = selectedOptions === allOptions.length;

                if (allSelected) {
                    $select.find('option[value="select-all"]').prop('selected', true).text("select All");
                } else {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                if (selectedOptions > 0) {
                    $select.next('span.select2').find('ul').html(
                        `<li class="select2-selection__choice">${selectedOptions} selected</li>`);
                }
            });


            $(document).ready(function() {
                $('#airport_id').select2({
                    dropdownAutoWidth: true,
                    templateResult: formatOption, // Customize option appearance
                    templateSelection: formatSelection // Customize selected item
                });

                // Format options with minimized spacing
                function formatOption(option) {
                    if (!option.id) return option.text; // For placeholder
                    const iata = $(option.element).data('iata');
                    const icao = $(option.element).data('icao');

                    return $(
                        `<div style="display: grid; grid-template-columns: 30px 5px 30px 5px 2fr; gap: 3px;">
                    <span>${iata}</span>
                    <span>|</span>
                    <span>${icao}</span>
                </div>`
                    );
                }

                // Format the selected option
                function formatSelection(option) {
                    if (!option.id) return option.text; // For placeholder
                    const iata = $(option.element).data('iata');
                    const icao = $(option.element).data('icao');
                    return `${iata} | ${icao}`;
                }
            });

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
                    onChangeDateTime: function(ct, $i) {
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
            $(document).ready(function() {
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

            $(document).ready(function() {
                $(".toggleTable").hide();
                $(".toggleRow").click(function() {
                    $(this).closest('tr').next().find('.toggleTable').slideToggle(500);
                });
            });
            $(document).ready(function() {
                // $('.select2').select2();
                $('#designation_id').select2();
                $('#report_id').select2();
                $('#department_id').select2();
                $('#branch_id').select2();
            });

            $(document).ready(function() {
                $('#generateReportButton').on('click', function() {
                    // alert('tst');
                    // Show loader
                    $('#loader').show();

                    $.ajax({
                        url: '{{ route('admin.generateReport') }}',
                        type: 'POST',
                        data: $('#generateReportForm').serialize(),
                        success: function(response) {
                            // Hide loader
                            if (response.nextPageUrl) {
                                $('#loadMoreBtn').show();
                            } else {
                                $('#loadMoreBtn').hide();
                            }
                            $('#loader').hide();
                            $('#airport_id').val(response.airportId);
                            $('#airline_ids').val(response.airline_ids);
                            $('#from_date').val(response.fromDate);
                            $('#to_date').val(response.toDate);
                            $('#time_zone').val(response.time_zone);
                            $('#loadMoreBtn').data('next-page', response.nextPageUrl);
                            if (response.html) {
                                $('#reportResult').html(response.html);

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
                        },
                        error: function(xhr) {
                            // Hide loader
                            $('#loader').hide();

                            if (xhr.status === 422) {
                                // Validation error
                                let errors = JSON.parse(xhr.responseText).errors;
                                let errorMessage = '';
                                for (let key in errors) {
                                    errorMessage += errors[key].join('<br>');
                                }
                                // Show validation errors
                                $('#reportResult').html('<div class="alert alert-danger">' +
                                    errorMessage + '</div>');
                            } else if (xhr.status === 404) {
                                // Show message if no records found
                                $('#reportResult').html('<p>No records found.</p>');
                            } else {
                                console.log(xhr.responseText);
                                alert('An error occurred. Please try again.');
                            }
                        }

                    });
                });
            });


            $(document).ready(function() {
                // Initially hide the button if no next page is provided
                let nextPageUrl = $('#loadMoreBtn').data('next-page');
                if (!nextPageUrl) {
                    $('#loadMoreBtn').hide(); // Hide the button if no next page is available
                } else {
                    $('#loadMoreBtn').show();
                }
                let currentPage = 1;
                // Handle the Load More button click
                $(document).on('click', '#loadMoreBtn', function() {
                    currentPage++;
                    let nextPageUrl = $(this).data('next-page');

                    if (nextPageUrl) {
                        $.ajax({
                            url: nextPageUrl,
                            method: 'POST',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content'),
                                airport_id: $('#airport_id').val(), // Preserving validated airport_id
                                airline_ids: $('#airline_ids').val().split(
                                    ','), // Preserving validated airline_ids
                                from_date: $('#from_date').val(), // Can be omitted on page > 1
                                to_date: $('#to_date').val(), // Can be omitted on page > 1
                                time_zone: $('#time_zone').val(),
                                page: currentPage // Sending page for pagination
                            },
                            beforeSend: function() {
                                $('#loadMoreBtn').text('Loading...').attr('disabled',
                                    true); // Disable button during loading
                            },
                            success: function(response) {
                                // Append the new flights data to the existing flight container
                                $('#flight-container').append(response.html);
                                initializeMultiSelect();
                                // Update the next page URL or hide the button if no more data
                                if (response.nextPageUrl) {
                                    $('#loadMoreBtn').data('next-page', response.nextPageUrl);
                                    $('#loadMoreBtn').text('Load More').attr('disabled',
                                        false); // Re-enable the button
                                } else {
                                    $('#loadMoreBtn').hide(); // No more data, hide the button
                                }

                            },
                            error: function() {
                                // alert('Something went wrong! Please try again.');
                                $('#loadMoreBtn').text('Load More').attr('disabled',
                                    false); // Re-enable the button on error
                            }
                        });
                    }
                });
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
    @endpush
</x-fullscreen-layout>
