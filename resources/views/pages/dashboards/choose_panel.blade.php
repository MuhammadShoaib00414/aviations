<x-blank-layout>
    @section('title')
        Choose Panel
    @endsection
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
                </section>
            </div>
        </div>
    </div>
    @php
    $user = auth()->user();

    $deviceApproved = \App\Models\UserDevice::where('user_id', $user->id)
        ->where('device_fingerprint', session('fingerprint'))
        ->where('device_approved', true)
        ->exists();
@endphp
@push('scripts')
@if (!$deviceApproved)
<!-- Optional: Modal HTML -->
<div class="modal fade" id="unapprovedDeviceModal" tabindex="-1" aria-labelledby="unapprovedDeviceModalLabel" aria-hidden="">
    <div class="modal-dialog">
        <div class="modal-content text-center p-4">
            <h5 class="modal-title mb-3">Unapproved Device</h5>
            <p>Your device is not registered. Please register it to continue.</p>
            <a href="#" class="btn btn-primary" id="registerDeviceBtn">Register Now</a>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = new bootstrap.Modal(document.getElementById('unapprovedDeviceModal'));
        modal.show();
    });
    document.getElementById('registerDeviceBtn').addEventListener('click', function (e) {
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
