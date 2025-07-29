<x-auth-layout>
    @section('title')
        Forgot Password
    @endsection
    <form class="form w-100" method="POST" action="{{ route('otp.check') }}">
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
                        OTP
                    </h1>
                    <div class="text-gray-500 fw-semibold fs-6">
                        Enter your OTP to reset your password.
                    </div>
                </div>
                <div class="fv-row mb-8">
                    <input type="text" name="otp" placeholder="Enter OTP" class="form-control mb-3" >
                </div>
                <div class="d-flex flex-wrap justify-content-center pb-lg-0">
                    <button class="btn btn-primary" type="submit">Verify</button>
                </div>

                <form method="POST" action="{{ route('otp.resend') }}">
                    @csrf
                    <button class="btn btn-primary mt-3">Resend OTP</button>
                </form>
            </div>


        </div>
    </form>

</x-auth-layout>
