<form id="updateGeneralForm" action="{{ route('admin.airline.general', ['id' => $airline->id]) }}" method="POST"
    enctype="multipart/form-data">
    @csrf
    <div class="container-fluid pe-0">
        @if ($mode === 'edit')
            <button type="submit" create="" id="btnGeneral"
                class="submitButton h-30px submitButton-green w-115px d-flex justify-content-between align-items-center text-nowrap px-1 float-end me-0 mt-3">Save
                Changes <i class="fa-save fa-solid"></i></button>
        @endif
        <br>
        <div class="row mt-3 justify-content-between px-10 w-100">
            <div class="col-lg-6 col-sm-6 pe-0">
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Airline</label>
                    <input type="text" name="group_name" autocomplete="off" class="input rounded"
                        value="{{ $airline->name }}">
                </div>
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Country</label>
                    <select class="input rounded w-100 h-25px" name="country_id">
                        <option value="" selected>Select Country</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}" @if ($country->id == $airline->country_id) selected @endif>
                                {{ $country->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Founded</label>
                    <input type="number" name="founded" value="{{ $airline->founded }}" id="founded"
                        class="input rounded w-100 h-25px">
                    {{--
                    <input name="founded" id="founded"
                        value="{{ !empty($airline->founded) ? date('Y-m-d\TH:i', strtotime($airline->founded)) : '' }}" class="input rounded">
                    --}}
                </div>
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Frequent Flyer</label>
                    <input type="text" name="frequent_flyer" value="{{ $airline->frequent_flyer }}"
                        autocomplete="off" class="input rounded">
                </div>
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Fleet Size</label>
                    <input type="number" name="fleet_size" value="{{ $airline->fleet_size }}" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-4  ">
                    <label class="w-175px">Destinations</label>
                    <input type="number" name="destinations" value="{{ $airline->destinations }}" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Key People</label>
                    <input type="text" name="key_people" value="{{ $airline->key_people }}" autocomplete="off"
                        class="input rounded">
                </div>
            </div>
            <div class="col-lg-6 col-sm-6 ps-10">
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Headquarters</label>
                    <input type="text" name="headquarters" value="{{ $airline->headquarters }}" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Employees</label>
                    <input type="number" name="employees" value="{{ $airline->employees }}" autocomplete="off"
                        class="input rounded">
                </div>

                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Commenced</label>
                    <input type="number" name="commenced" id="commenced" value="{{ $airline->commenced }}"
                        autocomplete="off" class="input rounded">
                    {{--
                    <input name="commenced" id="commenced"
                        value="{{ !empty($airline->commenced) ? date('Y-m-d\TH:i', strtotime($airline->commenced)) : '' }}" class="input rounded">
                    --}}
                </div>
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Hubs</label>
                    <input type="text" name="hubs" value="{{ $airline->hubs }}" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Parent Company</label>
                    <input type="text" name="parent_company" value="{{ $airline->parent_company }}"
                        autocomplete="off" class="input rounded">
                </div>
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Websites</label>
                    <input type="text" name="websites" value="{{ $airline->website }}" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Slogans</label>
                    <input type="text" name="slogans" value="{{ $airline->slogan }}" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-4">
                    <label class="w-175px">Operation Bases</label>
                    <input type="text" name="operation_base" value="{{ $airline->operating_bases }}"
                        autocomplete="off" class="input rounded">
                </div>
            </div>

        </div>
        <input type="hidden" name="airline_id" value="{{ $airline->id }}">
        <input type="hidden" name="icao" id="icao_save_data" value="">
        <input type="hidden" name="iata" id="iata_save_data" value="">
        <input type="hidden" name="callsign" id="callsign_save_data" value="">
        <input type="hidden" name="iata_form" id="iata_form_save_data" value="">



    </div>
</form>

@push('scripts')
    <script>
        $(document).ready(function() {
            /*$('#founded').datetimepicker({
                format: 'Y-m-d H:i',
                timepicker: true,
                todayButton: true,
            });
            $('#commenced').datetimepicker({
                format: 'Y-m-d H:i',
                timepicker: true,
                todayButton: true,
            });*/
            // var contactCounter = {{ $contact_airline->count() }};
            // $('#addContact').on('click', function(e) {
            //     e.preventDefault();
            //     var clonedRow = $('.contact-row').first().clone();
            //     clonedRow.find('input').val('');
            //     $('#contact-container').append(clonedRow);
            //     $('.remove-contact').show();
            //     contactCounter++;
            // });


            // $(document).on('click', '.remove-contact', function(e) {
            //     e.preventDefault();
            //     if (contactCounter > 0) {
            //         $(this).closest('.contact-row').remove();
            //         contactCounter--;
            //     }
            // });


            $('#updateGeneralForm').on('submit', function(e) {
                e.preventDefault();
                var icao_data = $('#icao_data').val();
                var iata_data = $('#iata_data').val();
                var callsign_data = $('#callsign_data').val();
                var iata_form = $('#iata_form').val();

                $('#icao_save_data').val(icao_data);
                $('#iata_save_data').val(iata_data);
                $('#callsign_save_data').val(callsign_data);
                $('#iata_form_save_data').val(iata_form);
                $('#btnGeneral').prop('disabled', true).text('Saving...');
                var formData = new FormData(this);

                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.success) {
                            $.get('/get-flash-message', function(flasherHtml) {
                                $('#flash-message-container').html(flasherHtml);
                                $('#btnGeneral').prop('disabled', false).text(
                                    'Save Changes');

                            });
                        } else {
                            // $('#btnGeneral').prop('disabled', false).text('Save Changes');
                        }
                    },
                    error: function(xhr) {
                        $('#btnGeneral').prop('disabled', false).text('Save Changes');
                    }
                });
            });

        });
    </script>
@endpush
