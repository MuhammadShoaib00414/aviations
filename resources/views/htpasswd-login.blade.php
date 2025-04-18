<link rel="stylesheet" href="{{ asset('assets/css/style.bundle.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
<style>
    .input-container .input-auth {
        font-size: 16px;
        width: 100%;
        border: none;
        border-bottom: 2px solid #979595;
        padding: 0px;
        background-color: transparent;
        outline: none;
    }

    .input-container .label {
        position: absolute;
        top: 0;
        left: 0;
        color: #979595;
        transition: all 0.3s ease;
        pointer-events: none;
    }

    .input-container .input-auth:focus~.label,
    .input-container .input-auth:valid~.label {
        top: -16px !important;
        font-size: 12px !important;
        color: #3b557c !important;
        transform: translateY(0%) scale(1) !important;
    }

    .input-container .underline {
        background-color: #3b557c;
        transform: scaleX(0);
        transition: all 0.3s ease;
    }

    .input-container .input-auth:focus~.underline,
    .input-container .input-auth:valid~.underline {
        transform: scaleX(1);
    }

    .text-white {
        color: white !important
    }

    input:valid~label {
        transform: translateY(0%) scale(1) !important;
        background: transparent !important
    }

    .modal-dialog-centered {
        min-height: calc(85% - var(--bs-modal-margin) * 2) !important;
    }

    @media (min-width: 992px) {
        .modal-lg {
            --bs-modal-width: 700px !important;
        }
    }
    .blueColor{
        color:#2e4362 !important
    }
</style>
<div class="modal fade show d-block" id="addairline" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content bg-light">
            <form method="POST" action="{{ url('/htpasswd-login') }}" class="mb-0">
                @csrf
                <div class="modal-header BlueBg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Please Sign In
                    </h5>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-12 mt-6">
                            <div class="input-container position-relative">
                                <input class="input-auth" 
                                       type="text" 
                                       name="username" 
                                       required 
                                       autocomplete="new-username" 
                                       readonly 
                                       onfocus="this.removeAttribute('readonly')">
                                <label for="input" class="label">Username</label>
                                <div class="underline position-absolute bottom-0 start-0 h-2px w-100"></div>
                            </div>
                        </div>
                        <div class="col-12 mt-6">
                            <div class="input-container position-relative">
                                <input class="input-auth" 
                                       type="password" 
                                       name="password" 
                                       required 
                                       autocomplete="new-password"
                                       readonly 
                                       onfocus="this.removeAttribute('readonly')">
                                <label for="input" class="label">Password</label>
                                <div class="underline position-absolute bottom-0 start-0 h-2px w-100"></div>
                            </div>
                        </div>
                        <div class="col-12 mt-3 fw-bold"><I>By signing into this portal, I am indicating that the
                                information contained herein is confidential, and I shall comply with Company policies,
                                including terms of use, confidentiality, security and privacy.</I>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-2 justify-content-between align-items-center">
                    <div class="rememberMe">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDefault">
                            <label class="form-check-label blueColor" for="flexSwitchCheckDefault">Remember Me</label>
                        </div>
                        {{-- <div class="forgotPassword mt-3 ms-2">
                            <a class="blueColor">Forgot your password?</a>
                        </div> --}}
                    </div>
                    <button type="submit" class="submitButton">Login</button>
                </div>
                <div class="privacyPolicy d-flex justify-content-center p-3">
                    <a class="blueColor">Terms of Use | </a> <a class="mx-1 blueColor">Privacy Policy & Cookies </a> © 2025
                </div>
            </form>
        </div>
    </div>
</div>
