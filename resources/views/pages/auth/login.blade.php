<x-auth-layout>
    @section('title')
        Login
    @endsection
    <form class="form w-100" novalidate="novalidate" id="kt_sign_in_form" data-kt-redirect-url="{{ url('/choose-panel') }}" action="{{ route('login') }}">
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
    </div>
    {{--<div class="fv-row mb-3 text-muted text-center">
        <p>
            <span class="fw-bold">Powered By:</span> AvBIS - Aviation Management System<br>
            <img src="{{image('logo/AvBIS_logo.jpg')}}" class="img-fluid w-100px" alt="">
        </p>
    </div>--}}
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
