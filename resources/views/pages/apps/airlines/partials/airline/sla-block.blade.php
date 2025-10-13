<div class="row">
    <div class="col-lg-4 col-sm-6 mt-2 text-center fw-bold">SLA</div>
    <div class="col-lg-3 col-sm-6 mt-2 text-center fw-bold">Start Time</div>
    <div class="col-lg-3 col-sm-6 mt-2 text-center fw-bold">End Time</div>
    <div class="col-lg-2 col-sm-6 mt-2 text-center fw-bold">Duration</div>
</div>

@forelse ($slaRecords as $service)
    <div class="row mt-2">
        <div class="col-lg-4 col-sm-6 px-1">
            <div class="default p-2 text-white text-center rounded">
                {{ $service->name ?? 'N/A' }}
            </div>
        </div>
        <div class="col-lg-3 col-sm-6 px-1">
            <div class="blueShade2 p-1 rounded text-center text-white">
                {{ $service->start_time ?? '—' }}
            </div>
        </div>
        <div class="col-lg-3 col-sm-6 px-1">
            <div class="blueShade3 p-1 rounded text-center text-white">
                {{ $service->end_time ?? '—' }}
            </div>
        </div>
        <div class="col-lg-2 col-sm-6 px-1">
            <div class="blueShade4 p-1 rounded text-center text-white">
                {{ $service->duration ?? '—' }}
            </div>
        </div>
    </div>
@empty
    <div class="text-center mt-3 text-muted">No SLA records found for this airport.</div>
@endforelse
