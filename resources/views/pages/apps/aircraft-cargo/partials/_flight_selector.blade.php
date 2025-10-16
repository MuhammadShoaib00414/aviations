<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header p-4">
                <h3 class="card-title">Select Flight for Cargo Visualization</h3>
                <p class="text-muted mb-0 fs-7">Showing flights from previous and current month</p>
            </div>
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-4">
                        <label for="flightSelect" class="form-label">Available Flights</label>
                        <select id="flightSelect" class="input rounded h-25px">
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
                
                <div class="row mt-4">
                    <div class="col-12">
                        <div id="mainLoader" class="d-none text-center py-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-3">Loading cargo visualization...</p>
                        </div>

                        @if (empty($flight_data['cpm']) || empty($flight_data['cpm']['compartments']))
                            <div id="noFlightMessage" class="alert alert-info text-center">
                                <h4>No Flight Selected</h4>
                                <p>Please select a flight from the dropdown above to view the cargo visualization.</p>
                            </div>
                        @else
                            @include('pages.apps.aircraft-cargo.partials._cargo_visualization', ['flight_data' => $flight_data])
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

