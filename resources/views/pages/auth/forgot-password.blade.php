<x-auth-layout>
    @section('title')
        Forgot Password
    @endsection
    <form class="form w-100" novalidate="novalidate" id="kt_password_reset_form" data-kt-redirect-url="{{ route('login') }}" action="{{ route('password.request') }}">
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
                <div class="text-center mb-10">
                    <h1 class="text-dark fw-bolder mb-3">
                        Forgot Password ?
                    </h1>
                    <div class="text-gray-500 fw-semibold fs-6">
                        Enter your email to reset your password.
                    </div>
                </div>
                <div class="fv-row mb-8">
                    <input type="text" placeholder="Email" name="email" autocomplete="off" class="form-control bg-transparent" value=""/>
                </div>
                <div class="d-flex flex-wrap justify-content-center pb-lg-0">
                    <button type="button" id="kt_password_reset_submit" class="btn btn-primary me-4">
                        @include('partials/general/_button-indicator', ['label' => 'Submit'])
                    </button>
                    <a href="{{ route('login') }}" class="btn btn-light"><i class="fa fa-arrow-left"></i> Go Back</a>
                </div>
            </div>
        </div>
    </form>
    <script>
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
