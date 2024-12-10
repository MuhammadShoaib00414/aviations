@if (isset($sla))
    <div class="row justify-content-between">
        <div class="col-lg-8 col-sm-6">
            <div class="d-flex align-items-center">
                <div style="border-right: 1.9px solid gray;margin-right: 7px;height:30px;padding-right:7px"
                    class="row justify-content-between align-items-center">
                    <img style="max-width: 80px; max-height: 35px;padding-right: 0px;"
                        src="{{ asset('storage/airline_img/' . $airline->picture) }}">
                </div>
                <div class="d-flex flex-column">
                    <div><b>{{ $airline->name ?? '' }}</b></div>
                    <div>{{ $airline->iata ?? '' }} | {{ $airline->icao ?? '' }}</div>

                </div>
            </div>
        </div>
    </div>
    <div class="row mt-4 gx-10">
        <h4 class="mb-0"> Authorized Services</h4>
        @foreach ($sla as $key => $row)
            <div class="col-lg-3 col-sm-6 mt-2 fs-7">
                <div class="{{ $row->abbr }} p-2 text-white text-center rounded  justify-content-between"
                    style="padding:0.25rem 0.5rem!important;">
                    <span>{{ $row->abbr }}</span>
                </div>
            </div>
        @endforeach
    </div>
@endif
