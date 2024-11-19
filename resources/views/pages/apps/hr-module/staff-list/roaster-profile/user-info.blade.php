<style>
    .bg-primary.profile.text-xs {
        cursor: pointer;
    }

    .hidden {
        display: none;
    }

    .invalid {
        border-color: #bf0707;
    }

    .choices[data-type*="select-one"] .choices__inner {
        padding-bottom: 0px !important;
    }

    .choices__inner {
        padding: 0px 3px !important;
        min-height: 28px !important;
    }

    .choices__list--multiple .choices__item {
        padding: 1px 3px !important;
    }

    .choices[data-type*="select-multiple"] .choices__button,
    .choices[data-type*="text"] .choices__button {
        margin: 0px !important;
    }

    .choices__input {
        border: 0px !important
    }

    .choices__input:focus {
        border: 0px !important
    }
    .input:focus ~ label, input:valid ~ label, select:valid ~ label, textarea:valid ~ label {
    transform: translateY(0%) scale(0.8) !important;
}
</style>
@php
@endphp
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js"></script>


<div class="card-body">
    <div class="d-flex flex-wrap flex-sm-nowrap">
          <div class="row">
                <div class="row">
                    <div class=" col-lg-6 col-sm-6">
                        <div class="row w-100">
                            <div class="col-4">
                                <label class="text-nowrap text-dark">{{ __('First Name') }}</label><span
                                    class="text-danger pl-1"> *</span>
                            </div>
                            <div class="col-8">
                                <div class="input-group">
                                    <input class="input rounded h-30px  @error('name') is-invalid @enderror"
                                        name="first_name" type="text" id="name"
                                        placeholder="{{ __('Enter Your First Name') }}"
                                        value="{{ $userDetail->first_name }}" autocomplete="name" disabled>
                                    @error('name')
                                        <span class="invalid-feedback text-danger text-xs"
                                            role="alert">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class=" col-lg-6 col-sm-6">
                        <div class="row w-100">
                            <div class="col-5 pe-0">
                                <label class="text-nowrap text-dark">{{ __('Last Name') }}</label><span
                                    class="text-danger pl-1"> *</span>
                            </div>
                            <div class="col-7 px-0">
                                <div class="input-group">
                                    <input class="input rounded h-30px @error('name') is-invalid @enderror" name="last_name"
                                        type="text" id="name" placeholder="{{ __('Enter Your Last Name') }}"
                                        value="{{ $userDetail->last_name }}" autocomplete="name" disabled>
                                    @error('name')
                                        <span class="invalid-feedback text-danger text-xs"
                                            role="alert">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 col-lg-6 col-sm-6">
                        <div class="row w-100">
                            <div class="col-4">
                                <label class="text-nowrap text-dark">{{ __('Full Name') }}</label><span
                                    class="text-danger pl-1"> *</span>
                            </div>
                            <div class="col-8">
                                <div class="input-group">
                                    <input class="input rounded h-30px @error('name') is-invalid @enderror" name="name"
                                        type="text" id="name" value="{{ $userDetail->name }}" autocomplete="off" disabled>
                                    @error('name')
                                        <span class="invalid-feedback text-danger text-xs"
                                            role="alert">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 col-lg-6 col-sm-6">
                        <div class="row w-100">
                            <div class="col-5 pe-0">
                                <label class="text-nowrap text-dark" for="work_type">{{ __('Work Type') }}</label>
                            </div>
                            <div class="col-7 px-0">
                                <input class="input rounded h-30px" name="work_type" type="text" id="work_type"
                                    placeholder="{{ __('Enter Work Type') }}" value="{{ $userDetail->work_type }}"
                                    autocomplete="off" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 col-lg-6 col-sm-6">
                        <div class="row w-100">
                            <div class="col-4">
                                <label class="text-nowrap text-dark" for="personal_mobile">{{ __('Phone') }}</label>
                            </div>
                            <div class="col-8">
                                <input type="tel" id="phone" class="input rounded h-30px" maxlength="15"
                                    value="{{ $userDetail->phone }}"
                                    title="Please enter a valid phone number with country code"
                                    oninput="this.value = this.value.replace(/[^0-9+]/g, '')" onkeypress="" disabled>
                                <input type="hidden" id="phoneHidden" name="phone" value="{{ $userDetail->phone }}">
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 col-lg-6 col-sm-6">
                        <div class="row w-100">
                            <div class="col-5 pe-0">
                                {{ Form::label('company_doj', __('Date of Joining'), ['class' => 'text-nowrap text-dark']) }}
                                {{-- <span class="text-danger pl-1"> *</span> --}}
                            </div>
                            <div class="col-7 px-0">
                                <div class="form-icon-user">
                                    {{ Form::text('company_doj', null, ['class' => 'input rounded h-30px d_week current_date datepicker','disabled' => 'disabled', 'autocomplete' => 'off']) }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 col-lg-6 col-sm-6">
                        <div class="row w-100">
                            <div class="col-4">
                                {{ Form::label('dob', __('Date Of Birth'), ['class' => 'text-nowrap text-dark']) }}
                                {{-- <span class="text-danger pl-1"> *</span> --}}
                            </div>
                            <div class="col-8">
                                <div class="form-icon-user">
                                    {{ Form::text('dob', null, ['class' => 'input rounded h-30px d_week current_date datepicker','disabled' => 'disabled', 'autocomplete' => 'off']) }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 col-lg-6 col-sm-6">
                        <div class="row w-100">
                            <div class="col-5 pe-0">
                                <label class="text-nowrap text-dark"
                                    for="personal_mobile">{{ __('Mobile (Personal)') }}</label>
                            </div>
                            <div class="col-7 px-0">
                                <input type="tel" class="input rounded h-30px" name="personal_mobile"
                                    id="personal_mobile" value="{{ $userDetail->personal_mobile }}" autocomplete="off"
                                    maxlength="15" title="Please enter a valid phone number with country code"
                                    oninput="this.value = this.value.replace(/[^0-9+]/g, '')" onkeypress="" disabled>
                                <input type="hidden" id="personalMobileHidden" name="personal_mobile"
                                    value="{{ $userDetail->personal_mobile }}">
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 col-lg-6 col-sm-6">
                        <div class="row w-100">
                            <div class="col-4">
                                <label class="text-nowrap text-dark"
                                    for="mobile_company">{{ __('Mobile (Company)') }}</label>
                            </div>
                            <div class="col-8">
                                <input class="input rounded h-30px" type="text" id="mobile_company"
                                    value="{{ $userDetail->mobile_company }}" autocomplete="off" maxlength="15"
                                    inputmode="numeric" title="Please enter a valid phone number"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')" onkeypress="" disabled>
                                <input type="hidden" id="mobileCompanyHidden" name="mobile_company"
                                    value="{{ $userDetail->mobile_company }}">
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 col-lg-6 col-sm-6">
                        <div class="row w-100">
                            <div class="col-5 pe-0">
                                <label class=" text-dark"
                                    for="emergency_contact_name">{{ __('Emergency Contact Name') }}</label>
                            </div>
                            <div class="col-7 px-0">
                                <input class="input rounded h-30px" name="emergency_contact_name" type="text"
                                    id="emergency_contact_name" value="{{ $userDetail->emergency_contact_name }}"
                                    autocomplete="off" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 col-lg-6 col-sm-6">
                        <div class="row w-100">
                            <div class="col-4 pe-0">
                                <label class=" text-dark"
                                    for="emergency_contact_number">{{ __('Emergency Contact No') }}</label>
                            </div>
                            <div class="col-8">
                                <input class="input rounded h-30px" type="text" id="emergency_contact_number"
                                    value="{{ $userDetail->emergency_contact_number }}" autocomplete="off"
                                    maxlength="15" inputmode="numeric" title="Please enter a valid phone number"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')" onkeypress="" disabled>
                                <input type="hidden" id="emergencyContactNumberHidden" name="emergency_contact_number"
                                    value="{{ $userDetail->emergency_contact_number }}">
                            </div>
                        </div>
                    </div>
                
                    <div class="mt-6 col-lg-6 col-sm-6 {{ $userDetail->contractor == 1 ? 'hidden' : '' }}"
                        id="companyInput">
                        <div class="row w-100">
                            <div class="col-5">
                                <label class="text-nowrap text-dark" for="company">{{ __('Company') }}</label>
                            </div>
                            <div class="col-7">
                                <input class="input rounded h-30px" name="company" type="text" id="company"
                                    placeholder="{{ __('Enter Company') }}" value="{{ $userDetail->company }}"
                                    autocomplete="off" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 col-lg-6 col-sm-6 {{ $userDetail->contractor == 0 ? 'hidden' : '' }}"
                        id="companySelect">
                        <div class="row w-100">
                            <div class="col-5 pe-0">
                                {{ Form::label('company_id', __('Select Company'), ['class' => 'text-nowrap text-dark']) }}
                            </div>
                            <div class="col-6 px-0">
                                <div class="form-icon-user">
                                    <select name="company_id" id="company_id" class="input rounded h-30px disabled"
                                        required>
                                        @foreach ($companies as $company)
                                            <option value="{{ $company->id }}"
                                                {{ $userDetail->company_id == $company->id ? 'selected' : '' }}>
                                                {{ $company->name }}</option>
                                        @endforeach

                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mt-2">
                        <div class="row w-100">
                            <div class="col-5">
                                {!! Form::label('contractor', __('Contractor'), ['class' => 'text-dark mt-3']) !!}
                            </div>
                            <div class="d-flex col-7 px-0" style="gap:15px;">
                                <div class="d-flex justify-content-center align-items-center">
                                    {!! Form::radio('contractor', '1', $userDetail->contractor == 1, [
                                        'class' => 'h-40px',
                                        'id' => 'contractor_yes',
                                    ]) !!}
                                    {!! Form::label('contractor_yes', 'Yes', ['class' => 'form-check-label bg-transparent mt-2 fs-5']) !!}
                                </div>
                                <div class="d-flex justify-content-center align-items-center">
                                    {!! Form::radio('contractor', '0', $userDetail->contractor == 0, [
                                        'class' => 'h-40px',
                                        'id' => 'contractor_no',
                                    ]) !!}
                                    {!! Form::label('contractor_no', 'No', ['class' => 'form-check-label bg-transparent mt-2 fs-5']) !!}
                                </div>
                            </div>
                        </div>
                    </div>
                  
                  
                </div>


                <input type="hidden" name="user_profile" value="profile_info">

            </div>
    </div>

</div>
<!-- jQuery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<script>
    $(document).ready(function() {
        var d_id = $('.designation_id').val();
        getReportsto(d_id);
    });
    $(document).on('change', 'select[name=designation_id]', function() {
        var designation_id = $(this).val();
        getReportsto(designation_id);
    });

    function getReportsto(did) {
        $.ajax({
            url: '{{ route('hr.getreportouser') }}',
            type: 'GET',
            data: {
                "designation_id": did,
                "_token": "{{ csrf_token() }}",
            },
            success: function(data) {
                $('#report_id').empty();
                $('#alternate_report_to').empty();

                if (data.name_position) {
                    $('#report_id').append('<option value="' + data.reportToPositionId + '" selected>' + data
                        .name_position + '</option>');
                } else {
                    $('#report_id').append('<option  value=""  selected>' + 'N/A' + '</option>');
                }
                if (data.alternate_name_position) {
                    $('#alternate_report_to').append('<option value="' + data.alternateReportToPositionId + '" selected>' + data
                        .alternate_name_position + '</option>');
                } else {
                    $('#alternate_report_to').append('<option  value="" selected>' + 'N/A' + '</option>');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching report to users:', error);
            }
        });
    }
    $(document).ready(function() {
        // Function to initialize intlTelInput for a given input element and hidden input
        function initializeIntlTelInput(inputElement, hiddenInputElement) {
            let itiInstance = window.intlTelInput(inputElement, {
                initialCountry: "auto",
                separateDialCode: true,
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js",
            });

            inputElement.addEventListener("input", function() {
                let hiddenInput = document.querySelector(hiddenInputElement);
                hiddenInput.value = itiInstance.getNumber(intlTelInputUtils.numberFormat.E164);

                // Check validity
                checkPhoneNumberValidity(inputElement, itiInstance);
            });

            return itiInstance;
        }

        // Function to check if the phone number is valid and format it
        function checkPhoneNumberValidity(inputElement, itiInstance) {
            if (inputElement.value.trim() === "") {
                inputElement.classList.remove('invalid');
                return true;
            }

            let isValid = itiInstance.isValidNumber();

            if (isValid) {
                let formattedNumber = itiInstance.getNumber(intlTelInputUtils.numberFormat.INTERNATIONAL)
                    .replace(/^\+?[0-9]{1,3}/, '');
                inputElement.value = formattedNumber;
                inputElement.classList.remove('invalid');
            } else {
                inputElement.classList.add('invalid');
            }

            return isValid;
        }

        // Initialize intlTelInput for all phone number inputs
        let phoneiti = initializeIntlTelInput(document.querySelector("#phone"), "#phoneHidden");
        let mobileCompanyiti = initializeIntlTelInput(document.querySelector("#mobile_company"),
            "#mobileCompanyHidden");
        let personalMobileiti = initializeIntlTelInput(document.querySelector("#personal_mobile"),
            "#personalMobileHidden");
        let emergencyContactNumberiti = initializeIntlTelInput(document.querySelector(
            "#emergency_contact_number"), "#emergencyContactNumberHidden");

        // Function to validate phone numbers and submit the form if valid
        function validateAndSubmitForm() {
            let phoneInput = document.querySelector("#phone");
            let mobileCompanyInput = document.querySelector("#mobile_company");
            let personalMobileInput = document.querySelector("#personal_mobile");
            let emergencyContactNumberInput = document.querySelector("#emergency_contact_number");

            let phoneIsValid = checkPhoneNumberValidity(phoneInput, phoneiti);
            let mobileCompanyIsValid = checkPhoneNumberValidity(mobileCompanyInput, mobileCompanyiti);
            let personalMobileIsValid = checkPhoneNumberValidity(personalMobileInput, personalMobileiti);
            let emergencyContactNumberIsValid = checkPhoneNumberValidity(emergencyContactNumberInput,
                emergencyContactNumberiti);

            // If any phone number is invalid, scroll to the first invalid input
            if (!phoneIsValid || !mobileCompanyIsValid || !personalMobileIsValid || !
                emergencyContactNumberIsValid) {

                if (!phoneIsValid) {
                    focusAndScrollTo(phoneInput);
                } else if (!mobileCompanyIsValid) {
                    focusAndScrollTo(mobileCompanyInput);
                } else if (!personalMobileIsValid) {
                    focusAndScrollTo(personalMobileInput);
                } else if (!emergencyContactNumberIsValid) {
                    focusAndScrollTo(emergencyContactNumberInput);
                }
            } else {
                document.querySelector("#myForm").submit();
            }
        }

        // Function to focus and scroll to an element
        function focusAndScrollTo(element) {
            // element.focus();
            setTimeout(() => {
                let elementPosition = element.getBoundingClientRect().top + window.scrollY;
                let offsetPosition = elementPosition - (window.innerHeight / 2) + (element
                    .offsetHeight / 2);
                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }, 100);
        }

        // Attach the validateAndSubmitForm function to the button click event
        document.querySelector("#validateAndSubmitBtn").addEventListener("click", validateAndSubmitForm);

    });
    $(document).ready(function() {
        var now = new Date();
        var month = (now.getMonth() + 1).toString().padStart(2, '0');
        var day = now.getDate().toString().padStart(2, '0');
        var today = now.getFullYear() + '-' + month + '-' + day;
        $('.current_dates').val(today);
    });

    function triggerFileInput(event) {
        const nearestInput = event.target.nextElementSibling;
        nearestInput.click();
    }

    $(document).ready(function() {
        function toggleFields() {
            if ($('#contractor_yes').prop('checked')) {
                $('#companyInput').hide();
                $('#companySelect').show();
            } else {
                $('#companyInput').show();
                $('#companySelect').hide();
            }
        }

        toggleFields();

        $('input[type="radio"][name="contractor"]').change(function() {
            toggleFields();
        });
    });
</script>
<style scoped>
    .flatpickr-calendar.hasTime.noCalendar.animate.open.arrowTop.arrowLeft {
        width: 13% !important;
    }

    .iti.iti--allow-dropdown.iti--separate-dial-code {
        width: 100% !important;
    }
</style>
