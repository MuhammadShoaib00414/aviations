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
KTUtil.onDOMContentLoaded(function () {
    KTSigninGeneral.init();
});
