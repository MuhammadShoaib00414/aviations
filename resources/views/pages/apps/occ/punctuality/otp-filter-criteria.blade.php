<div class="card my-2">
    <div class="card-body py-3 px-5">
        <div class="row">
            <h4 class="text-muted">Filter Criteria</h4>
            <hr class="m-0">
            <div class="col-md-3 mt-4">
                <label class="mb-0 ps-6">Airline</label>
                <div class="d-flex">
                    <div class="w-10px"></div>
                    <div class="input-group justify-content-center">
                        <select class="multiselect" name="airline[]" multiple style="width: 90%">
                            @foreach ($airlines as $airline)
                                <option value="{{ $airline->id }}" {{ in_array($airline->id, (array) request('airline')) ? 'selected' : '' }}>
                                    <span class=" mb-0 ml-0 w-35px"> {{ $airline->iata }} | {{ $airline->icao }} |
                                        {{ $airline->name }} </span>
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mt-4 ">
                <label class="mb-0 ps-5 w-65px">Airport</label>
                <select class="multiselect" name="airport[]" multiple="multiple">
                    @foreach ($airports as $airport)
                        <option value="{{ $airport->id }}" {{ in_array($airport->id, (array) request('airport')) ? 'selected' : '' }}>
                            {{ $airport->iata_code }} | {{ $airport->icao_code }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 mt-4 ">
                <label class="mb-0 ps-6 w-60px">Type</label>
                <div class="input-group justify-content-center">
                    <select class="input rounded h-25px" name="type" style="width:90%">
                        <option value="All" selected>All</option>
                        <option value="Departure">Departure</option>
                        <option value="Arrival">Arrival</option>
                    </select>
                </div>
            </div>

            <div class="col-md-3 mt-4 ">
                <label class="mb-0 w-60px">Sector</label>
                <div class="input-group justify-content-center">
                    <select class="multiselect" name="itinerary[]" multiple="multiple">
                        @foreach ($delayFlights as $data)
                            <option value="{{ $data->itinerary }}">
                                {{ $data->itinerary }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3 mt-4">
                <div>
                    <label class="mb-0 ps-8">From</label>
                </div>
                <div class="d-flex">
                    <input id="fromToRadio" class="form-check-input w-17px h-15px mt-1-3" type="radio"
                        name="filterType">
                    <input id="dateFrom" class="input rounded h-25px datepicker ms-2" name="date_from"
                        autocomplete="off">
                </div>
            </div>
            <div class="col-md-3 mt-4">
                <label class="mb-0 ps-2 w-65px">To </label>
                <input placeholder="" class="input rounded h-25px datepicker" name="date_to" autocomplete="off"
                    id="dateTo">
            </div>
            <div class="col-md-3 mt-4 from_to_show_default">
                <div>
                    <label class="mb-0 ps-8">Month</label>
                </div>
                <div class="d-flex">
                    <input id="monthYearRadio" class="form-check-input me-2 w-17px h-15px mt-1-3" type="radio"
                        name="filterType" checked>
                    <select id="monthSelect" name="month[]" class="multiselect input rounded h-25px" multiple>
                        <option value="1">Jan</option>
                        <option value="2">Feb</option>
                        <option value="3">Mar</option>
                        <option value="4">Apr</option>
                        <option value="5">May</option>
                        <option value="6">Jun</option>
                        <option value="7">Jul</option>
                        <option value="8">Aug</option>
                        <option value="9">Sep</option>
                        <option value="10">Oct</option>
                        <option value="11">Nov</option>
                        <option value="12">Dec</option>
                        <!-- Other months -->
                    </select>

                </div>
            </div>

            <div class="col-md-3 mt-4 from_to_show_default">
                <div>
                    <label class="mb-0 ps-4 w-65px">Year</label>
                </div>
                <div class="d-flex">
                    <select id="yearSelect" name="year[]" class="multiselect input rounded h-25px" multiple>
                        @for ($year = 2018; $year <= 2026; $year++)
                            <option value="{{ $year }}">{{ $year }}</option>
                        @endfor
                    </select>
                </div>
            </div>


            <div class="col-md-3 mt-4 from_to_show_none d-none">
                <div>
                    <label class="mb-0 ps-8">Month</label>
                </div>
                <div class="d-flex">
                    <input id="monthYearRadio" class="form-check-input me-2 w-17px h-15px mt-1-3" type="radio"
                        name="filterType" checked>
                    <select id="monthSelect" name="month[]" class="multiselect input rounded h-25px" multiple>
                        <option value="1">Jan</option>
                        <option value="2">Feb</option>
                        <option value="3">Mar</option>
                        <option value="4">Apr</option>
                        <option value="5">May</option>
                        <option value="6">Jun</option>
                        <option value="7">Jul</option>
                        <option value="8">Aug</option>
                        <option value="9">Sep</option>
                        <option value="10">Oct</option>
                        <option value="11">Nov</option>
                        <option value="12">Dec</option>
                        <!-- Other months -->
                    </select>

                </div>
            </div>

            <div class="col-md-3 mt-4 from_to_show_none d-none">
                <div>
                    <label class="mb-0 ps-4 w-65px">Year</label>
                </div>
                <div class="d-flex">
                    <select id="yearSelect" name="year[]" class="multiselect input rounded h-25px" multiple>
                        @for ($year = 2018; $year <= date('Y'); $year++)
                            <option value="{{ $year }}">{{ $year }}</option>
                        @endfor
                    </select>
                </div>
            </div>

        </div>
        <div class="row p-5">
            <div class="col-md-3 mt-4 ">
                <label class="mb-0 w-80px">Period</label>

                <select class="input rounded h-25px" id="tabSelector" style="width: 90%">
                    <option value="yearly" selected>Yearly</option>
                    <!-- <option value="quarterly">Quarterly</option> -->
                    <option value="monthly">Monthly</option>
                    <!-- <option value="weekly">Weekly</option>
                            <option value="weekdays">Weekdays</option> -->
                    <option value="daily">Daily</option>
                </select>

            </div>
            <div class="col-md-3 mt-4 ">
                <label class="mb-0 w-100px">Flight Number</label>
                <div class="input-group justify-content-center">
                    <select class="multiselect" name="flights[]" multiple="multiple">
                        @foreach ($flights as $flight)
                            <option value="{{ $flight->id }}">
                                {{ $flight->flight_info }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>


        </div>
    </div>
    <div class="card-footer p-3">
        <div class="col-sm-12 mt-1 ">
            <div class="d-flex justify-content-end pe-6">
                <button type="button"
                    class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-6"
                    id="resetBtn">
                    Reset <i class="fa-refresh fa-solid"></i>
                </button>
                <button type="submit" id="generateBtn"
                    class="submitButton h-30px d-flex justify-content-between align-items-center w-95px me-0">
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


</div>

<script src="{{ asset('hrm/assets/js/plugins/simple-datatables.js') }}"></script>
<script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>


@push('scripts')
    <script src="{{asset('multiselect/jquery.multiselect.js')}}"></script>

    <script>
          document.addEventListener('DOMContentLoaded', () => {
            const fromToRadio = document.getElementById('fromToRadio');
            const monthYearRadio = document.getElementById('monthYearRadio');
            const monthSelect = $('#monthSelect'); // Using jQuery selector for multiselect
            const yearSelect = $('#yearSelect');
            const dateFrom = $('#dateFrom');
            const dateTo = $('#dateTo');

            function toggleInputs() {
                if (fromToRadio.checked) {

                    $('.from_to_show_default').addClass('d-none');
                    $('.from_to_show_none').removeClass('d-none');

                    // Enable "From and To" inputs, disable "Month and Year" selects
                    dateFrom.prop('disabled', false);
                    dateTo.prop('disabled', false);

                    // Reset the values in the "Month and Year" selects
                    monthSelect.prop('disabled', true);
                    yearSelect.prop('disabled', true);


                    // Clear Select2 dropdowns (deselect all options)
                    monthSelect.val([]).trigger('change'); // Clear Select2 and reset
                    yearSelect.val([]).trigger('change'); // Clear Select2 and reset
                } else if (monthYearRadio.checked) {
                    $('.from_to_show_default').removeClass('d-none');
                    $('.from_to_show_none').addClass('d-none');
                    // Enable "Month and Year" multiselects, disable "From and To" inputs
                    monthSelect.prop('disabled', false);
                    yearSelect.prop('disabled', false);

                    dateFrom.prop('disabled', true);
                    dateTo.prop('disabled', true);

                    // Reset the values in the "From and To" date inputs
                    dateFrom.val('');
                    dateTo.val('');
                }
            }

            // Attach event listeners to radio buttons
            $('#fromToRadio, #monthYearRadio').on('change', toggleInputs);

            // Initialize the state on page load
            toggleInputs();
        });
        $(document).ready(function () {
            // Initialize multiselect
            $('.multiselect').multiselect({
                search: true,
                selectAll: true,
                placeholder: 'Select options',
                maxHeight: 200,
                buttonWidth: '100%'
            });

            // Handle Generate button click
            $('#generateBtn').on('click', function (e) {
                e.preventDefault();
                var filters = {
                    airline: $("select[name='airline[]']").val(),
                    airport: $("select[name='airport[]']").val(),
                    type: $("select[name='type']").val(),
                    itinerary: $("select[name='itinerary[]']").val(),
                    date_from: $("input[name='date_from']").val(),
                    date_to: $("input[name='date_to']").val(),
                    month: $("select[name='month[]']").val(),
                    year: $("select[name='year[]']").val(),
                    period: $("select[name='period']").val(),
                    flights: $("select[name='flights[]']").val()
                };

                // Send filters via AJAX
                $.ajax({
                    url: '/get-opt-data',
                    method: 'GET',
                    data: filters,
                    success: function (response) {
                        // Handle success
                    },
                    error: function (error) {
                        // Handle error
                    }
                });
            });

            // Handle Reset button click
            $('#resetBtn').on('click', function () {
                $('select.multiselect').val(null).multiselect('refresh');
                $('input.datepicker').val('');
                $('select[name="type"]').val('All');
                $('#tabSelector').val('yearly');
            });
        });
    </script>

    <script>
        // $('.multiselect').multiselect({
        //     search: true,
        //     selectAll: true,
        //     placeholder: 'Select options',
        //     selectAllText: 'Select All',
        //     maxHeight: 200,
        //     buttonWidth: '100%'
        // });
        // $(document).ready(function () {
        //     $('.multiselect').multiselect({
        //         columns: 1,
        //         texts: {
        //             placeholder: 'Select',
        //             search: 'Search'
        //         },
        //         search: true,
        //         selectAll: true
        //     });

        // });

        $(document).ready(function () {
            // On click of the Generate button
            // $('#generateBtn').on('click', function (e) {
            //     e.preventDefault(); // Prevent form submission

            //     var filters = {
            //         airline_id: $("select[name='airline_id']").val(),
            //         airport_id: $("select[name='airport_id']").val(),
            //         type: $("select[name='type']").val(),
            //         sector: $("select[name='sector']").val(),
            //         flight_id: $("select[name='flight_id']").val(),
            //         from_date: $("input[name='from_date']").val(),
            //         to_date: $("input[name='to_date']").val(),
            //         year: $("select[name='year']").val(),
            //         month: $("select[name='month']").val(),
            //         period: $("select[name='period']").val(),
            //     };

            //     // AJAX request to fetch filtered data
            //     $.ajax({
            //         url: '/get-opt-data', // Your backend route
            //         type: 'GET',
            //         data: filters,
            //         success: function (data) {
            //             // Update the page with the filtered data
            //             $('#filteredResults').html(data); // Assuming your results are inside this container
            //         }
            //     });
            // });

            // On click of Reset button
            $('#resetBtn').on('click', function () {
                // Alert for debugging purposes (optional)
                alert('Resetting filters');

                // Reset all dropdowns and inputs
                $("select").val('').trigger('change'); // Reset all select elements and trigger change for select2/multiselect updates
                $("input[type='radio']").prop('checked', false); // Uncheck all radio buttons
                $(".datepicker").val(''); // Clear datepicker fields

                // Reset specific multiselect
                $(".multiselect").multiselect("clearSelection"); // Clear selections for multiselect

                // Clear additional filter fields if necessary
                $(".fillter").val('');
                $(".year").val('');
            });

        });
        // On click of the Generate button
        $(document).ready(function () {
            // On click of the Generate button
            // $('#generateBtn').on('click', function (e) {
            //     e.preventDefault(); // Prevent form submission

            //     var filters = {
            //         airline_id: $("select[name='airline_id']").val(),
            //         airport_id: $("select[name='airport_id']").val(),
            //         type: $("select[name='type']").val(),
            //         sector: $("select[name='sector']").val(),
            //         flight_id: $("select[name='flight_id']").val(),
            //         from_date: $("input[name='from_date']").val(),
            //         to_date: $("input[name='to_date']").val(),
            //         year: $("select[name='year']").val(),
            //         month: $("select[name='month']").val(),
            //         period: $("select[name='period']").val(),
            //     };

            //     // AJAX request to fetch filtered data
            //     $.ajax({
            //         url: '/get-opt-punctuality-data', // Your backend route
            //         type: 'GET',
            //         data: filters,
            //         success: function (data) {
            //             fetchDataAndInitChart();
            //             // Update the page with the filtered data
            //             $('#filteredResult').html(data); // Assuming your results are inside this container
            //         }
            //     });
            // });


        });

        $(document).ready(function () {
            var staffList = $('#filteredResult').DataTable({
                processing: true,
                serverSide: false,
                paging: false, // No pagination needed for this table
                ajax: {
                    url: "{{ url('get-opt-punctuality-data') }}",
                    type: "GET",
                    data: function (d) {
                        d.airline_id = $('select[name="airline_ids[]"]').val();
                        d.airport_id = $('select[name="airport_id[]"]').val();
                        d.type = $('select[name="type[]"]').val();
                        d.from_date = $('input[name="from_date"]').val();
                        d.to_date = $('input[name="to_date"]').val();
                    }
                },
                columns: [
                    {
                        data: 'color_class',
                        render: function (data) {
                            return `<div class="colorBox w-60px h-20px ${data}"></div>`;
                        },
                        orderable: false,
                        searchable: false,
                    },
                    { data: 'time_category', className: 'align-middle' },
                    { data: 'count', className: 'align-middle' },
                    {
                        data: 'percentage',
                        className: 'align-middle',
                        render: function (data) {
                            return data + '%';
                        },
                    },
                ],
            });


            $('#search-input').on('keyup', function () {
                staffList.search($(this).val()).draw();
            });
            $('.multiselect, .datepicker, input[name="fillter"], .fillter, year').on('change', function () {
                //  fetchDataAndInitChart();
                // staffList.ajax.reload();
            });
        });


        function getBgColorClass(timeCategory) {
            if (timeCategory === "On-Time") return "bg-success";
            if (timeCategory === "Within 15 mins") return "bg-success bg-opacity-50";
            if (timeCategory === "Within 30 mins") return "bg-danger bg-opacity-25";
            if (timeCategory === "Within 60 mins") return "bg-danger bg-opacity-50";
            if (timeCategory === "Above 60 mins") return "bg-danger";
            return "";
        }



        $(document).ready(function () {
            var staffList = $('#delayCodeTable').DataTable({
                processing: true,
                serverSide: true, // Enabling server-side processing
                paging: false, // No pagination needed for this table
                ajax: {
                    url: "{{ url('get-opt-delaycode-data') }}",
                    type: "GET",
                    data: function (d) {
                        // Dynamically pass the form field values to the request
                        d.airline_id = $('select[name="airline_ids[]"]').val();
                        d.airport_id = $('select[name="airport_id[]"]').val();
                        d.type = $('select[name="type[]"]').val();
                        d.from_date = $('input[name="from_date"]').val();
                        d.to_date = $('input[name="to_date"]').val();
                    }
                },
                columns: [
                    // { data: 'flight_id', name: 'flight_id' },
                    { data: 'flight_delays', name: 'flight_delays' },
                    { data: 'delayTime', name: 'delayTime' },
                    { data: 'flight_no', name: 'flight_no' },   // Delay count
                    { data: 'delayTime_count', name: 'delayTime_count' },  // Delay time count
                    { data: 'percentage', name: 'percentage' },  // Percentage
                ],
                order: [[0, 'asc']] // Optional: Ordering the data by flight_id initially (optional)
            });

            $('#search-input').on('keyup', function () {
                staffList.search($(this).val()).draw();
            });

            $('.multiselect, .datepicker, input[name="fillter"], .fillter, .year').on('change', function () {
                // staffList.ajax.reload(); // Reload the DataTable with the new filter values
            });
        });


    </script>

@endpush
@push('scripts')
    <script>
        function airline_handling_airports() {
            if ($.fn.DataTable.isDataTable('#optnetworkTable')) {
                $('#optnetworkTable').DataTable().destroy();
            }
            var staffList = $('#optnetworkTable').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                dom: 'lfrtip',
                fixedHeader: true,
                scrollX: true, // Enable horizontal scrolling
                fixedColumns: {
                    leftColumns: 5 // Freeze the first three columns
                },
                language: {
                    info: "_TOTAL_ entries"
                },
                ajax: {
                    url: "{{ url('get-opt-data') }}",
                    type: "GET",
                    data: function (d) {
                        // Gather filter data dynamically
                        d.airline_id = $('select[name="airline_ids[]"]').val();
                        d.airport_id = $('select[name="airport_id[]"]').val();
                        d.type = $('select[name="type[]"]').val();
                        d.sector = $('select[name="itinerary[]"]').val();
                        d.flight_number = $('select[name="flights[]"]').val();
                        d.from_date = $('input[name="from_date"]').val();
                        d.to_date = $('input[name="to_date"]').val();
                        d.year = $('select[name="year"]').val();
                        d.month = $('select[name="month"]').val();
                        d.period = $('select[name="period"]').val();
                    }
                },
                columns: [
                    { data: 'no', orderable: false, searchable: false },
                    {
                        data: 'airline',
                        render: function (data) {
                            return `
                                                                    <div class="d-flex align-items-center">
                                                                        ${data.logo_url ? `<img src="/storage/airline_img/${data.logo_url}" alt="${data.name}" class="me-2" style="max-width: 60px; max-height: 40px;">` : ''}

                                                                    </div>
                                                                `;
                        },
                        orderable: false,
                        searchable: true
                    },
                    { data: 'date' },
                    {
                        data: 'flight_number',
                        render: function (data) {
                            // Replace "#" with the desired URL or dynamic link
                            return `<a class="text-danger" target="_blank" href="#">${data}</a>`;
                        },
                        orderable: true,
                        searchable: true
                    },
                    { data: 'note' },
                    { data: 'from' },
                    { data: 'to' },
                    { data: 'ac' },
                    { data: 'ac_type' },
                    { data: 'std' },
                    { data: 'ptd' },
                    { data: 'etd' },
                    { data: 'abn' },

                    {
                        data: 'dl1',
                        render: function (data) {
                            return `<a class="text-danger" target="_blank" href="#">${data}</a>`;
                        }
                    },
                    {
                        data: 'time1',
                        render: function (data) {
                            return `<a class="text-danger" target="_blank" href="#">${data}</a>`;
                        }
                    },
                    {
                        data: 'dl2',
                        render: function (data) {
                            return `<a class="text-danger" target="_blank" href="#">${data}</a>`;
                        }
                    },
                    {
                        data: 'time2',
                        render: function (data) {
                            return `<a class="text-danger" target="_blank" href="#">${data}</a>`;
                        }
                    },
                    {
                        data: 'dl3',
                        render: function (data) {
                            return `<a class="text-danger" target="_blank" href="#">${data}</a>`;
                        }
                    },
                    {
                        data: 'time3',
                        render: function (data) {
                            return `<a class="text-danger" target="_blank" href="#">${data}</a>`;
                        }
                    },
                    { data: 'sta' },
                    { data: 'pta' },
                    { data: 'eta' },
                    { data: 'ata' },
                    { data: 'tdn' },
                ],
            });

            $('#search-input').on('keyup', function () {
                staffList.search($(this).val()).draw();
            });
            $('.multiselect, .datepicker, input[name="fillter"], .fillter, year').on('change', function () {
                // staffList.ajax.reload();
            });

            $('#airlineHandlingAirportSearch').on('keyup', function () {
                DataTable.search($('#airlineHandlingAirportSearch').val()).draw();
            });

        };
        $('#generateBtn').on('click', function () {
            airline_handling_airports();
        });
    </script>
@endpush