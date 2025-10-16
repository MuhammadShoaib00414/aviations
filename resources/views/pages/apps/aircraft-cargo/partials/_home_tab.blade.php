<div class="tab-pane fade show active" id="homeTab" role="tabpanel" aria-labelledby="flightsTab-tab">
    {{-- Flight Selector --}}
    <div class="row mb-4">
        <div class="col-12">
        <div class="card">
            <div class="card-header p-4">
                <h3 class="card-title">Select Flight for Seat Map</h3>
                <p class="text-muted mb-0 fs-7">Showing flights from previous and current month</p>
            </div>
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-4">
                        <label for="flightSelectHome" class="form-label">Available Flights</label>
                            <select id="flightSelectHome" class="input rounded h-25px">
                                <option value="">Select Flight</option>
                                @foreach ($flights as $flight)
                                    @php
                                        $messageTypes = $flight->messages
                                            ->pluck('message_type')
                                            ->unique()
                                            ->implode('-');
                                        $displayName = sprintf(
                                            '%s - %s (%s)',
                                            $flight->flight_info,
                                            $flight->flight_datetime
                                            ? \Carbon\Carbon::parse($flight->flight_datetime)->format('M d, Y H:i')
                                            : 'N/A',
                                            $messageTypes ?: 'N/A',
                                        );
                                    @endphp
                                    <option value="{{ $flight->id }}" {{ request('flight_id') == $flight->id ? 'selected' : '' }}>
                                        {{ $displayName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Seat Map Display --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body p-4">
                    @if($flightdata)
                        <div class="mb-3">
                            <strong>Airline:</strong> {{ $flightdata->airline?->name ?? 'N/A' }}
                            <strong class="ms-4">Aircraft:</strong> {{ $flightdata->aircraftType?->name ?? 'N/A' }}
                        </div>
                    @endif
                    <div class="frame-wrapper">
                      
                        @if(isset($iframeSrc) && $iframeSrc)
                            <iframe id="seat-map-iframe" title="Seat map" class="seat-map" src="{{ $iframeSrc }}"
                                frameborder="0">
                            </iframe>
                        @else
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> No seat map available for this aircraft configuration. Please select a flight above.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

