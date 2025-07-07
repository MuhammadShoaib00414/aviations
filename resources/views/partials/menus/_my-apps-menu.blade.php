<div class="menu menu-sub menu-sub-dropdown menu-column w-100 w-sm-350px" data-kt-menu="true">
    <div class="card">
        <div class="card-header h-50px">
            <div class="card-title">Quick Links</div>
        </div>
        <div class="card-body py-3">
            <div class="mh-450px scroll-y me-n5 pe-5">
                <div class="row g-2">
                    @can('Flight')
                        <div class="col-3">
                            <a href="{{ route('flights.index') }}" class="d-flex flex-column flex-center text-center text-gray-800 text-hover-primary bg-hover-light rounded py-4 px-3 mb-3" target="_blank">
                                <span class="menu-icon">
                                    <i class="fa fa-lg fa-fw fa fa-plane"></i>
                                </span> <span class="fw-semibold">Flights</span>
                            </a>
                        </div>
                    @endcan

                    @can('Flight Comms')
                        <div class="col-3">
                            <a href="{{ route('flight.comms') }}" class="d-flex flex-column flex-center text-center text-gray-800 text-hover-primary bg-hover-light rounded py-4 px-3 mb-3" target="_blank">
                                <span class="menu-icon">
                                    <i class="fa fa-lg fa-fw fa fa-envelope"></i>
                                </span> <span class="fw-semibold">Flight Comms</span>
                            </a>
                        </div>
                    @endcan

                    @can('Flight Tracker')
                        <div class="col-3">
                            <a href="{{ route('occ.flight-tracker.index') }}" class="d-flex flex-column flex-center text-center text-gray-800 text-hover-primary bg-hover-light rounded py-4 px-3 mb-3" target="_blank">
                                <span class="menu-icon">
                                    <i class="fa fa-lg fa-fw fa fa-globe"></i>
                                </span> <span class="fw-semibold">Flight Tracker</span>
                            </a>
                        </div>
                    @endcan

                    @can('Flight Watch')
                        <div class="col-3">
                            <a href="{{ route('flight-watch') }}" class="d-flex flex-column flex-center text-center text-gray-800 text-hover-primary bg-hover-light rounded py-4 px-3 mb-3" target="_blank">
                                <span class="menu-icon">
                                    <i class="fa fa-lg fa-fw fa fa-plane"></i>
                                </span>
                                <span class="fw-semibold">Flight Watch</span>
                            </a>
                        </div>
                    @endcan

                    @can('Staff Watch')
                        <div class="col-3">
                            <a href="{{ url('/staff-watch') }}"
                                class="d-flex flex-column flex-center text-center text-gray-800 text-hover-primary bg-hover-light rounded py-4 px-3 mb-3" target="_blank">
                                <span class="menu-icon">
                                    <i class="fa fa-lg fa-fw fa fa-user-check"></i>
                                </span>
                                <span class="fw-semibold">Staff Watch</span>
                            </a>
                        </div>
                    @endcan

                    @can('Positions')
                        <div class="col-3">
                            <a href="{{ url('/flight-position') }}"
                                class="d-flex flex-column flex-center text-center text-gray-800 text-hover-primary bg-hover-light rounded py-4 px-3 mb-3" target="_blank">
                                <span class="menu-icon">
                                    <i class="fa fa-lg fa-fw fa fa-globe"></i>
                                </span>
                                <span class="fw-semibold">Flight Position</span>
                            </a>
                        </div>
                    @endcan

                </div>
            </div>
        </div>
    </div>
</div>
