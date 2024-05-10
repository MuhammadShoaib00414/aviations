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
                            <a href="{{ route('flight.comms')) }}">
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
                            <a href="{{ route('dashboard') }}">
                                <h3>Staff Watch</h3>
                            </a>
                        </div>
                    </div>
                    <div class="card col-xxl-2 col-xl-2 col-md-4 col-sm-6 card-flush shadow-lg">
                        <div class="card-body">
                            <a href="{{ route('dashboard') }}">
                                <img src="{{ image('panels/my_duties_final.png') }}" class="img-fluid rounded h-80px" alt="">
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
                                <img src="{{ image('panels/airlines_final.png') }}" class="img-fluid rounded h-80px" alt="">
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
</x-blank-layout>
