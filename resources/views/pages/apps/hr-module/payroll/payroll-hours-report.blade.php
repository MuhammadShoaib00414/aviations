<x-default-layout>
    @section('title')
        Payroll Hours Report
    @endsection
    <style>
        .mt-1-3 {
            margin-top: 0.35rem
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="w-225px secondStep">Payroll Hours Report</a></li>
            </ul>
        </div>
    </div>
    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row justify-content-center">
                <h4 class="text-muted">Filter Criteria</h4>
                <hr class="m-0">
                <div class="col me-4 mt-4  ">
                    <label class="ms-2 mb-0 w-60px">Airport</label>
                    <select autocomplete="off" name="station_id[]" id="station_id" class="input rounded h-25px"
                        data-close-on-select="false" data-placeholder="Select Airport" data-allow-clear="true"
                        multiple="multiple" required>
                        <option value="select-all">Select All</option>
                        @foreach ($airports as $airport)
                            <option value="{{ $airport->iata_code }}" data-icao="{{ $airport->icao_code }}"
                                data-iata="{{ $airport->iata_code }}">
                                {{ $airport->icao_code }} | {{ $airport->iata_code }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col mx-4 mt-4 ">
                    <div>
                        <label class=" fs-7 my-0 ms-lg-9">From</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <input class="datepicker  input  rounded h-25px ms-2  ">
                    </div>
                </div>
                <div class="col mx-4 mt-4   ">
                    <label class="my-0 ms-2">To </label>
                    <input class="datepicker input  rounded h-25px" id="input4">
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class=" fs-7 my-0 ms-lg-9">Year</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <select class="input  rounded h-25px ms-2  ">
                            <option value="flight1">2023</option>
                            <option value="flight2">2022</option>
                            <option value="flight3">2021</option>
                        </select>
                    </div>
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class=" fs-7 my-0 ms-lg-9">Month</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <select class="input  rounded h-25px ms-2  ">
                            <option value="flight1">Jan</option>
                            <option value="flight2">Feb</option>
                            <option value="flight3">Mar</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer p-3">
            <div class="col-sm-12 mt-1 ">
                <div class="d-flex justify-content-end pe-3">
                    <button type="submit"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5"
                        fdprocessedid="nkv37y">
                        Reset
                        <i class="fa-refresh  fa-solid"></i> </button>
                    <button type="submit"
                        class="submitButton h-30px d-flex justify-content-between align-items-center w-95px ms-0"
                        fdprocessedid="unnfva">
                        Generate<svg version="1.0" xmlns="http://www.w3.org/2000/svg" class="w-22px h-22px"
                            viewBox="0 0 512.000000 512.000000" fill="white" stroke="white"
                            preserveAspectRatio="xMidYMid meet">

                            <g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)" fill="#ffff">
                                <path d="M3140 4953 c-58 -22 -109 -95 -110 -155 0 -15 18 -62 40 -104 39 -73
                                        40 -76 18 -72 -235 51 -365 68 -528 68 -798 0 -1536 -454 -1898 -1168 -309
                                        -607 -308 -1318 1 -1926 33 -66 76 -136 94 -157 74 -82 201 -66 255 31 30 55
                                        20 119 -35 215 -223 393 -284 880 -168 1332 166 645 702 1163 1351 1307 207
                                        45 395 57 588 35 105 -11 282 -46 295 -58 4 -4 -34 -27 -84 -51 -116 -55 -144
                                        -89 -144 -171 0 -65 18 -98 76 -137 61 -42 100 -31 399 112 146 70 277 139
                                        293 154 34 32 52 88 43 135 -7 37 -283 526 -319 566 -39 42 -117 63 -167 44z">
                                </path>
                                <path d="M4197 3726 c-109 -39 -136 -138 -71 -256 132 -244 206 -472 233 -722
                                        49 -451 -83 -919 -362 -1288 -60 -78 -210 -233 -292 -300 -425 -348 -986 -484
                                        -1525 -369 -52 12 -98 24 -103 28 -4 4 33 26 83 50 116 55 145 89 145 172 0
                                        96 -58 154 -153 154 -52 -1 -80 -12 -322 -129 -146 -70 -277 -139 -293 -154
                                        -34 -32 -52 -88 -43 -135 7 -37 283 -526 319 -566 48 -52 122 -64 188 -31 46
                                        24 75 66 85 123 5 35 1 51 -34 119 -23 43 -37 78 -32 78 4 0 46 -9 92 -20 112
                                        -27 320 -50 444 -50 1017 0 1894 720 2093 1719 76 377 41 792 -95 1158 -43
                                        115 -145 321 -181 364 -47 55 -115 77 -176 55z"></path>
                                <path d="M2485 3576 c-58 -26 -82 -66 -144 -235 -68 -186 -101 -246 -184 -337
                                        -90 -99 -179 -152 -373 -223 -176 -65 -215 -89 -240 -148 -18 -41 -18 -105 0
                                        -146 25 -60 64 -84 235 -146 202 -74 254 -104 356 -206 102 -102 132 -154 206
                                        -356 38 -104 69 -173 86 -191 74 -77 194 -78 265 -1 18 18 49 86 87 192 74
                                        202 104 254 206 356 102 102 154 132 356 206 171 62 210 86 235 146 18 41 18
                                        105 0 146 -25 60 -64 84 -235 146 -202 74 -254 104 -356 206 -102 102 -132
                                        154 -206 356 -62 171 -86 210 -146 235 -41 18 -109 17 -148 0z m105 -602 c75
                                        -142 273 -336 403 -395 34 -15 34 -23 0 -38 -130 -59 -328 -253 -403 -395 -14
                                        -25 -27 -46 -30 -46 -3 0 -16 21 -30 46 -75 142 -273 336 -403 395 -34 15 -34
                                        23 0 38 130 59 328 253 403 395 14 25 27 46 30 46 3 0 16 -21 30 -46z"></path>
                            </g>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-2 mb-4">
        <div class="col ms-0 searchCol ps-lg-10">
            <div class="d-flex align-items-center position-relative my-1">
                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                    class="input rounded py-2 w-250px ps-4" placeholder="Search">
            </div>
        </div>
        <div class="col-sm-5 mt-1 m-t-1">
            <div class="d-flex justify-content-end exportBtns">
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
                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                            clipboard</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                            Excel</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                            CSV</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                            PDF</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="data-table table-responsive  ">
        <table class="table tableStandard table-bordered border-dark mt-0 align-middle">
            <thead class="text-center">
                <tr>
                    <th nowrap="nowrap" class="px-5 align-middle">No</th>
                    <th class="px-5 align-middle" nowrap="nowrap">First Name</th>
                    <th nowrap="nowrap" class="px-5 align-middle">Last Name</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Base</th>
                    <th nowrap="nowrap" class="px-5 align-middle">Cost Centter</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Company</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Works Type</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Total Hours</th>
                    <th nowrap="nowrap" class="px-5 align-middle">Night Shift (NS)</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Weekend (WE)</th>
                    <th class="px-5 align-middle" nowrap="nowrap">Public Holiday (PH)</th>




                </tr>
            </thead>
            <tbody>

                <tr>
                    <td>1</td>
                    <td><a href="#">Donald</a></td>
                    <td>Liam</td>
                    <td>FRA</td>
                    <td>
                        1010
                    </td>
                    <td class="text-nowrap">Company</td>
                    <td class="text-nowrap">P</td>
                    <td class="text-nowrap">125.83</td>
                    <td>593</td>
                    <td>0
                    </td>

                    <td class="text-nowrap">331</td>



                </tr>
                <tr>
                    <td>2</td>
                    <td><a href="#">Adaora</a></td>
                    <td>Lens</td>
                    <td>FRA</td>
                    <td>
                        1010
                    </td>
                    <td class="text-nowrap">my Company</td>
                    <td class="text-nowrap">P</td>
                    <td class="text-nowrap">73</td>
                    <td>593</td>
                    <td>442
                    </td>

                    <td class="text-nowrap">0</td>


                </tr>
                <tr>
                    <td>3</td>
                    <td><a href="#">Ali</a></td>
                    <td>Khan</td>
                    <td>FRA</td>
                    <td>
                        1010
                    </td>
                    <td class="text-nowrap">my Company</td>
                    <td class="text-nowrap">P</td>
                    <td class="text-nowrap">40</td>
                    <td>593</td>
                    <td>0
                    </td>

                    <td class="text-nowrap">0</td>


                </tr>
                <tr>
                    <td>4</td>
                    <td><a href="#">Linda</a></td>
                    <td>John</td>
                    <td>FRA</td>
                    <td>
                        1010
                    </td>
                    <td class="text-nowrap">my Company</td>
                    <td class="text-nowrap">T</td>
                    <td class="text-nowrap">99</td>
                    <td>593</td>
                    <td>432
                    </td>

                    <td class="text-nowrap">31</td>

                </tr>
                <tr>
                    <td>5</td>
                    <td><a href="#">Jackie</a></td>
                    <td>Chan</td>
                    <td>FRA</td>
                    <td>
                        1010
                    </td>
                    <td class="text-nowrap">my Company</td>
                    <td class="text-nowrap">P</td>
                    <td class="text-nowrap">22</td>
                    <td>593</td>
                    <td>0
                    </td>

                    <td class="text-nowrap">231</td>


                </tr>
                <tr>
                    <td>6</td>
                    <td><a href="#">Jennifer</a></td>
                    <td>Jack</td>
                    <td>FRA</td>
                    <td>
                        1010
                    </td>
                    <td class="text-nowrap">my Company</td>
                    <td class="text-nowrap">T</td>
                    <td class="text-nowrap">42</td>
                    <td>593</td>
                    <td>0
                    </td>

                    <td class="text-nowrap">23</td>


                </tr>
                <tr>
                    <td>7</td>
                    <td><a href="#">Peter</a></td>
                    <td>Krause</td>
                    <td>FRA</td>
                    <td>
                        1010
                    </td>
                    <td class="text-nowrap">my Company</td>
                    <td class="text-nowrap">P</td>
                    <td class="text-nowrap">92</td>
                    <td>593</td>
                    <td>0
                    </td>

                    <td class="text-nowrap">0</td>


                </tr>
            </tbody>
        </table>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#station_id').select2({
                dropdownAutoWidth: true,
                templateResult: formatAirportOption,
                templateSelection: formatAirportSelection,
                closeOnSelect: false
            });

            function formatAirportOption(option) {
                if (!option.id) {
                    return option.text;
                }
                if (option.text === "Select All") {
                    return $('<div class="airport-option">Select All</div>');
                } else {
                    return $(
                        '<div class="airport-option">' +
                        '<span class="airport-option-iata">' + (option.element.dataset.iata || ' ') +
                        '</span> | ' +
                        '<span class="airport-option-icao">' + option.element.dataset.icao + '</span>' +
                        '</div>'
                    );
                }
            }


            function formatAirportSelection(option) {
                if (!option.id) {
                    return option.text;
                }
                if (option.text === "Select All") {
                    return "Select All";
                } else {
                    return option.element.dataset.iata + ' | ' + option.element.dataset.icao;
                }
            }


            $('#station_id').on('select2:select', function(e) {
                const selectedValue = e.params.data.id;
                const $select = $(this);
                if (selectedValue === "select-all") {

                    $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                        true);
                    $select.trigger('change');
                    $select.select2("close");
                }
            });


            $('#station_id').on('change', function() {
                const $select = $(this);
                const allOptions = $select.find('option:not([value="select-all"])');
                const selectedOptions = $select.find('option:not([value="select-all"]):selected').length;
                const allSelected = selectedOptions === allOptions.length;

                if (allSelected) {
                    $select.find('option[value="select-all"]').prop('selected', true).text("Select All");
                } else {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                const anyOptionUnselected = allOptions.toArray().some(option => !option.selected);

                if (anyOptionUnselected) {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                if (selectedOptions > 0) {
                    $select.next('span.select2').find('ul').html(
                        `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                    );
                } else {
                    $select.next('span.select2').find('ul').html('');
                }
            });

        })
    </script>
</x-default-layout>
