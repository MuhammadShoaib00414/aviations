<x-default-layout>
	<div id="flash-message-container">
        {!! Flasher::render() !!}
    </div>

    @push('styles')
        <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
        <style>
            .oceanBg {
                background: #016064d6 !important
            }

            #loader {
                text-align: center;
                background: rgb(0 0 0 / 31%);
                position: fixed;
                z-index: 100000;
                height: 100vh;
                width: 100%;
                top: 0px;
                backdrop-filter: blur(3px);
                left: 0;
                display: none;
            }

            .stLoader {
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
                animation: l3 1s infinite linear;
                margin: auto;
                position: relative;
                top: 50%;
            }

            @keyframes l3 {
                to {
                    transform: rotate(1turn)
                }
            }

            .oceanText {
                color: #016064d6 !important
            }

            label {
                display: inline-block;
                max-width: 100%;
                margin-bottom: 5px;
                margin-top: 0.15rem;
                font-weight: 500;
            }

            .input:focus~label,
            input:valid~label,
            select:valid~label,
            textarea:valid~label {
                display: inline-block !important;
                max-width: 100% !important;
                font-weight: 500 !important;
                color: black;
                transform: translateY(0%) scale(0.8);
            }

            .mt-1-3 {
                margin-top: 0.35rem
            }

            .card {
                --bs-card-box-shadow: 0px 4px 12px 0px rgba(0, 0, 0, .1);
            }

            .airline-option span,
            .airport-option span {
                display: inline-block;
            }

            .airline-option span.airline-option-iata {
                width: 20px;
            }

            .airline-option span.airline-option-icao {
                width: 27px;
            }

            span.airport-option-icao {
                width: 35px;
            }
            .hide{
                display:none;
            }
        </style>
    @endpush
    <div id="loader">
        <div class="stLoader"></div>
    </div>

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li ><a style="width: 217px" href="#" class="secondStep">FLT SCH - Schedule</a></li>
            </ul>
        </div>
    </div>

    <div class="card my-2">
        <form action="javascript:void(0)" id="scrapperForm">
            <div class="card-body py-3 px-5">
                <div class="row justify-content-center">
                    <h4 class="text-muted">Filter Criteria</h4>
                    <hr class="m-0">
                    @csrf

                    <div class="col mx-4 mt-4 ">
                        <label class="mb-0 ms-2" for="airline_id">Airline</label>
                        <div class="input-group">
                            <select autocomplete="off" class="input rounded" name="airline_id"
                                data-close-on-select="true" data-placeholder="Select Airline" data-allow-clear="true"  id="airline_id">
                                <option value="" selected disabled>Select Airline</option>
                                @foreach ($airlines as $airline)
	                                <option value="{{ $airline->id }}" class="airline-option"
	                                    data-icao="{{ $airline->icao }}"
	                                    data-iata="{{ empty($airline->iata) ? ' ' : $airline->iata }}">
	                                    <span>{{ $airline->icao }}</span> |
	                                    <span>{{ empty($airline->iata) ? ' ' : $airline->iata }}</span> |
	                                    {{ $airline->name }}
	                                </option>
	                            @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col mx-4 mt-4 ">
                        <label class="mb-0 ms-2" for="direction">Direction</label>
                        <div class="input-group">
                            <select name="direction" id="direction" class="input rounded">
                                <option value="">Select</option>
                                <option value="In Bound">In-Bound</option>
                                <option value="Out Bound">Out-Bound</option>
                            </select>
                        </div>
                    </div>

                    <div class="col mx-4 mt-3  ">
                        <label class="mb-0  ms-2" for="departure">Dep Airport</label>
                        <div class="input-group">
                            <select autocomplete="off" class="input airport rounded" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="departure" name="departure">
                                {{-- 
                                @foreach ($airports as $airport)
                                    <option value="{{ $airport->id }}" class="airport-option"
                                        data-icao="{{ $airport->icao_code ?? 'X' }}"
                                        data-iata="{{ $airport->iata_code ?? 'X' }}">
                                        <span>{{ $airport->iata_code ?? 'X' }}</span>
                                        <span>{{ $airport->icao_code ?? 'X' }}</span> |
                                    </option>
                                @endforeach
                                --}}
                            </select>
                        </div>
                    </div>

                    <div class="col mx-4 mt-4  ">
                        <label class="mb-0 ms-2" for="arrival">Arr Airport</label>
                        <div class="input-group">
                            <select autocomplete="off" class="input airport rounded" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="arrival" name="arrival">
                            {{-- 
                                @foreach ($airports as $airport)
                                    <option value="{{ $airport->id }}" class="airport-option"
                                        data-icao="{{ $airport->icao_code ?? 'X' }}"
                                        data-iata="{{ $airport->iata_code ?? 'X' }}">
                                        <span>{{ $airport->iata_code ?? 'X' }}</span>
                                        <span>{{ $airport->icao_code ?? 'X' }}</span> |
                                    </option>
                                @endforeach
                            --}}
                            </select>
                        </div>
                    </div>

                    <div class="col mx-4 mt-4  ">
                        <div>
                            <label class=" fs-7 ms-2 mb-0 mt-1" for="from_date">From</label>
                        </div>
                        <div class="input-group">
                            <input type="text" name="from_date" placeholder="YYYY-MM-DD" id="from_date"  autocomplete="off" class="input rounded h-25px" value="{{ date('Y-m-d') }}">
                        </div>
                    </div>

                    <div class="col mx-4 mt-4  ">
                        <div>
                            <label class=" fs-7 ms-2 mb-0 mt-1" id="to_date">To</label>
                            <div class="input-group">
                                <input type="text" name="to_date" id="to_date" placeholder="YYYY-MM-DD" autocomplete="off" class="input rounded h-25px" value="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="card-footer p-3">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group hide" id="easyJetOptions" >
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="chk_airline" id="ecRadio" value="EC">
                                <label class="form-check-label" for="ecRadio">EC</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="chk_airline" id="u2Radio" value="U2">
                                <label class="form-check-label" for="u2Radio">U2</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-end pe-3">
                            {{-- <button type="submit"
                                class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4 resetSearchForm"
                                fdprocessedid="fqx5rw">
                                Reset
                                <i class="fa-refresh  fa-solid"></i> </button> --}}
                            <button type="submit"
                                class="submitButton h-30px d-flex justify-content-between align-items-center w-95px" fdprocessedid="69pauh">
                                Search <i class="fa-search  fa-solid"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <div class="card-body" id="tableView" style="display: none;">
            <div class="row">
                <div class="col-md-6">
                    <h3 id="scrapperCounts" class="text-danger"></h3>
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-end">
                        <button type="button" class="submitButton" id="saveScrapperDate">Save</button>
                        <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                <button class="menu-link px-3 tableExportBtns 1copyToClipboard">Copy to Clipboard</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns 1exportExcel">Export to Excel</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns 1exportCsv">Export to CSV</button>
                            </div>
                        </div>
                    </div>


                </div>
            </div>

            <div class="data-table table-responsive">
                <table class="table dataTable no-footer mt-4 tableStandard" id="scrapperReponseTable">
                    <thead>
                        <tr>
                            <th class="text-center align-middle text-nowrap">No</th>
                            <th class="text-center align-middle text-nowrap">Sel</th>
                            <th class="text-center align-middle text-nowrap">Flight Number</th>
                            <th class="text-center align-middle text-nowrap">DEP Airport</th>
                            <th class="text-center align-middle text-nowrap">PR STD</th>
                            <th class="text-center align-middle text-nowrap">UTC STD</th>
                            <th class="text-center align-middle text-nowrap">Arr Airport</th>
                            <th class="text-center align-middle text-nowrap">PR STA</th>
                            <th class="text-center align-middle text-nowrap">UTC STA</th>
                            <th class="text-center align-middle text-nowrap">Aircraft Type</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

  
    @push('scripts')
    	<script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
        <script>
            var tableData;

            $(document).on("change","#airline_id",function(){
                let id = $(this).val();
                if(id == 98 || id == 99){
                    $("#easyJetOptions").removeClass("hide");
                } else {
                    $("#easyJetOptions").addClass("hide");
                }
            });

        	$(document).on('submit','#scrapperForm',function(e){
            	e.preventDefault();
            	var fields = $(this).serializeArray();
            	$.ajax({
	                url: "{{ route('admin.prScrapperSubmit') }}",
	                method: 'POST',
	                data: fields,
                    beforeSend: function() {
                        $('#loader').show();
                    },
	                success: function(response) {
                        $("#tableView").css("display", "block");
                        tableData = response.flights;
                        $("#scrapperCounts").text("Total scrapper hits: " + response.scrapper_hits);
                        loadTable();
                        // renderFlashMessage();
                        $('#loader').hide();
	                    // console.log(response);
	                },
	                error: function(xhr, status, error) {
                        $('#loader').hide();
	                    var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
	                        .responseJSON.message : "Failed to remove flight";
	                    toastr.error("Error", errorMessage, '');
	                }
	            });
            });

            $(document).on('click','#saveScrapperDate',function(e){
                var selectedAirline = $('input[name="chk_airline"]:checked').val();

                e.preventDefault();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: "{{ route('admin.prScrapperSave') }}",
                    method: 'POST',
                    data: JSON.stringify({ flights: tableData, chk_airline: selectedAirline }),
                    contentType: "application/json",
                    beforeSend: function() {
                        $('#loader').show();
                    },
                    success: function(response) {
                        $('#loader').hide();
                        renderFlashMessage();
                       
                    },
                    error: function(xhr, status, error) {
                        $('#loader').hide();
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                            .responseJSON.message : "Failed to remove flight";
                        toastr.error("Error", errorMessage, '');
                    }
                });
            });

            function loadTable(){
                if ($.fn.DataTable.isDataTable('#scrapperReponseTable')) {
                    $('#scrapperReponseTable').DataTable().destroy();
                }
                tableArrival = $('#scrapperReponseTable').DataTable({
                    deferRender: true,
                    data: tableData,
                    bPaginate: false,
                    fixedHeader: true,
                    scrollX: true,
                    processing: true,
                    serverSide: false,
                    searching: true,
                    buttons: [
                        {
                            extend: 'excelHtml5',
                            title: () => "RP-Schedule",
                            filename: 'RP-Schedule_' + new Date().toISOString().slice(0, 10),
                            exportOptions: {
                                columns: ':visible',
                                modifier: {
                                    search: 'applied',
                                    order: 'applied'
                                }
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "RP-Schedule",
                            exportOptions: {
                                columns: ':visible'
                            }
                        }
                    ],
                    columns: [
                        {
                            data: null,
                            name: 'index',
                            render: function(data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },
                        {
                            data: null,
                            name: 'checkbox',
                            orderable: false,
                            searchable: false,
                            className: 'text-center',
                            render: function(data, type, row, meta) {
                                return `<input type="checkbox" class="row-checkbox" data-index="${meta.row}" ${row.checked ? 'checked' : ''}>`;
                            }
                        },
                        {
                            data: 'flight_info',
                            name: 'flight_info',
                            class: 'text-center'
                        },
                        {
                            data: 'departure_airport',
                            name: 'departure_airport',
                            class: 'text-center'
                        },
                        {
                            data: 'pr_scheduled_departure_time',
                            name: 'pr_scheduled_departure_time',
                            class: 'text-center'
                        },
                        {
                            data: 'std',
                            name: 'std',
                            class: 'text-center'
                        },
                        {
                            data: 'arrival_airport',
                            name: 'arrival_airport',
                            class: 'text-center'
                        },
                        {
                            data: 'pr_scheduled_arrival_time',
                            name: 'pr_scheduled_arrival_time',
                            class: 'text-center'
                        },
                        {
                            data: 'sta',
                            name: 'sta',
                            class: 'text-center'
                        },
                        {
                            data: 'ac_type',
                            name: 'ac_type',
                            class: 'text-center'
                        },
                    ],
                     columnDefs: [
                        {
                            targets: 1, // checkbox column index
                            title: `All <input type="checkbox" id="checkAll">`,
                        }
                    ]
                });

                // Export to CSV
                $('.1exportCsv').on('click', function() {
                    tableArrival.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.1exportExcel').on('click', function() {
                    tableArrival.button('.buttons-excel').trigger(); // Trigger Excel export
                });
            }

            $(document).on('change', '#checkAll', function () {
                var isChecked = $(this).is(':checked');

                $('.row-checkbox').each(function () {
                    $(this).prop('checked', isChecked);

                    var index = $(this).data('index');
                    if (tableData[index]) {
                        tableData[index].checked = isChecked;
                    }
                });
            }); 

            $(document).on('change', '.row-checkbox', function () {
    var index = $(this).data('index');
    var isChecked = $(this).is(':checked');

    if (tableData[index]) {
        tableData[index].checked = isChecked;
    }

    // Sync checkAll status
    const allChecked = $('.row-checkbox').length === $('.row-checkbox:checked').length;
    $('#checkAll').prop('checked', allChecked);
});

        	jQuery('#from_date, #to_date').datetimepicker({
                format: 'Y-m-d',
                timepicker: false
            });

            $('#airline_id').select2({
                dropdownAutoWidth: true,
			    placeholder: "Select Airline",
			    allowClear: true,
                templateResult: formatAirlineOption,
                templateSelection: formatAirlineOption
            });

            function formatAirlineOption(option) {
                if (!option.id) {
                    return option.text;
                }
                var $option = $(
                    '<div class="airline-option">' +
                    '<span class="airline-option-iata">' + (option.element.dataset.iata || ' ') + '</span> | ' +
                    '<span class="airline-option-icao">' + option.element.dataset.icao + '</span> | ' +
                    option.text.split('|')[2].trim() +
                    '</div>'
                );
                return $option;
            }

            $(document).on('change', '#direction', function() {
                var direction = $(this).val();
                var handling_airports = @json($handling_airports);
                var airports = @json($airports);
                $("#departure").empty();
                $("#arrival").empty();

                $("#departure").append('<option value="">Select</option>');
                $("#arrival").append('<option value="">Select</option>');
                if (direction == "In Bound") {
                    $.each(airports, function(index, airport) {
                        var airport_opt = '<option value="' + airport.id + '" class="airport-option" data-icao="'+airport.icao_code+'" data-iata="'+airport.iata_code+'"><span>'+airport.iata_code+'</span> | <span>'+airport.icao_code+'</span></option>';
                        $("#departure").append(airport_opt);
                    });
                    let lon_airport_opt = '<option value="LON" class="airport-option" data-icao="" data-iata="LON"><span>LON</span></option>';
                    $("#departure").append(lon_airport_opt)

                    $.each(handling_airports, function(index, airport) {
                        var airport_opt = '<option value="' + airport.id + '" class="airport-option" data-icao="'+airport.icao_code+'" data-iata="'+airport.iata_code+'"><span>'+airport.iata_code+'</span> | <span>'+airport.icao_code+'</span></option>';
                        $("#arrival").append(airport_opt);
                    });
                } else {
                    $.each(handling_airports, function(index, airport) {
                        var airport_opt = '<option value="' + airport.id + '" class="airport-option" data-icao="'+airport.icao_code+'" data-iata="'+airport.iata_code+'"><span>'+airport.iata_code+'</span> | <span>'+airport.icao_code+'</span></option>';
                        $("#departure").append(airport_opt);
                    });

                    $.each(airports, function(index, airport) {
                        var airport_opt = '<option value="' + airport.id + '" class="airport-option" data-icao="'+airport.icao_code+'" data-iata="'+airport.iata_code+'"><span>'+airport.iata_code+'</span> | <span>'+airport.icao_code+'</span></option>';
                        $("#arrival").append(airport_opt);
                    });
                    let lon_airport_opt = '<option value="LON" class="airport-option" data-icao="" data-iata="LON"><span>LON</span></option>';
                    $("#arrival").append(lon_airport_opt)
                }

            });

            $('.airport').select2({
			    placeholder: "Select Airport",
			    allowClear: true,
                templateResult: formatAirportOption,
                templateSelection: formatAirportOption
            });

            function formatAirportOption(option) {
                if (!option.id) {
                    return option.text;
                }
                var $option = $(
                    '<div class="airport-option">' +
                    '<span class="airport-option-iata">' + option.element.dataset.iata + '</span> | ' +
                    '<span class="airport-option-icao">' + (option.element.dataset.icao || ' ') + '</span>' +
                    '</div>'
                );
                return $option;
            }

            function renderFlashMessage() {
                $.get('/get-flash-message', function(flasherHtml) {
                    $('#flash-message-container').html(flasherHtml);
                });
            }

            function handleError(xhr) {
                console.error("An error occurred: ", xhr);
                let message = xhr.responseJSON?.message || 'An unexpected error occurred.';
                toastr.error(message);
            }
        </script>
    @endpush
</x-default-layout>
