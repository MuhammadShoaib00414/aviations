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
        </style>
    @endpush
    <div id="loader">
        <div class="stLoader"></div>
    </div>

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Pr Scrapper</a></li>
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

                    <div class="col mx-4 mt-3  ">
                        <label class="mb-0  ms-2" for="departure">Dep Airport</label>
                        <div class="input-group">
                            <select autocomplete="off" class="input airport rounded" data-close-on-select="true" data-placeholder="Select Airport" data-allow-clear="true" id="departure" name="departure">
                            	<option value="" selected disabled>Select Airport</option>
                                @foreach ($airports as $airport)
                                    <option value="{{ $airport->id }}" class="airport-option"
                                        data-icao="{{ $airport->icao_code ?? 'X' }}"
                                        data-iata="{{ $airport->iata_code ?? 'X' }}">
                                        <span>{{ $airport->iata_code ?? 'X' }}</span>
                                        <span>{{ $airport->icao_code ?? 'X' }}</span> |
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col mx-4 mt-4  ">
                        <label class="mb-0 ms-2" for="arrival">Arr Airport</label>
                        <div class="input-group">
                            <select autocomplete="off" class="input airport rounded" data-close-on-select="true" data-placeholder="Select Airport" data-allow-clear="true" id="arrival" name="arrival">
                            	<option value="" selected disabled>Select Airport</option>
                                @foreach ($airports as $airport)
                                    <option value="{{ $airport->id }}" class="airport-option"
                                        data-icao="{{ $airport->icao_code ?? 'X' }}"
                                        data-iata="{{ $airport->iata_code ?? 'X' }}">
                                        <span>{{ $airport->iata_code ?? 'X' }}</span>
                                        <span>{{ $airport->icao_code ?? 'X' }}</span> |
                                    </option>
                                @endforeach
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
                    <div class="col mx-4 mt-4  ">

                    </div>
                </div>
            </div>
            <div class="card-footer p-3">
                <div class="d-flex justify-content-end pe-3">
                    <button type="submit"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4 resetSearchForm"
                        fdprocessedid="fqx5rw">
                        Reset
                        <i class="fa-refresh  fa-solid"></i> </button>
                    <button type="submit"
                        class="submitButton h-30px d-flex justify-content-between align-items-center w-95px" fdprocessedid="69pauh">
                        Submit <i class="fa-search  fa-solid"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>

  
    @push('scripts')
    	<script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
        <script>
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
                        renderFlashMessage();
                        $('#loader').hide();
	                    console.log(response);
	                },
	                error: function(xhr, status, error) {
                        $('#loader').hide();
	                    var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
	                        .responseJSON.message : "Failed to remove flight";
	                    toastr.error("Error", errorMessage, '');
	                }
	            });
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

            $('.airport').select2({
			    placeholder: "Select Airline",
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
