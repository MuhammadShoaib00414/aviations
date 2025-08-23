<x-auth-layout>
    @section('title')
        Login
    @endsection
    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 120px;
        }

        .btn-gradient-purple {
            background: linear-gradient(135deg, #9b59b6 0%, #6c5ce7 100%);
            color: white;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-gradient-purple:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(108, 92, 231, 0.3);
        }

        .alert-light-blue {
            background-color: rgba(86, 184, 255, 0.15);
            border: 1px solid rgba(86, 184, 255, 0.2);
        }

        .rounded-3 {
            border-radius: 1rem !important;
        }

        .btn-outline-danger:hover {
            background-color: #dc3545;
            color: white;
        }
    </style>
    <form class="form w-100" novalidate="novalidate" id="kt_sign_in_form" data-kt-redirect-url="{{ url('/2fa/verify') }}"
        action="{{ route('login') }}">
        @csrf
        <div class="row">
            <div class="col-12 text-center">
                <img src="{{ asset('storage/uploads/sample/mainIcon.png') }}" class="img-fluid mb-10 w-150px">
            </div>
        </div>
        <div class="card">
            <div class="card-header text-center"
                style="--bs-bg-rgb-color: var(--bs-gray-200-rgb);background-color: var(--bs-gray-200);">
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
                    <h1 class="text-dark fw-bolder mb-3">Sign In</h1>

                    <div class="text-gray-500 fw-semibold fs-6">Your Aviation Campaign</div>
                </div>
                <input type="hidden" name="last_visited" id="last_visited">

                <div class="fv-row mb-8">
                    <input type="text" placeholder="Email" name="email" autocomplete="off"
                        class="form-control bg-transparent" value="" />
                </div>
                <div class="fv-row mb-3">
                    <input type="password" placeholder="Password" name="password" autocomplete="off"
                        class="form-control bg-transparent" value="" />
                </div>
                <div class="d-flex flex-stack flex-wrap gap-3 fs-base fw-semibold mb-8">
                    <div></div>
                    <a href="{{ route('forget-password') }}" class="link-primary">Forgot Password ?</a>
                </div>
                <div class="d-grid mb-10">
                    <button type="submit" id="kt_sign_in_submit" class="btn btn-primary">
                        @include('partials/general/_button-indicator', ['label' => 'Sign In'])
                    </button>
                </div>
            </div>
        </div>
    </form>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
    {{-- @php
$user = auth()->user();

$device = \App\Models\UserDevice::where('user_id', $user->id)
    ->where('device_fingerprint', session('fingerprint'))
    ->latest()
    ->first();
@endphp --}}

    @push('scripts')
        {{-- @if (($device && !$device->device_approved) || ($device && $device->device_status === 'Inactive')) --}}
        <div class="modal fade" id="unapprovedDeviceModal" tabindex="-1" aria-labelledby="unapprovedDeviceModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-gradient-primary border-0 text-white justify-content-center">
                        <div class="icon-container bg-white rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 60px; height: 60px; margin-top: -40px;">
                            <i class="bi bi-shield-exclamation text-primary fs-3"></i>
                        </div>
                    </div>

                    <div class="modal-body text-center py-4 px-5">
                        <h3 class="mb-3 fw-bold">Device Access Required</h3>

                        {{-- @if (!$device->device_approved) --}}
                        <p class="text-muted mb-4">This device is not registered. Please verify your device to access full
                            features.</p>
                        <div class="d-flex gap-3 justify-content-center">
                            <button type="button" id="registerDeviceBtn"
                                class="btn btn-gradient-purple px-4 rounded-pill shadow-sm flex-grow-1">
                                <i class="bi bi-device-ssd me-2"></i>Register Device
                            </button>
                            <button type="button" onclick="logout()"
                                class="btn btn-gradient-purple px-4 rounded-pill shadow-sm flex-grow-1"
                                data-bs-dismiss="modal">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </button>
                        </div>
                        {{-- @elseif ($device->device_status === 'Inactive')
                <div class="alert alert-light-blue bg-soft-info border-0 rounded-3 mb-4">
                    <i class="bi bi-info-circle-fill text-info me-2"></i>
                    <span class="text-muted">Your device is currently <strong class="text-dark">inactive</strong>. Please contact administrator for assistance.</span>
                </div>
                <div class="d-flex gap-3 justify-content-center">
                    <button type="button" class="btn btn-outline-secondary px-4 rounded-pill flex-grow-1" data-bs-dismiss="modal">
                        <i class="bi bi-headset me-2"></i>Contact Support
                    </button>
                    <button type="button" onclick="logout()" class="btn btn-gradient-purple px-4 rounded-pill shadow-sm flex-grow-1"  data-bs-dismiss="modal">
                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                    </button>
                </div>
            @endif --}}
                    </div>
                </div>
            </div>
        </div>

        <script>
            function logout() {
                sessionStorage.removeItem('lastVisited');

                fetch("{{ route('autoLogout') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": '{{ csrf_token() }}',
                        "Accept": "application/json",
                        "Content-Type": "application/json"
                    },
                }).then(() => {
                    window.location.href = "{{ route('login') }}";
                });
            }

            // document.addEventListener('DOMContentLoaded', function () {
            //     const modal = new bootstrap.Modal(document.getElementById('unapprovedDeviceModal'));
            //     modal.show();
            // });
            document.getElementById('registerDeviceBtn').addEventListener('click', function(e) {
                e.preventDefault();

                fetch("{{ route('device.request') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            device_name: navigator.userAgent
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        // alert(data.message);
                        // Remove the register button
                        document.getElementById('registerDeviceBtn').remove();

                        // Create a new paragraph showing the success message
                        const message = document.createElement('p');
                        message.className = 'text-success mt-3 fw-semibold';
                        message.textContent = 'Registration request sent successfully. Awaiting approval.';

                        // Append the message below the buttons
                        document.querySelector('#unapprovedDeviceModal .modal-body').appendChild(message);
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Something went wrong!');
                    });
            });
        </script>
        {{-- @endif --}}
    @endpush
    <script>
        localStorage.removeItem('inactivityExpired');
    </script>
    <script>
        document.getElementById('last_visited').value = sessionStorage.getItem('lastVisited') ?? '';
        console.log(sessionStorage.getItem('lastVisited'));
        (function() {
            'use strict';
            var timezone = 'UTC';
            var current_time = document.getElementById('current-time');
            var current_date = document.getElementById('current-date');
            var current_day = document.getElementById('current-day');
            var setTime = function() {
                var time = new Date();
                var options = {
                    timeZone: timezone,
                    hour12: false
                };
                current_time.innerHTML = time.toLocaleTimeString('en-US', options);
                current_date.innerHTML = time.toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                }) + ' (UTC)';
                current_day.innerHTML = time.toLocaleDateString('en-US', {
                    weekday: 'short'
                });
            }
            setTime();
            setInterval(setTime, 1000);
        })();
    </script>
</x-auth-layout>
