<div class="card mt-4">
    <div id="mainLoader" class="d-none text-center py-5">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-3">Loading cargo visualization...</p>
    </div>
    
    <div class="card-body p-4">
        <ul class="nav nav-tabs nav-line-tabs" role="tablist">
            <li class="nav-item-inner me-3" role="presentation">
                <a role="tab" aria-selected="true" href="#List" data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-3 text-dark rounded border-0 active"
                    tabindex="-1"> List
                </a>
            </li>
            <li class="nav-item-inner me-3" role="presentation">
                <a role="tab" aria-selected="true" href="#CPM" data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-3 text-dark rounded border-0"
                    tabindex="-1"> CPM
                </a>
            </li>
            <li class="nav-item-inner me-3" role="presentation">
                <a role="tab" aria-selected="false" href="#LDM" data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-3 text-dark rounded border-0">
                    LDM
                </a>
            </li>
            <li class="nav-item-inner me-3" role="presentation">
                <a role="tab" aria-selected="false" href="#UCM" data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-3 text-dark rounded border-0">
                    UCM
                </a>
            </li>
        </ul>
        
        <div class="tab-content mt-4">
            {{-- List Tab --}}
            <div class="tab-pane fade show active" id="List" role="tabpanel">
                <div class="data-table table-responsive">
                    <table class="table tableStandard table-bordered border-dark mt-0 align-middle">
                        <thead class="text-center h-20px">
                            <tr>
                                <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">No</th>
                                <th colspan="2" class="px-5 align-middle" nowrap="nowrap">Source</th>
                                <th rowspan="2" nowrap="nowrap" class="px-5 align-middle">CPT</th>
                                <th rowspan="2" nowrap="nowrap" class="px-5 align-middle">Position</th>
                                <th colspan="4" class="px-5 align-middle" nowrap="nowrap">Container Details</th>
                                <th rowspan="2" nowrap="nowrap" class="px-5 align-middle">Weight (KGs)</th>
                                <th rowspan="2" nowrap="nowrap" class="px-5 align-middle">Content</th>
                                <th rowspan="2" nowrap="nowrap" class="px-5 align-middle">VR</th>
                            </tr>
                            <tr>
                                <th nowrap="nowrap" class="px-5 pt-1">CPM</th>
                                <th nowrap="nowrap" class="px-5">UCM</th>
                                <th nowrap="nowrap" class="px-5">Type</th>
                                <th nowrap="nowrap" class="px-5">ID</th>
                                <th nowrap="nowrap" class="px-5">Owner</th>
                                <th nowrap="nowrap" class="px-5">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($cpm_data && $cpm_data->details)
                                @foreach ($cpm_data->details as $index => $detail)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td class="text-center">✅</td>
                                        <td class="text-center">{{ $detail->status !== 'NIL' ? '-' : '❌' }}</td>
                                        <td class="text-center">{{ substr($detail->position, 0, 1) }}</td>
                                        <td class="text-center">{{ $detail->position }}</td>
                                        <td class="text-center">{{ substr($detail->uld ?? '', 0, 3) }}</td>
                                        <td class="text-center">{{ $detail->uld ?? '-' }}</td>
                                        <td class="text-center">{{ substr($detail->uld, -2) ?? '-' }}</td>
                                        <td class="text-center">{{ $detail->status ?? '-' }}</td>
                                        <td class="text-center">{{ $detail->weight ?? 0 }}</td>
                                        <td class="text-center">
                                            {{ $detail->compartment ?? ' ' }}-{{ mapCompartmentCode($detail->compartment) }}
                                        </td>
                                        <td class="text-center">-</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="12" class="text-center">No CPM data available for this flight</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
            
            {{-- CPM Tab --}}
            <div class="tab-pane fade" id="CPM" role="tabpanel">
                @if ($cpm_data)
                    <div class="row">
                        <div class="col-md-12">
                            <h5>Raw CPM Message</h5>
                            <div class="bg-light p-3 rounded"
                                style="font-family: monospace; white-space: pre-wrap; max-height: 400px; overflow-y: auto;">
                                @if ($cpm_data->flight && $cpm_data->flight->messages->where('message_type', 'CPM')->first())
                                    {{ $cpm_data->flight->messages->where('message_type', 'CPM')->first()->message }}
                                @else
                                    CPM message content not available
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <div class="alert alert-warning text-center">
                        <h5>No CPM Data Available</h5>
                        <p>CPM data is not available for the selected flight.</p>
                    </div>
                @endif
            </div>
            
            {{-- LDM Tab --}}
            <div class="tab-pane fade" id="LDM" role="tabpanel">
                <div id="ldmLoader" class="d-none text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3">Loading LDM data...</p>
                </div>
                <div id="ldmContent" class="alert alert-info text-center">
                    <h5>In Progress</h5>
                    <p>LDM data processing is currently in development.</p>
                </div>
            </div>
            
            {{-- UCM Tab --}}
            <div class="tab-pane fade" id="UCM" role="tabpanel">
                <div id="ucmLoader" class="d-none text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3">Loading UCM data...</p>
                </div>
                <div id="ucmContent" class="alert alert-info text-center">
                    <h5>In Progress</h5>
                    <p>UCM data processing is currently in development.</p>
                </div>
            </div>
        </div>
    </div>
</div>

