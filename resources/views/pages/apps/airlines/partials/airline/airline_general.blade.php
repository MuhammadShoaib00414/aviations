<form id="updateGeneralForm" action="{{ route('admin.airline.general', ['id' => $airline->id]) }}" method="POST"
    enctype="multipart/form-data">
    @csrf
    {{-- <div class="container-fluid">
        <div class="row mt-3">
            <div class="col-lg-2 col-sm-6 ">
                <div class="input-group mt-4">
                    <input required="" type="text" name="group_name" autocomplete="off" class="input rounded"
                        value="{{ !empty($airline_name->name) ? $airline_name->name : '' }}">
                    <label class="user-label">Airline</label>
                </div>
                <div class="input-group mt-4">
                    <select class=" w-100 h-25px" name="country_id">
                        @if ($generalInfo && $generalInfo->country_id)
                            @foreach ($countries as $country)
                                <option value="{{ $country->id }}" @if ($generalInfo->country_id == $country->id) selected @endif>
                                    {{ $country->name }}</option>
                            @endforeach
                        @else
                            @foreach ($countries as $country)
                                <option value="{{ $country->id }}">{{ $country->name }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="input-group mt-4">
                    <input required="" type="text" name="founded"
                        value="{{ !empty($generalInfo->founded) && isset($generalInfo->founded) ? $generalInfo->founded : '' }}"
                        autocomplete="off" class="input rounded">
                    <label class="user-label">Founded</label>
                </div>

            </div>
            <div class="col-lg-2 col-sm-6">
                <div class="input-group mt-4">
                    <input required="" type="text" name="frequent_flyer"
                        value="{{ !empty($generalInfo->frequent_flyer) && isset($generalInfo->frequent_flyer) ? $generalInfo->frequent_flyer : '' }}"
                        autocomplete="off" class="input rounded">
                    <label class="user-label">Frequent Flyer</label>
                </div>
                <div class="input-group mt-4">
                    <input required="" type="text" name="fleet_size"
                        value="{{ !empty($generalInfo->fleet_size) && isset($generalInfo->fleet_size) ? $generalInfo->fleet_size : '' }}"
                        autocomplete="off" class="input rounded">
                    <label class="user-label">Fleet Size</label>
                </div>
                <div class="input-group mt-4">
                    <input required="" type="text" name="destinations"
                        value="{{ !empty($generalInfo->destinations) && isset($generalInfo->destinations) ? $generalInfo->destinations : '' }}"
                        autocomplete="off" class="input rounded">
                    <label class="user-label">Destinations</label>
                </div>


            </div>
            <div class="col-lg-2 col-sm-6">

                <div class="input-group mt-4">
                    <input required="" type="text" name="key_people"
                        value="{{ !empty($generalInfo->key_people) && isset($generalInfo->key_people) ? $generalInfo->key_people : '' }}"
                        autocomplete="off" class="input rounded">
                    <label class="user-label">Key People</label>
                </div>
                <div class="input-group mt-4">
                    <input required="" type="text" name="headquarters"
                        value="{{ !empty($generalInfo->headquarters) && isset($generalInfo->headquarters) ? $generalInfo->headquarters : '' }}"
                        autocomplete="off" class="input rounded">
                    <label class="user-label">Headquarters</label>
                </div>
                <div class="input-group mt-4">
                    <input required="" type="text" name="employees"
                        value="{{ !empty($generalInfo->employees) && isset($generalInfo->employees) ? $generalInfo->employees : '' }}"
                        autocomplete="off" class="input rounded">
                    <label class="user-label">Employees</label>
                </div>

            </div>
            <div class="col-lg-2 col-sm-6">
                <div class="input-group mt-4">
                    <input required="" type="text"name="commenced"
                        value="{{ !empty($generalInfo->commenced) && isset($generalInfo->commenced) ? $generalInfo->commenced : '' }}"
                        autocomplete="off" class="input rounded">
                    <label class="user-label">Commenced</label>
                </div>
                <div class="input-group mt-4">
                    <input required="" type="text"name="hubs"
                        value="{{ !empty($generalInfo->hubs) && isset($generalInfo->hubs) ? $generalInfo->hubs : '' }}"
                        autocomplete="off" class="input rounded">
                    <label class="user-label">Hubs</label>
                </div>

            </div>
            <div class="col-lg-2 col-sm-6">
                <div class="input-group mt-4">
                    <input required="" type="text" name="parent_company"
                        value="{{ !empty($generalInfo->parent_company) && isset($generalInfo->parent_company) ? $generalInfo->parent_company : '' }}"
                        autocomplete="off" class="input rounded">
                    <label class="user-label">Parent Company</label>
                </div>
                <div class="input-group mt-4">
                    <input required="" type="text" name="websites"
                        value="{{ !empty($generalInfo->websites) && isset($generalInfo->websites) ? $generalInfo->websites : '' }}"
                        autocomplete="off" class="input rounded">
                    <label class="user-label">Websites</label>
                </div>

            </div>
            <div class="col-lg-2 col-sm-6">
                <div class="input-group mt-4">
                    <input required="" type="text" name="slogans"
                        value="{{ !empty($generalInfo->slogans) && isset($generalInfo->slogans) ? $generalInfo->slogans : '' }}"
                        autocomplete="off" class="input rounded">
                    <label class="user-label">Slogans</label>
                </div>
                <div class="input-group mt-4">
                    <input required="" type="text" name="operation_base"
                        value="{{ !empty($generalInfo->operation_base) && isset($generalInfo->operation_base) ? $generalInfo->operation_base : '' }}"
                        autocomplete="off" class="input rounded">
                    <label class="user-label">Operation Bases</label>
                </div>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col">
                Contact Details
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-lg-3 col-sm-3">
                <div class="input-group mt-4">
                    <input required="" type="number" name="phone_no"
                        value="{{ !empty($generalInfo->phone_no) && isset($generalInfo->phone_no) ? $generalInfo->phone_no : '' }}"
                        autocomplete="off" class="input rounded">
                    <label class="user-label">Phone No</label>
                </div>
            </div>
            <div class="col-lg-3 col-sm-3">
                <div class="input-group mt-4">
                    <input required="" type="email" name="email"
                        value="{{ !empty($generalInfo->email) && isset($generalInfo->email) ? $generalInfo->email : '' }}"
                        autocomplete="off" class="input rounded">
                    <label class="user-label">Email</label>
                </div>
            </div>
            <div class="col-lg-3 col-sm-3">
                <div class="input-group mt-4">
                    <input  type="text"
                        value="{{ !empty($generalInfo->sita) && isset($generalInfo->sita) ? $generalInfo->sita : '' }}"
                        autocomplete="off" class="input rounded">
                    <label class="user-label">SITA</label>
                </div>
            </div>
            <div class="col-lg-3 col-sm-3">
                <div class="d-flex align-items-center mt-4">
                    <button id="addContact" class="button">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                            <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
                            <path d="M8 12H16" stroke-width="1.5"></path>
                            <path d="M12 16V8" stroke-width="1.5"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <button type="submit" {{ isset($record) ? 'Update' : 'Create' }} id="btnGeneral" class="submitButton mt-4"> Edit
            Details</button>

    </div> --}}
    <div class="container-fluid">
        <div class="row mt-3">
            <div class="col-lg-3 col-sm-4 mt-9">
                <div class="d-flex content-center mb-3">
                    <label class="w-175px">Logo</label>
                    <input type="file" name="logo" class="form-control rounded">
                </div>
                <div class="d-flex content-center">
                    <label class="w-175px">Airline</label>
                    <input type="text" name="group_name" readonly autocomplete="off" class="input rounded"
                        value="{{ $airline->name }}">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Country</label>
                    <select class="input rounded w-100 h-25px" name="country_id">
                        <option value="" disabled>Select Country</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}" @if ($country->id == $airline->country_id) selected @endif>
                                {{ $country->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Founded</label>
                    <input type="datetime-local" name="founded"
                        value="{{ date('Y-m-d\TH:i', strtotime($airline->founded)) }}" class="input rounded">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Frequent Flyer</label>
                    <input type="text" name="frequent_flyer" value="{{ $airline->frequent_flyer }}"
                        autocomplete="off" class="input rounded">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Fleet Size</label>
                    <input type="number" name="fleet_size" value="{{ $airline->fleet_size }}" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-2  ">
                    <label class="w-175px">Destinations</label>
                    <input type="number" name="destinations" value="{{ $airline->destinations }}" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Key People</label>
                    <input type="text" name="key_people" value="{{ $airline->key_people }}" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Headquarters</label>
                    <input type="text" name="headquarters" value="{{ $airline->headquarters }}" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Employees</label>
                    <input type="number" name="employees" value="{{ $airline->employees }}" autocomplete="off"
                        class="input rounded">
                </div>

                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Commenced</label>
                    <input type="datetime-local" name="commenced"
                        value="{{ date('Y-m-d\TH:i', strtotime($airline->commenced)) }}" class="input rounded">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Hubs</label>
                    <input type="text" name="hubs" value="{{ $airline->hubs }}" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Parent Company</label>
                    <input type="text" name="parent_company" value="{{ $airline->parent_company }}"
                        autocomplete="off" class="input rounded">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Websites</label>
                    <input type="text" name="websites" value="{{ $airline->websites }}" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Slogans</label>
                    <input type="text" name="slogans" value="{{ $airline->slogans }}" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Operation Bases</label>
                    <input type="text" name="operation_base" value="{{ $airline->operation_base }}"
                        autocomplete="off" class="input rounded">
                </div>
            </div>
            <div class="col-lg-1 col-sm-1">

            </div>
            <div class="col-lg-8 col-sm-8" id="contact-details">
                <h4>Contact Details</h4>
                <div id="contact-container">
                    @if (count($contact_airline) > 0)
                        @foreach ($contact_airline as $index => $contact)
                            <div class="row mt-2 contact-row">
                                <div class="col-lg-4 col-sm-6">
                                    <div class="d-flex content-center mt-2">
                                        <label class="w-150px">Phone No</label>
                                        <input type="number" name="phone_no[]" value="{{ $contact->phone_no }}"
                                            autocomplete="off" class="input rounded" required>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-6">
                                    <div class="d-flex content-center mt-2">
                                        <label class="w-70px">Email</label>
                                        <input type="email" name="email[]" value="{{ $contact->email }}"
                                            autocomplete="off" class="input rounded" required>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-6">
                                    <div class="d-flex content-center mt-2">
                                        <label class="w-70px">SITA</label>
                                        <input type="text" name="sita[]" value="{{ $contact->sita }}"
                                            autocomplete="off" class="input rounded" required>
                                    </div>
                                </div>
                                <div class="col-1">
                                    <div class="d-flex align-items-center mt-2">
                                        <button type="button" class="button btn btn-danger p-2 remove-contact">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                class="icon">
                                                <path
                                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                    stroke-width="1.5"></path>
                                                <path d="M12 10V12" stroke-width="4.5"></path>

                                            </svg>
                                        </button>
                                    </div>
                                </div>

                            </div>
                        @endforeach
                    @else
                        <div class="row mt-2 contact-row">
                            <div class="col-lg-4 col-sm-6">
                                <div class="d-flex content-center mt-2">
                                    <label class="w-150px">Phone No</label>
                                    <input type="number" name="phone_no[]" value=""
                                        autocomplete="off" class="input rounded" required>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6">
                                <div class="d-flex content-center mt-2">
                                    <label class="w-70px">Email</label>
                                    <input type="email" name="email[]" value=""
                                        autocomplete="off" class="input rounded" required>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="d-flex content-center mt-2">
                                    <label class="w-70px">SITA</label>
                                    <input type="text" name="sita[]" value=""
                                        autocomplete="off" class="input rounded" required>
                                </div>
                            </div>
                            <div class="col-1">
                                <div class="d-flex align-items-center mt-2">
                                    <button type="button" class="button btn btn-danger p-2 remove-contact">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                            <path
                                                d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                stroke-width="1.5"></path>
                                            <path d="M12 10V12" stroke-width="4.5"></path>

                                        </svg>
                                    </button>
                                </div>
                            </div>

                        </div>
                    @endif

                </div>
                <div class="d-flex align-items-center mt-2">
                    <button id="addContact" class="button btn btn-success p-2">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                            <path
                                d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                stroke-width="1.5"></path>
                            <path d="M8 12H16" stroke-width="1.5"></path>
                            <path d="M12 16V8" stroke-width="1.5"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col">

            </div>
        </div>
        <input type="hidden" name="airline_id" value="{{ $airline->id }}">
        <!-- <div class="row mt-2">
            <div class="col-lg-3 col-sm-3">
                <div class="input-group mt-2">
                    <input required="" type="number" name="phone_no" value="655223334" autocomplete="off" class="input rounded">
                    <label class="user-label">Phone No</label>
                </div>
            </div>
            <div class="col-lg-3 col-sm-3">
                <div class="input-group mt-2">
                    <input required="" type="email" name="email" value="sdasdsd@gmail.com" autocomplete="off" class="input rounded">
                    <label class="user-label">Email</label>
                </div>
            </div>
            <div class="col-lg-3 col-sm-3">
                <div class="input-group mt-2">
                    <input required="" type="text" value="" autocomplete="off" class="input rounded">
                    <label class="user-label">SITA</label>
                </div>
            </div>
            <div class="col-lg-3 col-sm-3">
                <div class="d-flex align-items-center mt-1">
                    <button class="button">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                            <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
                            <path d="M8 12H16" stroke-width="1.5"></path>
                            <path d="M12 16V8" stroke-width="1.5"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div> -->
        <button type="submit" create="" id="btnGeneral" class="submitButton mt-4 w-100px"> Edit
            Details</button>

    </div>
</form>

@push('scripts')
    <script>
        $(document).ready(function() {
            var contactCounter = {{ $contact_airline->count() }}; // Initialize counter for unique IDs

            // Add contact row
            $('#addContact').on('click', function(e) {
                e.preventDefault();
                var clonedRow = $('.contact-row').first().clone(); // Clone the first row
                clonedRow.find('input').val(''); // Clear input values in the cloned row
                $('#contact-container').append(clonedRow); // Append cloned row to contact details section
                $('.remove-contact').show(); // Show remove button
                contactCounter++; // Increment counter
            });

            // Remove last added contact row
            $(document).on('click', '.remove-contact', function(e) {
                e.preventDefault();
                if (contactCounter > 1) { // Check if there is more than one contact row
                    $('#contact-container .contact-row:last').remove(); // Remove the last contact row
                    contactCounter--; // Decrement counter
                }
                if (contactCounter == 1) {
                    $('.remove-contact').hide(); // Hide remove button if there is only one row left
                }
            });

            function showHideGeneralInformation(airlineId) {
                $.ajax({
                    url: '/admin/airlines/list/' + airlineId,
                    type: 'GET',
                    success: function(data) {
                        $('input[name="founded"]').val(data.founded);
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            }

            $('select[name="airline_id"]').change(function() {
                var selectedAirlineId = $(this).val();
                showHideGeneralInformation(selectedAirlineId);
            });

            var initialAirlineId = $('select[name="airline_id"]').val();
            showHideGeneralInformation(initialAirlineId);

            $('#updateGeneralForm').submit(function(event) {
                event.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        console.log(response.message);
                        var airlineId = $('input[name="airline_id"]').val();
                        $.ajax({
                            url: '/admin/airline/lists/' + airlineId,
                            type: 'GET',
                            success: function(data) {
                                $('#targetDiv').html(data);
                            },
                            error: function(xhr, status, error) {
                                console.error(xhr.responseText);
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });
        });
    </script>
@endpush
