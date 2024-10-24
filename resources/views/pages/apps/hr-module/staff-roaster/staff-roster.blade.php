<x-fullscreen-layout>
    @push('styles')
        <style>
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
        </style>
        <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('datetimepicker/jquery.datetimepicker.css') }}">
    @endpush

    @section('title')
        Staff Roster
    @endsection
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <div class="container-fluid">
        <div class="main-logo mt-6">
            <img alt="Logo" src="assets/media/logo/logo_client.png" class="h-60px">

        </div>
        <hr>
        <ul class="nav nav-tabs nav-line-tabs mt-4" role="tablist">
            @if (request()->has('key'))
                <li class="nav-item-inner" role="presentation">
                    <a href="staff-roster"
                        class="{{ !request()->has('key') ? 'active nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0' : 'nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0' }}">
                        Roster
                    </a>
                </li>
            @else
                <li class="nav-item-inner" role="presentation">
                    <a role="tab" aria-selected="{{ !request()->has('key') ? 'true' : 'false' }}"
                        data-bs-toggle="tab" href="#Roster"
                        class="{{ !request()->has('key') ? 'active nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0' : 'nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0' }}">
                        Roster
                    </a>
                </li>
            @endif
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="false" href="#TrainingsandOfficeDuties" data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0">
                    Trainings and Office Duties
                </a>
            </li>
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="{{ request()->has('key') ? 'true' : 'false' }}" href="#LoadAndPublish"
                    data-bs-toggle="tab"
                    class="{{ request()->has('key') ? 'active nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0' : 'nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0' }}">
                    Load And Publish
                </a>
            </li>
        </ul>

        <div class="tab-content">
            {{-- tab-pane fade show active  --}}
            <div class="tab-pane fade {{ !request()->has('key') ? 'show active' : '' }}" id="Roster" role="tabpanel"
                aria-labelledby="flightsTab-tab">
                <form id="generateReportForm">
                    @csrf
                    <div class="row mt-4">
                        <div class="col-lg-2 mt-2 col-sm-6 d-flex mt-2">
                            <div class="w-60px mt-0">
                                Airport
                            </div>
                            <div class="input-group">
                                <select class="input rounded h-25px" name="airport_id" required>
                                    <option value="">Select Airport</option>
                                    @foreach ($airports as $airport)
                                        <option value="{{ $airport->id }}">
                                            {{ $airport->icao_code }} | {{ $airport->iata_code }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-2 mt-2 col-sm-6 d-flex mt-2">
                            <div class="w-60px mt-0">
                                Airline
                            </div>
                            <div class="input-group">
                                <select name="airline_ids[]" multiple class="input rounded multiselect h-20px" required>
                                    @foreach ($airlines as $airline)
                                        <option value="{{ $airline->id }}">
                                            {{ $airline->iata }} | {{ $airline->icao }} | {{ $airline->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-2 mt-2 col-sm-6 d-flex">
                            <div class="w-60px mt-0">
                                From
                            </div>
                            <div class="input-group">
                                <input required type="text" name="from_date" autocomplete="off"
                                    class="input rounded h-25px current_date datepicker">
                            </div>
                        </div>
                        <div class="col-lg-2 mt-2 col-sm-6 d-flex">
                            <div class="w-60px mt-0">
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
                            <div class="d-flex g-2" role="group" aria-label="Basic example">
                                <button type="button"
                                    class="submitButton h-30px d-flex justify-content-between align-items-center w-100px"
                                    id="generateReportButton">Generate<div
                                        class="icon-box bg-white rounded-circle p-1  d-flex justify-content-center align-items-center ms-2">
                                        <svg version="1.0" xmlns="http://www.w3.org/2000/svg" class="w-15px h-15px" viewBox="0 0 512.000000 512.000000"
                                        preserveAspectRatio="xMidYMid meet">

                                       <g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)"
                                       fill="#000000" stroke="none">
                                       <path d="M3140 4953 c-58 -22 -109 -95 -110 -155 0 -15 18 -62 40 -104 39 -73
                                       40 -76 18 -72 -235 51 -365 68 -528 68 -798 0 -1536 -454 -1898 -1168 -309
                                       -607 -308 -1318 1 -1926 33 -66 76 -136 94 -157 74 -82 201 -66 255 31 30 55
                                       20 119 -35 215 -223 393 -284 880 -168 1332 166 645 702 1163 1351 1307 207
                                       45 395 57 588 35 105 -11 282 -46 295 -58 4 -4 -34 -27 -84 -51 -116 -55 -144
                                       -89 -144 -171 0 -65 18 -98 76 -137 61 -42 100 -31 399 112 146 70 277 139
                                       293 154 34 32 52 88 43 135 -7 37 -283 526 -319 566 -39 42 -117 63 -167 44z"/>
                                       <path d="M4197 3726 c-109 -39 -136 -138 -71 -256 132 -244 206 -472 233 -722
                                       49 -451 -83 -919 -362 -1288 -60 -78 -210 -233 -292 -300 -425 -348 -986 -484
                                       -1525 -369 -52 12 -98 24 -103 28 -4 4 33 26 83 50 116 55 145 89 145 172 0
                                       96 -58 154 -153 154 -52 -1 -80 -12 -322 -129 -146 -70 -277 -139 -293 -154
                                       -34 -32 -52 -88 -43 -135 7 -37 283 -526 319 -566 48 -52 122 -64 188 -31 46
                                       24 75 66 85 123 5 35 1 51 -34 119 -23 43 -37 78 -32 78 4 0 46 -9 92 -20 112
                                       -27 320 -50 444 -50 1017 0 1894 720 2093 1719 76 377 41 792 -95 1158 -43
                                       115 -145 321 -181 364 -47 55 -115 77 -176 55z"/>
                                       <path d="M2485 3576 c-58 -26 -82 -66 -144 -235 -68 -186 -101 -246 -184 -337
                                       -90 -99 -179 -152 -373 -223 -176 -65 -215 -89 -240 -148 -18 -41 -18 -105 0
                                       -146 25 -60 64 -84 235 -146 202 -74 254 -104 356 -206 102 -102 132 -154 206
                                       -356 38 -104 69 -173 86 -191 74 -77 194 -78 265 -1 18 18 49 86 87 192 74
                                       202 104 254 206 356 102 102 154 132 356 206 171 62 210 86 235 146 18 41 18
                                       105 0 146 -25 60 -64 84 -235 146 -202 74 -254 104 -356 206 -102 102 -132
                                       154 -206 356 -62 171 -86 210 -146 235 -41 18 -109 17 -148 0z m105 -602 c75
                                       -142 273 -336 403 -395 34 -15 34 -23 0 -38 -130 -59 -328 -253 -403 -395 -14
                                       -25 -27 -46 -30 -46 -3 0 -16 21 -30 46 -75 142 -273 336 -403 395 -34 15 -34
                                       23 0 38 130 59 328 253 403 395 14 25 27 46 30 46 3 0 16 -21 30 -46z"/>
                                       </g>
                                       </svg>

                                    </div></button>
                                <button type="button"
                                    class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-100px">Save
                                    <div
                                        class="icon-box bg-white rounded-circle p-1  d-flex justify-content-center align-items-center ms-2">
                                        <svg version="1.0" xmlns="http://www.w3.org/2000/svg" class="w-15px h-15px"
                                            viewBox="0 0 512.000000 512.000000" preserveAspectRatio="xMidYMid meet">

                                            <g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)"
                                                fill="#000000" stroke="none">
                                                <path d="M521 4944 c-169 -45 -301 -180 -346 -351 -23 -86 -23 -3980 0 -4066
                                   45 -173 178 -307 350 -352 52 -13 293 -15 2035 -15 2155 0 2025 -3 2142 56 71
                                   36 159 123 197 193 65 122 61 10 61 1818 0 1387 -2 1649 -14 1676 -18 41
                                   -1012 1033 -1049 1047 -19 7 -552 10 -1675 9 -1405 0 -1655 -2 -1701 -15z
                                   m1081 -826 c3 -520 3 -523 26 -568 35 -72 75 -114 144 -151 l63 -34 725 0 725
                                   0 51 27 c76 40 107 70 145 140 l34 63 3 523 3 522 127 0 127 0 433 -433 432
                                   -432 -2 -1597 c-3 -1595 -3 -1597 -24 -1624 -49 -66 -58 -69 -265 -72 l-189
                                   -3 0 588 c0 490 -3 598 -15 646 -45 173 -178 307 -350 352 -88 22 -2381 23
                                   -2468 0 -173 -45 -307 -178 -352 -350 -13 -50 -15 -152 -15 -648 l0 -588 -189
                                   3 c-207 3 -216 6 -265 72 l-21 27 -3 1952 c-1 1074 0 1966 3 1984 7 40 49 91
                                   90 109 23 10 136 13 527 14 l497 0 3 -522z m1598 42 l0 -480 -640 0 -640 0 0
                                   480 0 480 640 0 640 0 0 -480z m566 -2426 c15 -11 37 -33 48 -48 21 -27 21
                                   -39 24 -617 l2 -589 -1280 0 -1280 0 0 574 c0 383 4 584 11 603 14 37 47 73
                                   84 89 25 11 240 13 1197 11 1161 -2 1167 -2 1194 -23z" />
                                            </g>
                                        </svg>
                                    </div>
                                </button>
                                <button type="button"
                                    class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-100px">Reset
                                    <div
                                        class="icon-box bg-white rounded-circle p-1 d-flex justify-content-center align-items-center">
                                        <svg version="1.0" xmlns="http://www.w3.org/2000/svg" class="w-15px h-15px"
                                            viewBox="0 0 512.000000 512.000000" preserveAspectRatio="xMidYMid meet">

                                            <g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)"
                                                fill="#000000" stroke="none">
                                                <path d="M3795 4479 c-128 -30 -196 -167 -150 -299 8 -23 15 -44 15 -47 0 -2
                                   -26 14 -57 35 -207 139 -488 245 -763 288 -139 22 -419 22 -557 1 -419 -66
                                   -777 -245 -1072 -537 -560 -553 -725 -1392 -415 -2117 266 -622 841 -1059
                                   1513 -1148 126 -17 353 -19 471 -5 771 96 1400 625 1621 1363 60 203 97 527
                                   69 611 -16 48 -63 102 -111 127 -70 35 -180 20 -237 -34 -50 -46 -65 -94 -73
                                   -233 -14 -222 -59 -396 -155 -589 -205 -413 -580 -699 -1054 -801 -121 -27
                                   -439 -27 -560 0 -474 102 -849 387 -1054 801 -108 218 -156 422 -156 665 0
                                   709 476 1299 1179 1461 129 30 405 37 542 14 183 -30 344 -86 496 -171 l66
                                   -37 -29 -12 c-75 -31 -131 -128 -122 -209 8 -65 50 -130 106 -163 l47 -28 350
                                   -3 c417 -4 436 -2 505 68 39 38 50 58 61 104 l13 58 -122 367 c-105 317 -127
                                   372 -156 404 -53 58 -135 83 -211 66z"></path>
                                            </g>
                                        </svg>
                                    </div>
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
                                <input class="form-check-input h-20px w-20px mt-1" type="radio"
                                    name="flexRadioDefault2" id="flexRadioDefault2">
                                <p class="form-check-label text-dark fs-6 ms-2 mt-1" for="flexRadioDefault2">
                                    Auto Roster
                                </p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 d-flex">
                            <div class="form-check d-flex">
                                <input class="form-check-input h-20px w-20px mt-1" type="checkbox" value="1"
                                    id="manual_roster" name="manual_roster">
                                <p class="form-check-label text-dark fs-6 ms-2 mt-1" for="manual_roster">
                                    Manual Roster
                                </p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 d-flex">
                            <div class="form-check d-flex">
                                <input class="form-check-input h-20px w-20px mt-1" type="checkbox" value="1"
                                    id="include_roster_staff" name="include_roster_staff">
                                <p class="form-check-label text-dark fs-6 ms-2 mt-1" for="include_roster_staff">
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
                            <div class="form-check d-flex">
                                <input class="form-check-input h-20px w-20px mt-1" type="checkbox" value="1"
                                    id="airport_license" name="airport_license">
                                <p class="form-check-label text-dark fs-6 ms-2 mt-1" for="airport_license">
                                    Airport License Check
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 d-flex">
                            <div class="form-check d-flex">
                                <input class="form-check-input h-20px w-20px mt-1" type="checkbox" value="1"
                                    id="airline_license" name="airline_license">
                                <p class="form-check-label text-dark fs-6 ms-2 mt-1" for="airline_license">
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
                        <div class="col-lg-4 col-sm-6 d-flex">
                            <div class="mt-n2 d-flex" role="group" aria-label="Basic example">
                                <button type="button"
                                    class="submitButton h-30px submitButton-info w-90px d-flex justify-content-between align-items-center ps-3">Load
                                    Flights
                                    {{-- <div
                                        class="icon-box bg-white rounded-circle p-1  d-flex justify-content-center align-items-center ms-1">
                                        <svg version="1.0" xmlns="http://www.w3.org/2000/svg" class="w-15px h-15px"  viewBox="0 0 512.000000 512.000000"
                                        preserveAspectRatio="xMidYMid meet">

                                       <g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)"
                                       fill="#000000" stroke="none">
                                       <path d="M2525 5105 c-225 -49 -410 -234 -461 -462 -21 -96 -15 -240 15 -334
                                       81 -255 349 -434 622 -415 153 10 267 59 378 162 129 119 193 263 194 439 1
                                       118 -13 183 -60 284 -49 104 -168 224 -273 275 -128 62 -279 81 -415 51z"/>
                                       <path d="M1051 4424 c-90 -30 -162 -77 -228 -147 -106 -112 -153 -228 -153
                                       -379 0 -169 48 -286 165 -403 112 -113 236 -165 392 -165 158 0 286 53 399
                                       166 112 111 164 238 164 397 0 156 -52 280 -165 392 -117 118 -234 165 -405
                                       165 -75 0 -111 -6 -169 -26z"/>
                                       <path d="M4028 4136 c-48 -13 -62 -21 -111 -65 -99 -89 -100 -259 -2 -356 57
                                       -58 117 -79 203 -73 135 10 231 113 232 248 0 166 -162 291 -322 246z"/>
                                       <path d="M511 2959 c-197 -35 -375 -225 -400 -429 -27 -212 55 -386 243 -513
                                       104 -70 297 -89 428 -43 149 53 281 191 323 340 20 68 22 212 5 277 -30 110
                                       -127 239 -229 303 -95 60 -247 87 -370 65z"/>
                                       <path d="M4584 2736 c-188 -87 -238 -331 -99 -484 20 -23 62 -54 93 -69 76
                                       -37 182 -39 257 -5 248 113 238 461 -17 567 -59 24 -172 20 -234 -9z"/>
                                       <path d="M1094 1465 c-191 -60 -324 -241 -324 -440 0 -129 48 -241 141 -330
                                       103 -98 244 -145 377 -125 118 18 179 48 262 129 247 242 148 651 -186 765
                                       -57 19 -209 20 -270 1z"/>
                                       <path d="M3968 1357 c-150 -63 -234 -194 -226 -351 6 -131 82 -244 204 -306
                                       37 -18 69 -25 134 -28 118 -5 183 19 266 102 83 83 107 148 102 266 -5 97 -27
                                       154 -91 226 -90 102 -265 143 -389 91z"/>
                                       <path d="M2565 806 c-75 -19 -132 -52 -192 -112 -232 -232 -102 -630 225 -686
                                       130 -22 256 19 352 115 81 80 120 173 120 282 0 268 -247 465 -505 401z"/>
                                       </g>
                                       </svg>
                                    </div> --}}
                                </button>
                                <button type="button"
                                    class="submitButton h-30px submitButton w-100px d-flex justify-content-between align-items-center px-1">Add
                                    Flight
                                    <div
                                        class="icon-box bg-white rounded-circle p-1  d-flex justify-content-center align-items-center ms-1">
                                        <svg version="1.0" xmlns="http://www.w3.org/2000/svg" class="w-15px h-15px"
                                            viewBox="0 0 512.000000 512.000000" preserveAspectRatio="xMidYMid meet">

                                            <g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)"
                                                fill="#000000" stroke="none">
                                                <path d="M2330 5110 c-494 -48 -950 -230 -1350 -538 -195 -150 -448 -432 -594
                                   -662 -63 -99 -186 -351 -230 -471 -49 -134 -102 -340 -128 -499 -31 -195 -31
                                   -565 0 -760 45 -276 116 -498 237 -745 132 -269 269 -460 489 -681 221 -220
                                   412 -357 681 -489 247 -121 469 -192 745 -237 195 -31 565 -31 760 0 276 45
                                   498 116 745 237 269 132 460 269 681 489 220 221 357 412 489 681 88 179 132
                                   296 180 476 63 240 78 371 78 649 0 278 -15 409 -78 649 -48 180 -92 297 -180
                                   476 -132 269 -269 460 -489 681 -221 220 -412 357 -681 489 -246 121 -474 193
                                   -740 235 -147 23 -475 34 -615 20z m468 -401 c488 -53 934 -270 1288 -623 415
                                   -415 634 -943 634 -1526 0 -583 -219 -1111 -634 -1526 -415 -415 -943 -634
                                   -1526 -634 -583 0 -1111 219 -1526 634 -415 415 -634 943 -634 1526 0 583 219
                                   1111 634 1526 349 349 800 569 1276 623 110 12 376 13 488 0z" />
                                                <path d="M2515 3761 c-67 -17 -127 -74 -144 -138 -7 -24 -11 -190 -11 -440 l0
                                   -403 -390 0 c-251 0 -408 -4 -442 -11 -65 -14 -129 -73 -148 -136 -27 -89 18
                                   -191 102 -232 43 -20 56 -21 461 -21 l416 0 3 -422 c3 -407 4 -425 24 -463 11
                                   -22 40 -53 63 -70 37 -26 51 -30 111 -30 60 0 74 4 111 30 23 17 52 48 63 70
                                   20 38 21 56 24 463 l3 422 416 0 c405 0 418 1 461 21 84 41 129 143 102 232
                                   -19 63 -83 122 -148 136 -34 7 -191 11 -442 11 l-390 0 0 403 c0 250 -4 416
                                   -11 440 -11 43 -59 101 -98 121 -35 18 -99 26 -136 17z" />
                                            </g>
                                        </svg>
                                    </div>
                                </button>
                                <button type="button"
                                    class="submitButton h-30px w-80px d-flex justify-content-between align-items-center px-1">Add
                                    all
                                    <div
                                        class="icon-box bg-white rounded-circle p-1  d-flex justify-content-center align-items-center ms-1">
                                        <svg version="1.0" xmlns="http://www.w3.org/2000/svg" class="w-15px h-15px"
                                            viewBox="0 0 512.000000 512.000000" preserveAspectRatio="xMidYMid meet">

                                            <g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)"
                                                fill="#000000" stroke="none">
                                                <path d="M2330 5110 c-494 -48 -950 -230 -1350 -538 -195 -150 -448 -432 -594
                                   -662 -63 -99 -186 -351 -230 -471 -49 -134 -102 -340 -128 -499 -31 -195 -31
                                   -565 0 -760 45 -276 116 -498 237 -745 132 -269 269 -460 489 -681 221 -220
                                   412 -357 681 -489 247 -121 469 -192 745 -237 195 -31 565 -31 760 0 276 45
                                   498 116 745 237 269 132 460 269 681 489 220 221 357 412 489 681 88 179 132
                                   296 180 476 63 240 78 371 78 649 0 278 -15 409 -78 649 -48 180 -92 297 -180
                                   476 -132 269 -269 460 -489 681 -221 220 -412 357 -681 489 -246 121 -474 193
                                   -740 235 -147 23 -475 34 -615 20z m468 -401 c488 -53 934 -270 1288 -623 415
                                   -415 634 -943 634 -1526 0 -583 -219 -1111 -634 -1526 -415 -415 -943 -634
                                   -1526 -634 -583 0 -1111 219 -1526 634 -415 415 -634 943 -634 1526 0 583 219
                                   1111 634 1526 349 349 800 569 1276 623 110 12 376 13 488 0z" />
                                                <path d="M2515 3761 c-67 -17 -127 -74 -144 -138 -7 -24 -11 -190 -11 -440 l0
                                   -403 -390 0 c-251 0 -408 -4 -442 -11 -65 -14 -129 -73 -148 -136 -27 -89 18
                                   -191 102 -232 43 -20 56 -21 461 -21 l416 0 3 -422 c3 -407 4 -425 24 -463 11
                                   -22 40 -53 63 -70 37 -26 51 -30 111 -30 60 0 74 4 111 30 23 17 52 48 63 70
                                   20 38 21 56 24 463 l3 422 416 0 c405 0 418 1 461 21 84 41 129 143 102 232
                                   -19 63 -83 122 -148 136 -34 7 -191 11 -442 11 l-390 0 0 403 c0 250 -4 416
                                   -11 440 -11 43 -59 101 -98 121 -35 18 -99 26 -136 17z" />
                                            </g>
                                        </svg>
                                    </div>
                                </button>
                                <button id="saveReportButton"
                                    class="submitButton h-30px submitButton-green w-125px d-flex justify-content-between align-items-center text-nowrap">Save
                                    Changes
                                    <div
                                        class="icon-box bg-white rounded-circle p-1  d-flex justify-content-center align-items-center ms-1">
                                        <svg version="1.0" xmlns="http://www.w3.org/2000/svg" class="w-15px h-15px"
                                            viewBox="0 0 512.000000 512.000000" preserveAspectRatio="xMidYMid meet">

                                            <g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)"
                                                fill="#000000" stroke="none">
                                                <path d="M521 4944 c-169 -45 -301 -180 -346 -351 -23 -86 -23 -3980 0 -4066
                               45 -173 178 -307 350 -352 52 -13 293 -15 2035 -15 2155 0 2025 -3 2142 56 71
                               36 159 123 197 193 65 122 61 10 61 1818 0 1387 -2 1649 -14 1676 -18 41
                               -1012 1033 -1049 1047 -19 7 -552 10 -1675 9 -1405 0 -1655 -2 -1701 -15z
                               m1081 -826 c3 -520 3 -523 26 -568 35 -72 75 -114 144 -151 l63 -34 725 0 725
                               0 51 27 c76 40 107 70 145 140 l34 63 3 523 3 522 127 0 127 0 433 -433 432
                               -432 -2 -1597 c-3 -1595 -3 -1597 -24 -1624 -49 -66 -58 -69 -265 -72 l-189
                               -3 0 588 c0 490 -3 598 -15 646 -45 173 -178 307 -350 352 -88 22 -2381 23
                               -2468 0 -173 -45 -307 -178 -352 -350 -13 -50 -15 -152 -15 -648 l0 -588 -189
                               3 c-207 3 -216 6 -265 72 l-21 27 -3 1952 c-1 1074 0 1966 3 1984 7 40 49 91
                               90 109 23 10 136 13 527 14 l497 0 3 -522z m1598 42 l0 -480 -640 0 -640 0 0
                               480 0 480 640 0 640 0 0 -480z m566 -2426 c15 -11 37 -33 48 -48 21 -27 21
                               -39 24 -617 l2 -589 -1280 0 -1280 0 0 574 c0 383 4 584 11 603 14 37 47 73
                               84 89 25 11 240 13 1197 11 1161 -2 1167 -2 1194 -23z" />
                                            </g>
                                        </svg>
                                    </div>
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

            <div class="tab-pane fade" id="TrainingsandOfficeDuties" role="tabpanel"
                aria-labelledby="trainingsTab-tab">

                <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
                    @foreach ($handling_airlines as $handling_airline)
                        <li class="nav-item-inner ms-2" role="presentation">
                            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2 text-dark border-0 position-relative"
                                role="tab" aria-selected="false" href="javascript:void(0);"
                                data-airport-id="{{ $handling_airline->id }}"
                                onclick="loadEmployees({{ $handling_airline->id }})">
                                {{ $handling_airline->iata_code }}
                                <span class="underline"></span>
                            </a>
                        </li>
                    @endforeach
                </ul>
                <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active"
                            role="tab" aria-selected="false" href="#List" data-bs-toggle="tab"
                            tabindex="-1">
                            List
                            <span class="underline"></span>
                        </a>
                    </li>
{{--                    <li class="nav-item-inner ms-2" role="presentation">--}}
{{--                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"--}}
{{--                            role="tab" aria-selected="false" href="#Create" data-bs-toggle="tab"--}}
{{--                            tabindex="-1">--}}
{{--                            Create--}}
{{--                            <span class="underline"></span>--}}
{{--                        </a>--}}
{{--                    </li>--}}
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                            role="tab" aria-selected="false" href="#MultipleInput" data-bs-toggle="tab"
                            tabindex="-1">
                            Multiple Input
                            <span class="underline"></span>
                        </a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="List" role="tabpanel"
                        aria-labelledby="flightsTab-tab">

                        <div class="data-table table-responsive align-middle mb-5">
                            <table class="table align-middle w-100 tableStandard" id="emailGroupsTable">
                                <thead class="text-center">
                                    <tr>
                                        <th class="px-5">No</th>
                                        <th class="px-5" nowrap="nowrap">Staff No</th>
                                        <th class="px-5" nowrap="nowrap">First Name</th>
                                        <th class="px-5" nowrap="nowrap">Last Name</th>
                                        <th class="px-5" nowrap="nowrap">Position</th>
                                        <th class="px-5" nowrap="nowrap">Cost Center</th>
                                        <th class="px-5 text-nowrap">Company</th>
                                        <th class="px-5 text-nowrap">Base</th>
                                        <th class="px-5 text-nowrap">Condition</th>
                                        <th class="px-5 text-nowrap">Airline</th>
                                        <th class="px-5 text-nowrap">Shift</th>
                                        <th class="px-5 text-nowrap">From</th>
                                        <th class="px-5 text-nowrap">To</th>
                                        <th class="px-5 text-nowrap">Actual Time In</th>
                                        <th class="px-5 text-nowrap">Acutal Time Out</th>
                                        <th class="px-5 text-nowrap">RMKS</th>
                                        <th class="px-5 text-nowrap">Created at</th>
                                        <th class="px-5 text-nowrap">Updated by</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($listData as $data)
                                        <tr>
                                            <td style="text-align:start !important">{{ $loop->iteration }}</td>
                                            <td style="text-align:start !important">{{ $data->staff_no }}</td>
                                            <td style="text-align:start !important" class="text-start">
                                                {{ $data->first_name }} </td>
                                            <td style="text-align:start !important" class="text-start">
                                                {{ $data->last_name }}</td>
                                            <td style="text-align:start !important" class="text-nowrap text-start">
                                                {{ $data->position_name }}</td>
                                            <td style="text-align:start !important"></td>
                                            <td style="text-align:start !important" class="text-nowrap">
                                                {{ $data->company }}</td>
                                            <td style="text-align:start !important">{{ $data->airline_icao_code }}
                                            </td>
                                            <td style="text-align:start !important" class="text-nowrap text-start">
                                                {{ $data->condition_name }}
                                            </td>
                                            <td style="text-align:start !important">{{ $data->airline_icao_code }}
                                            </td>
                                            <td style="text-align:start !important" class="text-nowrap">
                                                {{ $data->shift_name }}</td>
                                            <td style="text-align:start !important" class="text-nowrap">
                                                {{ $data->time_in }}/td>
                                            <td style="text-align:start !important" class="text-nowrap">
                                                {{ $data->time_out }}</td>
                                            <td style="text-align:start !important" class="text-nowrap">
                                                {{ $data->actual_time_in }}</td>
                                            <td style="text-align:start !important" class="text-nowrap">
                                                {{ $data->actual_time_out }}</td>
                                            <td style="text-align:start !important">{{ $data->remark }}</td>
                                            <td style="text-align:start !important" class="text-nowrap">
                                                {{ $data->created_at ? $data->created_at->format('Y-m-d H:i:s') : 'N/A' }}
                                            </td>
                                            <td style="text-align:start !important" class="text-nowrap">
                                                {{ $data->updated_at ? $data->updated_at->format('Y-m-d H:i:s') : 'N/A' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
{{--                    <div class="tab-pane fade" id="Create" role="tabpanel" aria-labelledby="flightsTab-tab">--}}
{{--                        @include('pages.apps.hr-module.staff-roaster.create')--}}
{{--                    </div>--}}
                    <div class="tab-pane fade  " id="MultipleInput" role="tabpanel"
                        aria-labelledby="flightsTab-tab">
                        <ul class="nav nav-tabs nav-line-tabs border-0" role="tablist">
                            <li class="nav-item-inner" role="presentation"><a
                                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-1 text-dark rounded border-0 active"
                                    role="tab" data-bs-toggle="tab" href="#CreateMultiple" data-folder-id="9">
                                    Create</a></li>
                            <li class="nav-item-inner" role="presentation"><a
                                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-1 text-dark rounded border-0"
                                    role="tab" data-bs-toggle="tab" href="#Query" data-folder-id="9">
                                    Query</a></li>
                            <li class="nav-item-inner" role="presentation"><a
                                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-1 text-dark rounded border-0"
                                    role="tab" data-bs-toggle="tab" href="#Conditions" data-folder-id="9">
                                    Condition</a></li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="CreateMultiple">
                                @include('pages.apps.hr-module.staff-roaster.multiple-inputs')
                            </div>

                            <div class="tab-pane fade" id="Query">
                                <div class="row px-3 mt-4">
                                    <div class="col-lg-3 col-sm-6 d-flex">
                                        <label class="text-end pe-1 w-75px">Staff</label>
                                        <div class="input-group">
                                            <select autocomplete="off" class="input rounded h-25px">
                                                <option>SELECT</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 d-flex">
                                        <label class="text-end pe-1 w-75px">Condition</label>
                                        <div class="input-group d-flex">
                                            <select autocomplete="off" class="input rounded h-25px">
                                                <option>SELECT</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 d-flex">
                                        <label class="text-end pe-1 w-75px">SLA</label>
                                        <div class="input-group">
                                            <select autocomplete="off" class="input rounded h-25px">
                                                <option>SELECT</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row px-3 mt-4">
                                    <div class="col-lg-3 col-sm-6 d-flex">
                                        <label class="text-end pe-1 w-75px">Airline</label>
                                        <div class="input-group">
                                            <select autocomplete="off" class="input rounded h-25px">
                                                <option>SELECT</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 d-flex">
                                        <label class="text-end pe-1 w-75px">Shift</label>
                                        <div class="input-group">
                                            <select autocomplete="off" class="input rounded h-25px">
                                                <option>SELECT</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 d-flex">
                                        <label class="text-end pe-1 w-75px">Start</label>
                                        <div class="input-group">
                                            <input required="" name="text" autocomplete="off"
                                                class="input rounded h-25px datetimepicker-input" value="">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 d-flex">
                                        <label class="text-end pe-1 w-75px">End</label>
                                        <div class="input-group">
                                            <input required="" name="text" autocomplete="off"
                                                class="input rounded h-25px datetimepicker-input" value="">
                                        </div>
                                    </div>

                                </div>
                                <button type="button" class="submitButton mt-2">Search</button>
                                <div class="row mt-2">
                                    <div class="col searchCol ">
                                        <div class="d-flex align-items-center position-relative">
                                            <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            <input type="text" data-kt-docs-table-filter="search"
                                                id="airlineOperatorSearch" name="datatables-search"
                                                class="input rounded py-2 w-250px ps-15" placeholder="Search"
                                                fdprocessedid="ol4mhp">
                                        </div>
                                    </div>
                                    <div class="col-sm-5 mt-1 ">
                                        <div class="d-flex justify-content-end exportBtns">
                                            <button type="button" class="btn btn-primary btn-sm  me-3"
                                                data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end"
                                                fdprocessedid="bectcv">
                                                <i class="ki-duotone ki-exit-up fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                Export Report
                                            </button>
                                            <div id="kt_datatable_export_menu"
                                                class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                                data-kt-menu="true">
                                                <div class="menu-item px-3">
                                                    <a href="#" class="menu-link px-3"
                                                        data-kt-export="copy">Copy
                                                        to clipboard</a>
                                                </div>
                                                <div class="menu-item px-3">
                                                    <a href="#" class="menu-link px-3"
                                                        data-kt-export="excel">Export as Excel</a>
                                                </div>
                                                <div class="menu-item px-3">
                                                    <a href="#" class="menu-link px-3"
                                                        data-kt-export="csv">Export as CSV</a>
                                                </div>
                                                <div class="menu-item px-3">
                                                    <a href="#" class="menu-link px-3"
                                                        data-kt-export="pdf">Export as PDF</a>
                                                </div>
                                            </div>
                                            <div id="kt_datatable_export_buttons" class="d-none"></div>
                                            <div data-kt-docs-table-toolbar="base">
                                                <button type="button" class="btn btn-primary btn-sm"
                                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end"
                                                    fdprocessedid="84tfr">
                                                    <i class="ki-duotone ki-filter fs-2">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                    Filters
                                                </button>
                                                <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                                    data-kt-menu="true" id="kt-toolbar-filter">
                                                    <div class="px-7 py-5">
                                                        <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                                    </div>
                                                    <div class="separator border-gray-200"></div>
                                                    <div class="px-7 py-5">
                                                        <section class="mb-10">
                                                            <label
                                                                class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                            <div class="d-flex flex-column flex-wrap fw-semibold">
                                                                <select
                                                                    class="form-select form-select-sm form-select-solid"
                                                                    name="filter_status" id="filter_status">

                                                                    <option selected="" value="Y">Online
                                                                    </option>
                                                                    <option value="N">Offline</option>&gt;
                                                                </select>
                                                            </div>
                                                        </section>

                                                        <div class="d-flex justify-content-end">
                                                            <button
                                                                class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                                data-kt-menu-dismiss="true"
                                                                data-kt-docs-table-filter="reset">Reset</button>
                                                            <button class="btn-filter-apply btn btn-sm btn-primary"
                                                                data-kt-menu-dismiss="true"
                                                                data-kt-docs-table-filter="filter">Apply</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table mt-1 tableStandard" id="">
                                        <thead class="text-center">
                                            <tr>
                                                <th class="px-5 align-middle text-center w-1">No.</th>
                                                <th class="px-5" scope="col">Staff</th>
                                                <th class="px-5" scope="col" nowrap="nowrap">Station</th>
                                                <th class="px-5" scope="col" nowrap="nowrap">Condition</th>
                                                <th class="px-5" scope="col" nowrap="nowrap">Airline</th>
                                                <th class="px-5" scope="col" nowrap="nowrap">Note</th>
                                                <th class="px-5" scope="col" nowrap="nowrap">PLN-Start Date Time
                                                </th>
                                                <th class="px-5" scope="col" nowrap="nowrap">ACT-Start Date Time
                                                </th>
                                                <th class="px-5" scope="col" nowrap="nowrap">PLN-Release Date
                                                    Time</th>
                                                <th class="px-5" scope="col" nowrap="nowrap">ACT-Release Date
                                                    Time</th>
                                                <th class="px-5" scope="col">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($QueryTabData as $employee)
                                                <tr>
                                                    <td>1</td>
                                                    <td>{{ $employee->first_name }} {{ $employee->last_name }}
                                                    </td>
                                                    <td>{{ $employee->airline_icao_code ?? 'N/A' }}</td>
                                                    <td>{{ $employee->condition_name ?? 'N/A' }} </td>
                                                    <td>{{ $employee->airline_iata_code . ' | ' . $employee->airline_iata_code }}
                                                    </td>

                                                    <td> {{ $employee->remark ?? 'N/A' }}</td>
                                                    <td>{{ $employee->time_in }}</td>
                                                    <td>{{ $employee->actual_time_in }} </td>
                                                    <td>{{ $employee->time_out }}</td>
                                                    <td>{{ $employee->actual_time_out }} </td>
                                                    <td>
                                                        <div class="btn-group btn-group-sm" role="group">
                                                            <button class="editBtn rounded-start">Edit</button>
                                                            <button class="deleteBtn rounded-end">Delete</button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="Conditions">
                                <div class="add-button col-11 col-lg-3 mt-2 text-md-start">
                                    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium"
                                        data-bs-toggle="modal" data-bs-target="#CreateCondition">
                                        <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                                        Add New Condition
                                    </button>
                                </div>

                                <div class="data-table table-responsive">
                                    <table class="table dataTable no-footer mt-4 tableStandard" id="conditionsTable">
                                        <thead>
                                            <tr>
                                                <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                                                <th class="text-start align-middle text-nowrap px-5">Name</th>
                                                <th class="text-center align-middle text-nowrap px-5 w-25">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($conditions as $condition)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td style="text-align: start !important">{{ $condition->name }}
                                                    </td>
                                                    <td>
                                                        <div class="btn-group btn-group-sm" role="group">
                                                            <button class="editBtn rounded-start"
                                                                data-id="{{ $condition->id }}"
                                                                data-name="{{ $condition->name }}"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#CreateCondition">
                                                                Edit
                                                            </button>
                                                            <button class="deleteBtn rounded-end"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#">Delete</button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Modal for Adding/Editing a Condition -->
                                <div class="modal fade" id="CreateCondition" tabindex="-1" role="dialog"
                                    aria-labelledby="conditionLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content bg-light">
                                            <form method="POST" id="conditionForm">
                                                @csrf
                                                <!-- Hidden input for condition ID (for edit) -->
                                                <input type="hidden" id="condition_id" name="condition_id">

                                                <div class="modal-header darkbluebg text-white px-2 py-0">
                                                    <h5 class="modal-title fs-6 text-white fw-bold" id="modalTitle">
                                                        Add
                                                        New Condition</h5>
                                                    <button type="button"
                                                        class="close w-30px rounded-circle deleteBtn"
                                                        data-bs-dismiss="modal" aria-label="Close">
                                                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                                    </button>
                                                </div>

                                                <div class="modal-body py-2">
                                                    <div class="row">
                                                        <div class="col-sm-12 d-flex my-5">
                                                            <label class="w-175px">Condition Name</label>
                                                            <div class="input-group">
                                                                <input required="" name="condition_name"
                                                                    id="condition_name" type="text"
                                                                    autocomplete="off" class="input rounded">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="modal-footer pt-0">
                                                    <button type="button" class="submitButton submitButton-green w-100px"
                                                        id="submitCondition">Save Changes</button>
                                                </div>
                                            </form>
                                            <div id="response-message" class="alert d-none"></div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
            {{-- @dd($selectedRoster); --}}
            <div class="tab-pane fade {{ request()->has('key') ? 'show active' : '' }}" id="LoadAndPublish"
                role="tabpanel" aria-labelledby="publishTab-tab">

                <div class="row mt-4">
                    <div class="col-lg-4 col-sm-6 d-flex">
                        <label class="w-75px">Flights</label>
                        <div class="input-group">
                            <select id="flightSelect" class="input rounded h-25px">
                                @php
                                    // Get airport IDs and their details
                                    $airportIdsselected = $draftPublishedAirline->pluck('id')->toArray();
                                    $airportIds = $draftPublishedAirline->pluck('airport_id');
                                    $airports = DB::table('airports')->whereIn('id', $airportIds)->get()->keyBy('id');
                                    $currentDate = \Carbon\Carbon::now()->format('d/M/y');
                                    $selectedRosterId = $selectedRoster && $selectedRoster->id ?? null;
                                @endphp
                                <option value="" selected>Select</option>
                                @foreach ($draftPublishedAirline as $key => $value)
                                    @php
                                        $airport = $airports->get($value->airport_id);
                                        $statusText = $value->status == 1 ? 'Published' : 'Draft';
                                        $fromDate = \Carbon\Carbon::parse($value->from)->format('d/M/y');
                                        $toDate = \Carbon\Carbon::parse($value->to)->format('d/M/y');
                                        $encryptedId = encrypt($value->id);

                                        // Check if the current value is the selected one
                                        $isSelected = $value->id == $selectedRosterId ? 'selected' : '';
                                    @endphp
                                    <option value="{{ $encryptedId }}" {{ $isSelected }}>
                                        {{ $selectedRosterId }} - {{ $airport->iata_code }} | {{ $statusText }} on:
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
                    {{-- Include the specific partial Blade file --}}
                    @include('pages.apps.hr-module.staff-roaster.partial.staff-list')
                @endif
            </div>
        </div>

    </div>

    <div class="modal fade" id="CreateCondition" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="http://ams.test/assets/media/modal-icon.png" height="35px">
                        Add New Condition
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close" fdprocessedid="ffuepda">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex my-5">
                            <label class="w-175px">Name</label>
                            <div class="input-group">
                                <input required="" type="text" name="icao" autocomplete="off"
                                    class="input rounded" value="" fdprocessedid="r0dhhm">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="submit" class="submitButton w-100px" fdprocessedid="a6vxlh">Save
                        Changes</button>
                </div>
            </div>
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
                $('.select2').select2();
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
                                alert('Something went wrong! Please try again.');
                                $('#loadMoreBtn').text('Load More').attr('disabled',
                                    false); // Re-enable the button on error
                            }
                        });
                    }
                });
            });
            document.getElementById('loadFlightsBtn').addEventListener('click', function() {
                // Get the selected value from the dropdown
                var selectedValue = document.getElementById('flightSelect').value;

                // Check if a value is selected
                if (selectedValue) {
                    // Redirect to the URL with the selected key
                    window.location.href = "staff-roster?key=" + selectedValue;
                } else {
                    alert('Please select a flight first.');
                }
            });
            $(document).ready(function() {
                $('#publishBtn').on('click', function() {
                    var selectedOption = $('#flightSelect').val();

                    if (selectedOption) {
                        $.ajax({
                            url: '{{ route('admin.updateStatus') }}', // The route to your controller method
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}', // Laravel CSRF token
                                key: selectedOption // The encrypted ID from the selected option
                            },
                            success: function(response) {

                                setTimeout(function() {
                                    window.location.href =
                                        '{{ url('staff-roster') }}';
                                }, 3000);
                            },
                            error: function(xhr) {
                                // Handle error
                                alert('An error occurred: ' + xhr.responseText);
                            }
                        });
                    } else {
                        alert('Please select an option.');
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

            document.addEventListener('livewire:load', () => {
                Livewire.on('success', (message) => {
                    toastr.success(message);
                });
                Livewire.on('error', (message) => {
                    toastr.error(message);
                });
                Livewire.on('swal', (message, icon, confirmButtonText) => {
                    if (typeof icon === 'undefined') {
                        icon = 'success';
                    }
                    if (typeof confirmButtonText === 'undefined') {
                        confirmButtonText = 'Ok, got it!';
                    }
                    Swal.fire({
                        text: message,
                        icon: icon,
                        buttonsStyling: false,
                        confirmButtonText: confirmButtonText,
                        customClass: {
                            confirmButton: 'btn btn-primary'
                        }
                    });
                });
            });
        </script>

        <script>
            $(document).ready(function() {
                var conditionsTable = $('#conditionsTable').DataTable();

                $('#submitCondition').on('click', function(e) {
                    e.preventDefault();

                    var conditionId = $('#condition_id').val();
                    var url = conditionId ? "{{ route('hr.condition.update', '') }}/" + conditionId :
                        "{{ route('hr.condition.store') }}";
                    var type = conditionId ? 'PUT' : 'POST';

                    // Get form data
                    var formData = {
                        '_token': $('input[name="_token"]').val(),
                        'condition_name': $('#condition_name').val()
                    };

                    // AJAX request to submit form data
                    $.ajax({
                        url: url, // Laravel route
                        type: type,
                        data: formData,
                        success: function(response) {
                            // Hide the modal
                            $('#CreateCondition').modal('hide');

                            // Show success Toastr message
                            toastr.success(conditionId ? 'Condition updated successfully!' :
                                'Condition added successfully!');

                            // Optionally, reset the form after successful submission
                            $('#conditionForm')[0].reset();
                            $('#condition_id').val(''); // Clear the condition_id field

                            // Reload the DataTable with new data
                            conditionsTable.ajax.reload();
                        },
                        error: function(xhr, status, error) {
                            // Handle error
                            toastr.error('An error occurred while saving the condition.');
                        }
                    });
                });


                // Handle edit button click
                $('.editBtn').on('click', function() {
                    var conditionId = $(this).data('id');
                    var conditionName = $(this).data('name');

                    // Populate modal with existing data
                    $('#condition_id').val(conditionId);
                    $('#condition_name').val(conditionName);

                    // Change modal title
                    $('#modalTitle').text('Edit Condition');

                    // Show the modal
                    $('#CreateCondition').modal('show');
                });

                // Handle add button click
                $('.addBtn').on('click', function() {
                    // Reset modal for adding a new condition
                    $('#conditionForm')[0].reset();
                    $('#condition_id').val(''); // Clear the condition_id field

                    // Change modal title
                    $('#modalTitle').text('Add New Condition');

                    // Show the modal
                    $('#CreateCondition').modal('show');
                });
            });
        </script>

        <script>
            function loadEmployees(airportId) {
                // Set the selected airport ID in the hidden input
                $('#selectedAirportId').val(airportId);
                $('#multipleAirportId').val(airportId);

                // Remove active class from all tabs
                $('.nav-link').removeClass('active');

                // Add active class to the clicked tab
                $('[data-airport-id="' + airportId + '"]').addClass('active');


                // Make an AJAX request to fetch employees based on the selected airport
                $.ajax({
                    url: '{{ route('admin.getEmployeesByAirport') }}', // Replace with your route
                    type: 'GET',
                    data: {
                        airport_id: airportId
                    },
                    success: function(response) {
                        // Update the employees dropdown
                        let employeeDropdown = $('select[name="employee_id[]"]');
                        employeeDropdown.empty(); // Clear the dropdown
                        employeeDropdown.append('<option>SELECT</option>'); // Add default option

                        $.each(response.employees, function(key, employee) {
                            employeeDropdown.append('<option value="' + employee.id + '">' + employee.user
                                .airport.iata_code + '-' + employee.first_name + '-' + employee
                                .last_name + '</option>');
                        });
                    }
                });
            }
        </script>
    @endpush
</x-fullscreen-layout>
