@php

    $userId = Auth::user()->id;
    $today = now()->format('Y-m-d');

    $employee = \DB::table('hrm_employees')->where('user_id', $userId)->first();
    $attendance = \DB::table('staff_attendance')
        ->where('employee_id', $employee->id)
        ->where('date', $today)
        ->orderBy('id', 'desc')
        ->first();

    $config = \App\Models\ClientConfiguration::select('location_required')->first();

@endphp
<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-color fw-semibold py-4 fs-6 w-275px"
    data-kt-menu="true">
    <div class="menu-item px-3">
        <div class="menu-content d-flex align-items-center px-3">
            <div class="symbol symbol-50px me-5">
                @if (Auth::user()->profile_photo_url)
                    <img alt="Logo" src="{{ Auth::user()->profile_photo_url }}" />
                @else
                    @php
                        $parts = explode(' ', trim(Auth::user()->name));
                        $initials = '';
                        if (isset($parts[0])) {
                            $initials .= strtoupper(substr($parts[0], 0, 1));
                        }
                        if (isset($parts[1])) {
                            $initials .= strtoupper(substr($parts[1], 0, 1));
                        }
                    @endphp
                    <div
                        class="symbol-label fs-3 {{ app(\App\Actions\GetThemeType::class)->handle('bg-primary text-white', Auth::user()->name) }}">
                        {{ $initials }}
                    </div>
                @endif
            </div>
            <div class="d-flex flex-column">
                <div class="fw-bold d-flex align-items-center fs-5">{{ Auth::user()->name }}</div>
                <a href="#"
                    class="fw-semibold d-inline-block mw-150px overflow-hidden text-ellipsis whitespace-nowrap text-muted text-hover-primary fs-7">{{ Auth::user()->email }}</a>
                <span
                    class="badge badge-light-success fw-bold d-inline-block mw-150px overflow-hidden text-ellipsis whitespace-nowrap fs-8 text-uppercase px-2 py-1">{{ Auth::user()->roles->pluck('name')[0] ?? 'N/A' }}</span>
                <div class="d-flex flex-column">
                    <div class="d-flex">
                        @if (!$attendance || $attendance->status == 'time_out')
                            <button type="button" class="submitButton submitButton-green" onclick="timeIn()">
                                Time In
                            </button>
                        @elseif($attendance->status == 'time_in')
                            <button type="button" class="submitButton submitButton-red" onclick="timeOut()">
                                Time Out
                            </button>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
    <div class="separator my-2"></div>
    <div class="menu-item px-5">

        @php
            $employee = \DB::table('hrm_employees')
                ->where('user_id', \Auth::user()->id)
                ->first();
        @endphp


        <a href="{{ route('hr.profile.user', parameters: \Illuminate\Support\Facades\Crypt::encrypt($employee->id)) }}"
            class="menu-link px-5">My Profile</a>

    </div>
    <div class="menu-item px-5">
        <a href="{{ route('hr.change-password') }}" class="menu-link px-5" target="_blank">Change Password</a>

    </div>
    <div class="menu-item px-5" data-kt-menu-trigger="{default: 'click', lg: 'hover'}"
        data-kt-menu-placement="left-start" data-kt-menu-offset="-15px, 0">
        <a href="#" class="menu-link px-5">
            <span class="menu-title position-relative">Mode
                <span class="ms-5 position-absolute translate-middle-y top-50 end-0">{!! getIcon('night-day', 'theme-light-show fs-2') !!}
                    {!! getIcon('moon', 'theme-dark-show fs-2') !!}</span></span>
        </a>
        @include('partials/theme-mode/__menu')
    </div>
    <div class="menu-item px-5 my-1">
        <a href="{{ route('account.setting') }}" class="menu-link px-5">Account Settings</a>
    </div>
    {{-- <div class="menu-item px-5">
        <a class="button-ajax menu-link px-5" href="#" id="logout-button"
         data-action="{{ route('logout') }}"
         data-method="post" data-csrf="{{ csrf_token() }}" data-reload="true" onclick="handleLogout()">
            Sign Out
        </a>
    </div> --}}
    <div class="menu-item px-5">
        <a href="#" class="menu-link px-5" onclick="handleLogout(event)">
            Sign Out
        </a>
    </div>
</div>

<div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-labelledby="resetPasswordModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="resetPasswordModalLabel">Reset Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Send Reset Link</button>
                </div>
            </form>

        </div>
    </div>
</div>


@php
    $loginTime = session('login_time');
