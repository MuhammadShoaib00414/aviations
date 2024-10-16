<x-auth-layout>
    @section('title')
    2 FA autehntication
    @endsection

    <form class="form w-100" novalidate="novalidate" method="POST" id="kt_sign_in_form"
        data-kt-redirect-url="{{ url('/choose-panel') }}" action="{{ route('2fa.verify.post') }}">
        @csrf
        <div class="row">
            <div class="col-12 text-center">
                <img src="{{ asset('logo/logo_client.png') }}" class="img-fluid mb-10 w-150px" alt="Logo">
            </div>
        </div>

        <!-- Input field for the 2FA code -->



        <div class="card">
            <div class="card-header text-center"
                style="--bs-bg-rgb-color: var(--bs-gray-200-rgb); background-color: var(--bs-gray-200);">
                <div class="col-12 my-auto">
                    <p class="text-muted mt-3 mb-0 lead">
                        <span id="current-day" class="text-capitalize"></span>, <span id="current-date"
                            class="text-capitalize"></span>
                    </p>
                    <h1 id="current-time" class="display-4 text-muted"></h1>
                </div>
            </div>

            <div class="card-body">
                <div class="text-center mb-11">
                    <h1 class="text-dark fw-bolder mb-3">Verify it's you</h1>
                    <div class="text-gray-500 fw-semibold fs-6">Your Aviation Campaign</div>
                    <p>We sent a verification code to your email. Enter the code
                        from the email in the field below.</p>
                </div>

                <!-- Input field for the 2FA code -->
                <div class="fv-row mb-8">
                    <label for="">6-digit code*</label>
                    <input type="text" placeholder="Enter 6-digit Code" name="two_factor_code" autocomplete="off"
                        class="form-control bg-transparent @error('two_factor_code') is-invalid @enderror" required />
                    @if ($errors->has('two_factor_code'))
                        <div class="invalid-feedback">{{ $errors->first('two_factor_code') }}</div>
                    @endif
                </div>

                <!-- Checkbox for confirming validity -->
                <div class="flex-stack flex-wrap fs-base fw-semibold mb-8">
                    <input type="checkbox" name="valid_code_confirmation" required
                        class="@error('valid_code_confirmation') is-invalid @enderror"> Trust this device for 60 days?
                    @if ($errors->has('valid_code_confirmation'))
                        <div class="invalid-feedback">{{ $errors->first('valid_code_confirmation') }}</div>
                    @endif
                </div>

                <!-- Submit button -->
                <div class="d-grid mb-10">
                    <button type="submit" id="kt_sign_in_submit" class="btn btn-primary">
                        @include('partials/general/_button-indicator', ['label' => 'Verify'])
                    </button>
                </div>
            </div>
        </div>

        <!-- Optional footer for branding -->
        {{--
        <div class="fv-row mb-3 text-muted text-center">
            <p>
                <span class="fw-bold">Powered By:</span> AvBIS - Aviation Management System<br>
                <img src="{{ asset('logo/AvBIS_logo.jpg') }}" class="img-fluid w-100px" alt="AvBIS Logo">
            </p>
        </div>
        --}}
    </form>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        (function () {
            'use strict';
            var timezone = 'UTC';
            var current_time = document.getElementById('current-time');
            var current_date = document.getElementById('current-date');
            var current_day = document.getElementById('current-day');
            var setTime = function () {
                var time = new Date();
                var options = { timeZone: timezone, hour12: false };
                current_time.innerHTML = time.toLocaleTimeString('en-US', options);
                current_date.innerHTML = time.toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                }) + ' (UTC)';
                current_day.innerHTML = time.toLocaleDateString('en-US', { weekday: 'short' });
            }
            setTime();
            setInterval(setTime, 1000);
        })();
    </script>
    <script>
        (function () {
            'use strict';
            var timezone = 'UTC';
            var current_time = document.getElementById('current-time');
            var current_date = document.getElementById('current-date');
            var current_day = document.getElementById('current-day');
            var setTime = function () {
                var time = new Date();
                var options = { timeZone: timezone, hour12: false };
                current_time.innerHTML = time.toLocaleTimeString('en-US', options);
                current_date.innerHTML = time.toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                }) + ' (UTC)';
                current_day.innerHTML = time.toLocaleDateString('en-US', { weekday: 'short' });
            }
            setTime();
            setInterval(setTime, 1000);
        })();

        "use strict";

        // Class definition
        var KTSigninGeneral = function () {
            // Elements
            var form;
            var submitButton;
            var validator;

            // Handle form validation
            var handleValidation = function () {
                validator = FormValidation.formValidation(
                    form,
                    {
                        fields: {
                            'two_factor_code': {
                                validators: {
                                    notEmpty: {
                                        message: 'The 6-digit code is required'
                                    },
                                    stringLength: {
                                        min: 6,
                                        max: 6,
                                        message: 'The code must be exactly 6 digits'
                                    },
                                    regexp: {
                                        regexp: /^[0-9]{6}$/,
                                        message: 'The code must be a numeric value'
                                    }
                                }
                            },
                            'valid_code_confirmation': {
                                validators: {
                                    notEmpty: {
                                        message: 'You must confirm that the code is valid'
                                    }
                                }
                            }
                        },
                        plugins: {
                            trigger: new FormValidation.plugins.Trigger(),
                            bootstrap: new FormValidation.plugins.Bootstrap5({
                                rowSelector: '.fv-row',
                                eleInvalidClass: '',  // Comment to enable invalid state icons
                                eleValidClass: ''     // Comment to enable valid state icons
                            })
                        }
                    }
                );
            }

            // Handle form submission via AJAX
            var handleSubmitAjax = function () {
                submitButton.addEventListener('click', function (e) {
                    // Prevent default button action
                    e.preventDefault();

                    // Validate the form
                    validator.validate().then(function (status) {
                        if (status == 'Valid') {
                            submitButton.setAttribute('data-kt-indicator', 'on');
                            submitButton.disabled = true;

                            // Submit the form data using Axios
                            axios.post(submitButton.closest('form').getAttribute('action'), new FormData(form)).then(function (response) {
                                if (response.data.success) {
                                    form.reset();
                                    const redirectUrl = form.getAttribute('data-kt-redirect-url');
                                    if (redirectUrl) {
                                        location.href = redirectUrl;
                                    }
                                } else {
                                    Swal.fire({
                                        text: "The code you entered is incorrect, please try again.",
                                        icon: "error",
                                        buttonsStyling: false,
                                        confirmButtonText: "Ok, got it!",
                                        customClass: {
                                            confirmButton: "btn btn-primary"
                                        }
                                    });
                                }
                            }).catch(function (error) {
                                Swal.fire({
                                    text: "An error occurred, please try again.",
                                    icon: "error",
                                    buttonsStyling: false,
                                    confirmButtonText: "Ok, got it!",
                                    customClass: {
                                        confirmButton: "btn btn-primary"
                                    }
                                });
                            }).then(() => {
                                submitButton.removeAttribute('data-kt-indicator');
                                submitButton.disabled = false;
                            });
                        } else {
                            // Handle the case when validation fails
                            Swal.fire({
                                text: "Please enter the 6-digit code and confirm it's valid.",
                                icon: "warning", // Change this to a warning icon
                                buttonsStyling: false,
                                confirmButtonText: "Ok, I'll fix it!",
                                customClass: {
                                    confirmButton: "btn btn-primary"
                                }
                            });
                        }
                    });
                });
            }

            // Public functions
            return {
                init: function () {
                    form = document.querySelector('#kt_sign_in_form');
                    submitButton = document.querySelector('#kt_sign_in_submit');
                    handleValidation();
                    handleSubmitAjax();
                }
            };
        }();

        // On document ready
        document.addEventListener('DOMContentLoaded', function () {
            KTSigninGeneral.init();
        });
    </script>

</x-auth-layout>