@if(isset($sla[0]))
<div class="row justify-content-between">
    <div class="col-lg-8 col-sm-6">
        <div class="d-flex">
            <img style="max-width: 80px; max-height: 35px;" src="{{ asset('storage/airline_img/'.$sla[0]->airline_picture) }}">
            &nbsp;{{ $sla[0]->icao }} | {{ $sla[0]->iata }} | {{ $sla[0]->airline_name }}
        </div>
    </div>
</div>
<div class="row mt-4 gx-10">
    <h4 class="mb-0"> Authorized Services</h4>
    @foreach ($sla as $key => $row)
            <div class="col-lg-3 col-sm-6 mt-2 fs-7">
                <div class="{{ $row->abbr }} p-2 text-white text-center rounded  justify-content-between" style="padding:0.25rem 0.5rem!important;">
                    <span>{{ $row->abbr }}</span>
                </div>
            </div>
    @endforeach
</div>
@endif