@endphp
<script>
    function handleLogout(e) {
        sessionStorage.removeItem('lastVisited');
        localStorage.removeItem('fcmToken');
        localStorage.removeItem('fcmTokenSent');
        e.preventDefault();

        const loginTime = new Date("{{ $loginTime }}");
        const now = new Date();
        const hoursLoggedIn = (now - loginTime) / (1000 * 60 * 60);

        const csrfToken = '{{ csrf_token() }}';

        if (hoursLoggedIn >= 8) {
            fetch("{{ route('logout') }}", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    "Accept": "application/json",
                    "Content-Type": "application/json"
                }
            }).then(() => {
                window.location.href = "{{ route('login') }}";
            });
        } else {

            fetch("{{ route('autoLogout') }}", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    "Accept": "application/json",
                    "Content-Type": "application/json"
                }
            }).then(() => {
                window.location.href = "{{ route('login') }}";
            });
        }
    }

    {{-- window.addEventListener("beforeunload", function (e) { --}}
    {{--   --}}
    {{--    navigator.sendBeacon("{{ route('autoLogout') }}"); --}}
    {{-- }); --}}
</script>
<script>
    function timeIn() {
        let locationRequired = "{{ $config?->location_required }}";

        if (locationRequired === "yes") {
            if (!navigator.geolocation) {
                alert("Geolocation is not supported by your browser.");
                return;
            }

            navigator.geolocation.getCurrentPosition(function(position) {
                // Location permission granted
                let latitude = position.coords.latitude;
                let longitude = position.coords.longitude;

                $.ajax({
                    url: '/time-in',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.error) {
                            $('#flash-message-container').html(response.flasher);
                        } else {
                            location.reload();
                        }

                    },
                    error: function(xhr) {
                        $('#flash-message-container').html(response.flasher);
                    }
                });



            }, function(error) {
                // Location access denied or error
                alert("Please enable location services in your browser to mark Time In.");
                return;
            });
        } else {

            $.ajax({
                url: '/time-in',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.error) {
                        $('#flash-message-container').html(response.flasher);
                    } else {
                        location.reload();
                    }

                },
                error: function(xhr) {
                    $('#flash-message-container').html(response.flasher);
                }
            });
        }

        // {{-- $.ajax({ --}}
        // {{--    url: '/time-in',  // Define the route for time-in --}}
        // {{--    method: 'POST', --}}
        // {{--    data: { --}}
        // {{--        _token: '{{ csrf_token() }}' --}}
        // {{--    }, --}}



        // {{-- }); --}}

        // location.reload();
    }



    function timeOut() {

        let locationRequired = "{{ $config?->location_required }}";

        if (locationRequired === "yes") {
            if (!navigator.geolocation) {
                alert("Geolocation is not supported by your browser.");
                return;
            }

            navigator.geolocation.getCurrentPosition(function(position) {
                // Location permission granted
                let latitude = position.coords.latitude;
                let longitude = position.coords.longitude;
                // Send AJAX request with location data
                sendtimeOutRequest();

            }, function(error) {
                // Location access denied or error
                alert("Please enable location services in your browser to mark Time In.");
                return;
            });
        } else {

            sendtimeOutRequest();
        }

        // {{-- $.ajax({ --}}
        // {{--    url: '/time-out',  // Define the route for time-out --}}
        // {{--    method: 'POST', --}}
        // {{--    data: { --}}
        // {{--        _token: '{{ csrf_token() }}' --}}
        // {{--    }, --}}
        // {{--    // success: function (response) { --}}
        // {{--    //     if (response.success) { --}}
        // {{--    //         $('#flash-message-container').html(response.flasher); --}}
        // {{--    //         // location.reload(); // Reload the page --}}
        // {{--    //     }else{ --}}
        // {{--    //         alert('something went wrong'); --}}
        // {{--    //     } --}}
        // {{--    // }, --}}
        // {{--    // error: function (xhr) { --}}
        // {{--    //     alert("Error: " + xhr.responseJSON.message); --}}
        // {{--    // } --}}
        // {{-- }); --}}
    }

    function sendtimeOutRequest() {
        $.ajax({
            url: '/time-out',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.error) {
                    $('#flash-message-container').html(response.flasher);
                } else {
                    location.reload();
                }
            },
            error: function(xhr) {
                let errorMessage = xhr.responseJSON?.message ||
                    "Something went wrong while marking Time Out.";
                $('#flash-message-container').html(`<div class="alert alert-danger">${errorMessage}</div>`);
            }
        });
    }
</script>
