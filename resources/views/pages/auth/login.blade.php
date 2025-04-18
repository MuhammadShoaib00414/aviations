<x-auth-layout>
    @section('title')
        Login
    @endsection
    <form class="form w-100" novalidate="novalidate" id="kt_sign_in_form" data-kt-redirect-url="{{ url('/2fa/verify') }}" action="{{ route('login') }}">
    @csrf
    <div class="row">
        <div class="col-12 text-center">
            <img src="{{image('logo/logo_client.png')}}" class="img-fluid mb-10 w-150px">
        </div>
    </div>
    <div class="card">
        <div class="card-header text-center" style="--bs-bg-rgb-color: var(--bs-gray-200-rgb);background-color: var(--bs-gray-200);">
            <div class="col-12 my-auto">
                <p  class="text-muted mt-3 mb-0 lead">
                    <span id="current-day" class="text-capitalize"></span>, <span id="current-date" class="text-capitalize"></span>
                </p>
                <h1 id="current-time" class="display-4 text-muted"></h1>
            </div>
        </div>
            <div class="card-body">
                <div class="text-center mb-11">
                    <h1 class="text-dark fw-bolder mb-3">Sign In</h1>
                   
                    <div class="text-gray-500 fw-semibold fs-6">Your Aviation Campaign</div>
                </div>
                <input type="hidden" name="last_visited" id="last_visited">

                <div class="fv-row mb-8">
                    <input type="text" placeholder="Email" name="email" autocomplete="off" class="form-control bg-transparent" value=""/>
                </div>
                <div class="fv-row mb-3">
                    <input type="password" placeholder="Password" name="password" autocomplete="off" class="form-control bg-transparent" value=""/>
                </div>
                <div class="d-flex flex-stack flex-wrap gap-3 fs-base fw-semibold mb-8">
                    <div></div>
                    <a href="{{ route('password.request') }}" class="link-primary">Forgot Password ?</a>
                </div>
                <div class="d-grid mb-10">
                    <button type="submit" id="kt_sign_in_submit" class="btn btn-primary">
                        @include('partials/general/_button-indicator', ['label' => 'Sign In'])
                    </button>
                </div>
        </div>
        <div class="mt-3">
            <a href="{{ route('fingerprint.test') }}" class="btn btn-sm btn-outline-info">
                Test Device Fingerprint
            </a>
        </div>
    </div>
    <div class="modal fade" id="registerNow" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Register Your Device
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-5">
                                <label class="w-175px">Name</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded" value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-5">
                                <label class="w-175px">Station</label>
                                <div class="input-group">
                                    <div class="input-group">
                                        <select class="input rounded">
                                          <option>EDDF | FRA</option>
                                          <option>EDDL | DUS</option>
                                          <option>EDDH | HAM</option>
                                          <option>EDDM | MUC</option>
                                        </select>
                                      </div>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-5">
                                <label class="w-175px">Phone No</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded" value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-5">
                                <label class="w-175px">Email</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded" value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-5">
                                <label class="w-175px">Device Name</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded" value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-5">
                                <label class="w-175px">Device Type</label>
                                <div class="input-group">
                                  <select class="input rounded">
                                    <option>IOS</option>
                                    <option>Android</option>
                                  </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pt-0">
                        <button type="submit" class="submitButton w-100px">Register</button>
                    </div>
            </div>
        </div>
    </div>
</form>
<script>
    document.getElementById('last_visited').value = sessionStorage.getItem('lastVisited') ?? '';
    console.log(sessionStorage.getItem('lastVisited'));
    (function() {
        'use strict';
        var timezone        = 'UTC';
        var current_time    = document.getElementById('current-time');
        var current_date    = document.getElementById('current-date');
        var current_day     = document.getElementById('current-day');
        var setTime = function() {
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
</x-auth-layout>
