<x-blank-layout>
    @section('title')
        Choose Panel
    @endsection
    {{-- <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 120px;
        }
        
        .btn-gradient-purple {
            background: linear-gradient(135deg, #9b59b6 0%, #6c5ce7 100%);
            color: white;
            border: none;
            transition: transform 0.2s;
        }
        
        .btn-gradient-purple:hover {
            color: white;
            transform: translateY(-2px);
        }
        
        .alert-light-blue {
            background-color: rgba(86, 184, 255, 0.15);
            border: 1px solid rgba(86, 184, 255, 0.2);
        }
        
        .rounded-3 {
            border-radius: 1rem !important;
        }
    </style> --}}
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
    <div class="container">
        <div class="row">
            <div class="col-12">
                <section class="d-flex flex-center gap-8 flex-wrap ">
                    <div class="card col-xxl-2 col-xl-2 col-md-4 col-sm-6 card-flush shadow-lg">
                        <div class="card-body">
                            <a href="{{ url('dashboard') }}">
                                <img src="{{ image('panels/home_final.png') }}" class="img-fluid h-80px" alt="">
                            </a>
                        </div>
                        <div class="">
                            <a href="{{ url('dashboard') }}">
                                <h3>Home</h3>
                            </a>
                        </div>
                    </div>
                    @can('HR')
                        <div class="card col-xxl-2 col-xl-2 col-md-4 col-sm-6 card-flush shadow-lg">
                            <div class="card-body">
                                <a href="{{ route('dashboard') }}">
                                    <img src="{{ image('panels/hr_final.png') }}" class="img-fluid rounded h-80px"
                                        alt="">
                                </a>
                            </div>
                            <div class="">
                                <a href="{{ route('dashboard') }}">
                                    <h3>HR</h3>
                                </a>
                            </div>
                        </div>
                    @endcan

                    @can('Flight Comms')
                        <div class="card col-xxl-2 col-xl-2 col-md-4 col-sm-6 card-flush shadow-lg">
                            <div class="card-body">
                                <a href="{{ route('flight.comms') }}">
                                    <img src="{{ image('panels/flight_comm_final.png') }}" class="img-fluid rounded h-80px"
                                        alt="">
                                </a>
                            </div>
                            <div class="">
                                <a href="{{ route('flight.comms') }}">
                                    <h3>Flight Comm</h3>
                                </a>
                            </div>
                        </div>
                    @endcan

                    @can('Flight Tracker')
                        <div class="card col-xxl-2 col-xl-2 col-md-4 col-sm-6 card-flush shadow-lg">
                            <div class="card-body">
                                <a href="{{ route('dashboard') }}">
                                    <img src="{{ image('panels/flight_tracker_final.png') }}"
                                        class="img-fluid rounded h-80px" alt="">
                                </a>
                            </div>
                            <div class="">
                                <a href="{{ route('dashboard') }}">
                                    <h3>Flight Tracker</h3>
                                </a>
                            </div>
                        </div>
                    @endcan

                    @can('Flight Watch')
                        <div class="card col-xxl-2 col-xl-2 col-md-4 col-sm-6 card-flush shadow-lg">
                            <div class="card-body">
                                <a href="{{ route('flight-watch') }}">
                                    <img src="{{ image('panels/flight_watch_final.png') }}"
                                        class="img-fluid rounded h-80px" alt="">
                                </a>
                            </div>
                            <div class="">
                                <a href="{{ route('flight-watch') }}">
                                    <h3>Flight Watch</h3>
                                </a>
                            </div>
                        </div>
                    @endcan

                    @can('Staff Watch')
                        <div class="card col-xxl-2 col-xl-2 col-md-4 col-sm-6 card-flush shadow-lg">
                            <div class="card-body">
                                <a href="{{ route('dashboard') }}">
                                    <img src="{{ image('panels/staff_watch_final.png') }}" class="img-fluid rounded h-80px"
                                        alt="">
                                </a>
                            </div>
                            <div class="">
                                <a href="{{ url('/staff-watch') }}">
                                    <h3>Staff Watch</h3>
                                </a>
                            </div>
                        </div>
                    @endcan


                    @can('My Duties')
                        <div class="card col-xxl-2 col-xl-2 col-md-4 col-sm-6 card-flush shadow-lg">
                            <div class="card-body">
                                <a href="{{ route('dashboard') }}">
                                    <img src="{{ image('panels/my_duties_final.png') }}" class="img-fluid rounded h-80px"
                                        alt="">
                                </a>
                            </div>
                            <div class="">
                                <a href="{{ route('dashboard') }}">
                                    <h3>My Duties</h3>
                                </a>
                            </div>
                        </div>
                    @endcan

                    @can('Airlines')
                        <div class="card col-xxl-2 col-xl-2 col-md-4 col-sm-6 card-flush shadow-lg">
                            <div class="card-body">
                                <a href="{{ route('dashboard') }}">
                                    <img src="{{ image('panels/airlines_final.png') }}" class="img-fluid rounded h-80px"
                                        alt="">
                                </a>
                            </div>
                            <div class="">
                                <a href="{{ route('dashboard') }}">
                                    <h3>Airlines</h3>
                                </a>
                            </div>
                        </div>
                    @endcan

                </section>
            </div>
        </div>
    </div>
    @php
        $user = auth()->user();

        $device = \App\Models\UserDevice::where('user_id', $user->id)
            ->where('device_fingerprint', session('fingerprint'))
            ->latest()
            ->first();
    @endphp

    @push('scripts')
        @if (($device && !$device->device_approved) || ($device && $device->device_status === 'Inactive'))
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

                            @if (!$device->device_approved)
                                <p class="text-muted mb-4">This device is not registered. Please verify your device to
                                    access full features.</p>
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
                            @elseif ($device->device_status === 'Inactive')
                                <div class="alert alert-light-blue bg-soft-info border-0 rounded-3 mb-4">
                                    <i class="bi bi-info-circle-fill text-info me-2"></i>
                                    <span class="text-muted">Your device is currently <strong
                                            class="text-dark">inactive</strong>. Please contact administrator for
                                        assistance.</span>
                                </div>
                                <div class="d-flex gap-3 justify-content-center">
                                    <button type="button" class="btn btn-gradient-purple px-4 rounded-pill flex-grow-1"
                                        data-bs-dismiss="modal">
                                        <i class="bi bi-headset me-2"></i>Contact Support
                                    </button>
                                    <button type="button" onclick="logout()"
                                        class="btn btn-gradient-purple px-4 rounded-pill shadow-sm flex-grow-1"
                                        data-bs-dismiss="modal">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </div>
                            @endif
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

                document.addEventListener('DOMContentLoaded', function() {
                    const modal = new bootstrap.Modal(document.getElementById('unapprovedDeviceModal'));
                    modal.show();
                });
                document.getElementById('registerDeviceBtn').addEventListener('click', function(e) {
                    e.preventDefault();

                    fetch("{{ route('device.request') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                device_name: navigator.userAgent // optional: send browser/device info
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            alert(data.message);

                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Something went wrong!');
                        });
                });
            </script>
        @endif
    @endpush


</x-blank-layout>
