<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Device Fingerprint Test</div>

                <div class="card-body">
                    @if (session('message'))
                        <div class="alert alert-info">
                            {{ session('message') }}
                        </div>
                    @endif

                    @if (session('fingerprint'))
                        <div class="mb-4">
                            <h5>Registered Fingerprint:</h5>
                            <code>{{ session('fingerprint') }}</code>
                        </div>
                    @endif

                    @if (session('current_fingerprint'))
                        <div class="mb-4">
                            <h5>Current Fingerprint:</h5>
                            <code>{{ session('current_fingerprint') }}</code>
                        </div>

                        @if (session('fingerprint') && session('current_fingerprint'))
                            <div class="alert alert-{{ session('fingerprint') === session('current_fingerprint') ? 'success' : 'danger' }}">
                                {{ session('fingerprint') === session('current_fingerprint') 
                                    ? 'Fingerprints match! Same device detected.' 
                                    : 'Fingerprints differ! Different device detected.' }}
                            </div>
                        @endif
                    @endif

                    <form method="POST" action="{{ route('fingerprint.check') }}">
                        @csrf
                        <button type="submit" class="btn btn-primary">
                            Check Current Device Fingerprint
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
