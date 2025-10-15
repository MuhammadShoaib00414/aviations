<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header p-4">
                <h5 class="card-title">Cargo Type Legend</h5>
            </div>
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-2 mb-2">
                        <div class="d-flex align-items-center">
                            <div class="w-20px h-20px blue me-2 border border-dark"></div>
                            <span>Baggage</span>
                        </div>
                    </div>
                    <div class="col-md-2 mb-2">
                        <div class="d-flex align-items-center">
                            <div class="w-20px h-20px green me-2 border border-dark"></div>
                            <span>Cargo</span>
                        </div>
                    </div>
                    <div class="col-md-2 mb-2">
                        <div class="d-flex align-items-center">
                            <div class="w-20px h-20px purple me-2 border border-dark"></div>
                            <span>Mail</span>
                        </div>
                    </div>
                    <div class="col-md-2 mb-2">
                        <div class="d-flex align-items-center">
                            <div class="w-20px h-20px lightgreen me-2 border border-dark"></div>
                            <span>Bulk</span>
                        </div>
                    </div>
                    <div class="col-md-2 mb-2">
                        <div class="d-flex align-items-center">
                            <div class="w-20px h-20px skyblue me-2 border border-dark"></div>
                            <span>Courier</span>
                        </div>
                    </div>
                    <div class="col-md-2 mb-2">
                        <div class="d-flex align-items-center">
                            <div class="w-20px h-20px gray me-2 border border-dark"></div>
                            <span>Empty/No Data</span>
                        </div>
                    </div>
                </div>
            </div>
            
            @if (!empty($flight_data['cpm']) && !empty($flight_data['cpm']['compartments']))
                <div class="card-header p-4">
                    <h5 class="card-title">Weight Summary</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-4">
                            <div
                                class="d-flex align-items-center justify-content-between p-3 bg-primary bg-opacity-10 rounded">
                                <div>
                                    <h6 class="mb-0 text-primary">CPM Total Weight</h6>
                                    <small class="text-muted">Container Position Message</small>
                                </div>
                                <div class="text-end">
                                    <h4 class="mb-0 text-primary fw-bold">
                                        {{ number_format($flight_data['cpm']['total_weight']) }} KGs
                                    </h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div
                                class="d-flex align-items-center justify-content-between p-3 bg-success bg-opacity-10 rounded">
                                <div>
                                    <h6 class="mb-0 text-success">LDM Total Weight</h6>
                                    <small class="text-muted">Load Distribution Message</small>
                                </div>
                                <div class="text-end">
                                    <h4 class="mb-0 text-success fw-bold">0</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div
                                class="d-flex align-items-center justify-content-between p-3 bg-info bg-opacity-10 rounded">
                                <div>
                                    <h6 class="mb-0 text-info">Total Compartments</h6>
                                    <small class="text-muted">Active compartments</small>
                                </div>
                                <div class="text-end">
                                    <h4 class="mb-0 text-info fw-bold">
                                        {{ count($flight_data['cpm']['compartments']) }}
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

