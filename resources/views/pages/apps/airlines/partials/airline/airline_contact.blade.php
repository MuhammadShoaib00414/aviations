<div id="flash-message-container">
    {!! Flasher::render() !!}
</div>
<style>
    input.error {
        border: 2px solid red;
        /* Red border */
        background-color: #fdd;
        /* Light red background */
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css">

<form id="contactForm">
    @csrf
    <input type="hidden" name="airline_id" value="{{ $id }}">

    <div class="row">
        <div class="col-lg-12 col-sm-6" id="contact-details">
            <h4>Contact Details</h4>
            <div id="contact-container">
                @if (count($contact_airline) > 0)
                    @foreach ($contact_airline as $index => $contact)
                        <input type="hidden" name="id[]" value="{{ $contact->id ?? '' }}">
                        <div class="row mt-2 contact-row">
                            <input type="hidden" name="contact_id[]" value="{{ $contact->id ?? '' }}"
                                class="contact-id">

                            <div class="col-lg-2 col-sm-6">
                                <div class="input-group">
                                    <input type="text" name="name_department[]"
                                        value="{{ $contact->name_department }}" autocomplete="off"
                                        class="input rounded h-25px">
                                    <label class="user-label">Name/Department</label>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="input-group">
                                    <input type="tel" id="phone-{{ $index }}" name="phone_no[]"
                                        value="{{ $contact->phone_no }}" autocomplete="off"
                                        class="input rounded h-25px">
                                    {{-- <label class="user-label">Phone No</label> --}}
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="input-group">
                                    <input type="email" name="email[]" value="{{ $contact->email }}"
                                        autocomplete="off" class="input rounded h-25px">
                                    <label class="user-label">Email</label>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-6">
                                <div class="input-group">
                                    <select name="airport[]" id="airport-{{ $index ?? 'new' }}" class="input rounded">
                                        @foreach ($handling_airports as $codes)
                                            <option value="{{ $codes->id }}" data-iata="{{ $codes->iata_code }}"
                                                data-icao="{{ $codes->icao_code }}"
                                                {{ $contact->airport_id === $codes->id ? 'selected' : '' }}>
                                                {{ $codes->iata_code }} | {{ $codes->icao_code }}</option>
                                        @endforeach
                                    </select>
                                    <label class="user-label" style="z-index:9999">Airport</label>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-6 d-flex">
                                <div class="input-group">
                                    <input type="text" name="sita[]" value="{{ $contact->sita }}"
                                        autocomplete="off" class="input rounded h-25px">
                                    <label class="user-label">SITA</label>
                                </div>
                                <div class="d-flex align-items-center">
                                    <button class="button border-0 bg-transparent remove-contact">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="row mt-2 contact-row">
                        <input type="hidden" name="contact_id[]" value="{{ $contact->id ?? '' }}" class="contact-id">

                        <div class="col-lg-2 col-sm-6">
                            <div class="input-group">
                                <input type="text" name="name_department[]" autocomplete="off"
                                    class="input rounded h-25px">
                                <label class="user-label">Name/Department</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="input-group">
                                <input type="tel" id="phone-new" name="phone_no[]" autocomplete="off"
                                    class="input rounded h-25px">

                                {{-- <input type="number" name="phone_no[]" autocomplete="off" class="input rounded h-25px"> --}}
                                {{-- <label class="user-label">Phone No</label> --}}
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="input-group">
                                <input type="email" name="email[]" autocomplete="off" class="input rounded h-25px">
                                <label class="user-label">Email</label>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-6">
                            <div class="input-group">
                                <select name="airport[]" id="airport-{{ $index ?? 'new' }}" class="input rounded">
                                    @foreach ($handling_airports as $codes)
                                        <option value="{{ $codes->id }}" data-iata="{{ $codes->iata_code }}"
                                            data-icao="{{ $codes->icao_code }}">
                                            {{ $codes->iata_code }} | {{ $codes->icao_code }}</option>
                                    @endforeach
                                </select>
                                <label class="user-label" style="z-index:9999">Airport</label>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-6 d-flex">
                            <div class="input-group">
                                <input type="text" name="sita[]" autocomplete="off"
                                    class="input rounded h-25px">
                                <label class="user-label">SITA</label>
                            </div>

                            @if ($mode === 'edit')
                                <div class="d-flex align-items-center">
                                    <button class="button border-0 bg-transparent remove-contact">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            class="iconMinus">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                        </svg>
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
            @if ($mode === 'edit')
                <div class="d-flex align-items-center mt-2">
                    <button class="button border-0 bg-transparent ps-0" id="addContact">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                            <path
                                d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                stroke-width="1.5"></path>
                            <path d="M8 12H16" stroke-width="1.5"></path>
                            <path d="M12 16V8" stroke-width="1.5"></path>
                        </svg>
                    </button>
                </div>
            @endif
            @if ($mode === 'edit')
                <div class="col-12 d-flex justify-content-end">
                    <button type="submit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            @endif
        </div>
    </div>
</form>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
    function debounce(func, delay) {
        let timeout;
        return function() {
            const context = this;
            const args = arguments;
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(context, args), delay);
        };
    }

    function initializeIntlTelInput(id, savedPhoneNumber = '') {
        var input = document.querySelector("#" + id);
        if (input) {
            if ($(input).hasClass("iti")) {
                $(input).intlTelInput("destroy");
            }

            var initialCountry = "de";
            var iti = window.intlTelInput(input, {
                initialCountry: initialCountry,
                preferredCountries: ["de", "es"],
                separateDialCode: true,
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js",
            });

            if (savedPhoneNumber) {
                iti.setNumber(savedPhoneNumber);
                let formattedNumber = iti.getNumber(intlTelInputUtils.numberFormat.NATIONAL);
                input.value = formattedNumber;
            }

            // // Validation on blur
            // input.addEventListener("blur", function() {
            //     if (!iti.isValidNumber()) {
            //         alert("Invalid phone number for the selected country!");
            //         input.classList.add("error");
            //     } else {
            //         input.classList.remove("error");
            //     }
            // });


            input.addEventListener("input", debounce(function() {
                if (!iti.isValidNumber()) {
                    alert("Invalid phone number for the selected country!");
                    input.classList.add("error");
                } else {
                    input.classList.remove("error");
                }
            }, 500));


            input.addEventListener("input", function() {
                let formattedNumber = iti.getNumber(intlTelInputUtils.numberFormat.NATIONAL);
                if (formattedNumber) {
                    input.value = formattedNumber;
                }
            });

            $(input).data("iti", iti);
        } else {
            console.error("Phone input field (#" + id + ") not found in DOM.");
        }
    }

    $(document).ready(function() {

        $('input[type="tel"]').each(function() {
            var id = $(this).attr('id');
            initializeIntlTelInput(id);
        });


        $('select[name="airport[]"]').each(function() {
            $(this).select2({
                minimumResultsForSearch: Infinity,
                maximumSelectionLength: 2,
                placeholder: 'Select Airport',
                dropdownAutoWidth: true,
                templateResult: formatOption,
                templateSelection: formatSelection
            });
        });

        var contactCounter = {{ $contact_airline->count() }};

        //         $('#addContact').on('click', function(e) {
        //     e.preventDefault();
        //     var clonedRow = $('.contact-row').first().clone();

        //     // Clear values for the cloned row inputs
        //     clonedRow.find('input').val('');

        //     // Create unique phone input
        //     var phoneInput = clonedRow.find('input[type="tel"]');
        //     var newPhoneId = 'phone-' + contactCounter;

        //     phoneInput.attr('id', newPhoneId);
        //     phoneInput.val('').removeAttr('value');
        //     phoneInput.removeClass('iti');
        //     phoneInput.siblings('.iti__flag-container').remove();

        //     if (phoneInput.data("iti")) {
        //         phoneInput.data("iti").destroy();
        //     }

        //     // Append the cloned row to the container
        //     $('#contact-container').append(clonedRow);

        //     // Show only the remove button for the newly added row
        //     clonedRow.find('.remove-contact').show();

        //     // Hide remove button for the first row (if it's the first contact row)
        //     if (contactCounter === 1) {
        //         clonedRow.find('.remove-contact').hide();
        //     }

        //     contactCounter++;

        //     var newInput = document.querySelector("#" + newPhoneId);
        //     var iti = window.intlTelInput(newInput, {
        //         initialCountry: "de",
        //         preferredCountries: ["de", "es"],
        //         separateDialCode: true,
        //         utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js",
        //     });

        //     $(newInput).data("iti", iti);

        //     // Reset phone input value
        //     setTimeout(function() {
        //         iti.setNumber('');
        //         $(newInput).val('');
        //     }, 100);

        //     newInput.addEventListener("input", function() {
        //         let formattedNumber = iti.getNumber(intlTelInputUtils.numberFormat.NATIONAL);
        //         if (formattedNumber) {
        //             newInput.value = formattedNumber;
        //         }
        //     });

        //     newInput.addEventListener("input", debounce(function() {
        //         if (!iti.isValidNumber()) {
        //             alert("Invalid phone number for the selected country!");
        //             newInput.classList.add("error");
        //         } else {
        //             newInput.classList.remove("error");
        //         }
        //     }, 500));

        //     // Initialize select2 for airport dropdown
        //     var airportSelect = clonedRow.find('select[name="airport[]"]');
        //     var newAirportId = 'airport-' + contactCounter;

        //     airportSelect.attr('id', newAirportId);
        //     airportSelect.val('');
        //     airportSelect.next('.select2-container').remove(); // Remove previous select2 instance

        //     $('#' + newAirportId).select2({
        //         minimumResultsForSearch: Infinity,
        //         maximumSelectionLength: 2,
        //         placeholder: 'Select Airport',
        //         dropdownAutoWidth: true,
        //         templateResult: formatOption,
        //         templateSelection: formatSelection
        //     });
        // });

        $('#addContact').on('click', function(e) {
            e.preventDefault();
            var clonedRow = $('.contact-row').first().clone();


            clonedRow.find('input').val('');


            var phoneInput = clonedRow.find('input[type="tel"]');
            var newPhoneId = 'phone-' + contactCounter;

            phoneInput.attr('id', newPhoneId);
            phoneInput.val('').removeAttr('value');
            phoneInput.removeClass('iti');
            phoneInput.siblings('.iti__flag-container').remove();

            if (phoneInput.data("iti")) {
                phoneInput.data("iti").destroy();
            }


            $('#contact-container').append(clonedRow);


            clonedRow.find('.remove-contact').show();


            if (contactCounter === 1) {
                clonedRow.find('.remove-contact').hide();
            }

            contactCounter++;


            var newInput = document.querySelector("#" + newPhoneId);
            var iti = window.intlTelInput(newInput, {
                initialCountry: "de",
                preferredCountries: ["de", "es"],
                separateDialCode: true,
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js",
            });

            $(newInput).data("iti", iti);


            setTimeout(function() {
                iti.setNumber('');
                $(newInput).val('');
            }, 100);

            newInput.addEventListener("input", function() {
                let formattedNumber = iti.getNumber(intlTelInputUtils.numberFormat.NATIONAL);
                if (formattedNumber) {
                    newInput.value = formattedNumber;
                }
            });

            // newInput.addEventListener("input", debounce(function() {
            //     if (!iti.isValidNumber()) {
            //         alert("Invalid phone number for the selected country!");
            //         newInput.classList.add("error");
            //     } else {
            //         newInput.classList.remove("error");
            //     }
            // }, 500));
            // Validation on blur
            newInput.addEventListener("blur", function() {
                if (!iti.isValidNumber()) {
                    alert("Invalid phone number for the selected country!");
                    newInput.classList.add("error");
                } else {
                    newInput.classList.remove("error");
                }
            });

            var airportSelect = clonedRow.find('select[name="airport[]"]');
            var newAirportId = 'airport-' + contactCounter;

            airportSelect.attr('id', newAirportId);
            airportSelect.val('');
            airportSelect.next('.select2-container').remove();

            $('#' + newAirportId).select2({
                minimumResultsForSearch: Infinity,
                maximumSelectionLength: 2,
                placeholder: 'Select Airport',
                dropdownAutoWidth: true,
                templateResult: formatOption,
                templateSelection: formatSelection
            });


            $('#contact-container select').not('.iti').each(function() {
                if (!$(this).data('select2')) {
                    $(this).select2({
                        minimumResultsForSearch: Infinity,
                        maximumSelectionLength: 2,
                        placeholder: 'Select Airport',
                        dropdownAutoWidth: true,
                        templateResult: formatOption,
                        templateSelection: formatSelection
                    });
                }
            });
        });

        function formatOption(option) {
            if (!option.id) return option.text;
            const iata = $(option.element).data('iata');
            const icao = $(option.element).data('icao');
            return $(`<div style="display: grid; grid-template-columns: 35px 5px 30px 5px 2fr; gap: 4px;">
                    <span>${icao}</span>
                    <span>|</span>
                    <span>${iata}</span>
                </div>`);
        }


        function formatSelection(option) {
            if (!option.id) return option.text;
            const iata = $(option.element).data('iata');
            const icao = $(option.element).data('icao');
            return `${iata} | ${icao}`;
        }
    });


    $(document).on('click', '.remove-contact', function(e) {
        e.preventDefault();
        let contactRow = $(this).closest('.contact-row');
        let contactId = contactRow.find('.contact-id').val();
        contactRow.remove();

        if (contactId) {
            if (confirm("Are you sure you want to delete this?")) {

                $.ajax({
                    url: '{{ route('admin.delete.contact') }}',
                    method: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        contact_id: contactId
                    },
                    success: function(response) {
                        if (response.success) {
                            contactRow.remove();
                            $('#flash-message-container').html(response.flasher);
                        } else {
                            $('#flash-message-container').html(response.flasher);
                            alert('Error deleting contact.');
                        }
                    },
                    error: function(xhr) {
                        console.error('AJAX error:', xhr);
                        alert('An error occurred. Please try again.');
                    }
                });
            } else {
                contactRow.remove();
            }
        }
    });


    $('#contactForm').on('submit', function(e) {
        e.preventDefault();
        var isValid = true;

        $('input[type="tel"]').each(function() {
            var iti = $(this).data("iti");
            if (iti && !iti.isValidNumber()) {
                alert("Invalid phone number: " + $(this).val());
                $(this).addClass("error");
                isValid = false;
            } else {
                $(this).removeClass("error");
            }
        });

        if (!isValid) {
            return;
        }

        $('input[type="tel"]').each(function() {
            var iti = $(this).data("iti");
            if (iti) {
                $(this).val(iti.getNumber());
            }
        });

        var formData = $(this).serialize();

        $.ajax({
            url: '{{ route('admin.save.contacts') }}',
            method: 'POST',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    $('#flash-message-container').html(response.flasher);
                    $('input[type="tel"]').each(function() {
                        var id = $(this).attr('id');
                        initializeIntlTelInput(id);
                    });
                } else {
                    alert('Error saving contacts.');
                }
            },
            error: function(xhr) {
                console.log('AJAX error:', xhr);
                $('#flash-message-container').html('An error occurred. Please try again.');
                alert('An error occurred. Please try again.');
            }
        });
    });
</script>
