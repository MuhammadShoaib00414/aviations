<x-default-layout>
    @section('title')
        Airline Detail View
    @endsection
    <link rel="stylesheet" href="{{ asset('assets/js/custom/staff-sequence-timeline/timeline.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
        .blueShade2 {
            background-color: #0089c0
        }

        .blueShade3 {
            background-color: #006790
        }

        .blueShade4 {
            background-color: #02435f
        }

        .IconCircle {
            border: 1px solid white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 14px;
            height: 13px;
            padding-top: 2px;
        }

        .tag.lg {
            font-size: 1rem;
            line-height: 1.1875rem;
            height: 1.1875rem;
            outline-width: 2px;
            font-weight: 400;
        }

        .tag {
            font-size: .625rem;
            line-height: .8125rem;
            font-weight: 400;
            height: .8125rem;
            background: transparent;
            display: inline-block;
            outline: 1px solid #e5e9f9;
            padding: 0 4px;
            color: #0b143c;
            margin-left: 6px;
            white-space: nowrap;
            vertical-align: middle;
            border-radius: 4px;
            -webkit-border-radius: 4px;
            -moz-border-radius: 4px;
            background-clip: padding-box;
        }

        a.tag {
            outline: 1px solid #e7f3fe;
            color: #027aff;
        }

        .greenBtn,
        .lightBlueBtn,
        .redBtn,
        .yellowBtn {
            color: var(--bs-primary-inverse) !important;
            padding: 2px 4px !important;
            border-radius: .2rem;
            font-size: .65rem !important;
            height: 17px !important;
        }

        .redBtn {
            background: #eb2226 !important;
        }

        .yellowBtn {
            background: #f0a00b !important;
        }

        html {
            scroll-behavior: smooth;
        }

        h2[id] {
            scroll-margin-top: 80px;
        }

        .tab-pane#airlineFleet {
            scroll-margin-top: 250px;
        }

        .handling-airport-icon .airport-marker.handling {
            position: relative;
            top: 5px;
            left: 4px;
            width: 20px;
            height: 20px;
            background: #000cb6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 12px;
            box-shadow: 0 0 4px rgba(0, 0, 0, 0.3);
        }

        .paired-airport-icon .airport-marker.paired {
            position: relative;
            top: 5px;
            left: 4px;
            width: 20px;
            height: 20px;
            background: #0077b6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 12px;
            box-shadow: 0 0 4px rgba(0, 0, 0, 0.3);
        }

        .aircraft-img {
            position: absolute;
            top: -6px;
            left: 50%;
            transform: translateX(-50%);
            width: 16px;
            height: 16px;
        }

        .equal-height.ready {
            visibility: visible;
            transition: none;
            /* prevents flicker */
        }

        .equal-height {
            visibility: hidden;
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
        }

        .equal-height>[class*="col-"] {
            display: flex;
            flex-direction: column;
        }

        .equal-height .content-box {
            flex-grow: 1;
            min-height: 250px;
        }

        .equal-height.row {
            margin-left: 0;
            margin-right: 0;
        }

        @media (max-width: 991px) {
            .equal-height {
                flex-direction: column;
            }
        }

        .pane {
            display: flex;
            flex-direction: column;
            height: 425px;
        }

        .pane>.d-flex.flex-column.h-100 {
            flex: 1;
        }

        .pane .flex-grow-1 {
            flex: 1;
            min-height: 0;
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Airlines</a></li>
            </ul>
        </div>
    </div>
    <main>
        <div class="data-header mt-4">
            <div class="container-md">
                <div class="row">
                    <div class="col">
                        <div class="d-flex align-items-center">
                            @php
                                $image_path = $airline->picture
                                    ? asset('storage/airline_img/' . $airline->picture)
                                    : asset('storage/airline_img/no_logo.png');
                            @endphp
                            <h1 class="text-title ms-3 me-3 mb-0">
                                {{ $airline->name }}

                                <span class="tag lg"> {{ $airline->iata }}</span> <span
                                    class="tag lg">{{ $airline->icao }}</span>
                            </h1>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <ul class="nav nav-tabs nav-line-tabs ps-1" role="tablist">
                            <li class="nav-item-inner me-3" role="presentation">
                                <a role="tab" aria-selected="true" href="#General" data-bs-toggle="tab"
                                    class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center active"
                                    tabindex="-1">General
                                    <span class="underline"></span>
                                </a>
                            </li>
                            <li class="nav-item-inner me-3" role="presentation">
                                <a role="tab" aria-selected="true" href="#airlineFleet" data-bs-toggle="tab"
                                    class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center"
                                    tabindex="-1">Airline Fleet
                                    <span class="underline"></span>
                                </a>
                            </li>
                            <li class="nav-item-inner me-3" role="presentation">
                                <a role="tab" aria-selected="true" href="#Upcoming" data-bs-toggle="tab"
                                    class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center"
                                    tabindex="-1">Today's Flights
                                    <span class="underline"></span>
                                </a>
                            </li>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-content">
            <div class="tab-pane fade show active" id="General" role="tabpanel" aria-labelledby="flightsTab-tab">
                <div class="row mt-3">
                    <div class="col-12 col-lg-8">
                        <div class="map position-relative w-100">
                            <div
                                style="position: relative; padding-bottom:423px; height: 0; overflow: hidden;border-radius:1rem;border:1px solid #bfbfbf">
                                <div id="map"
                                    style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4">
                        <div class="pane flex rounded-4 px-4 py-3 border border-dark border-opacity-25 fs-5 h-425px">
                            <div class="row text-center">
                                <div
                                    class="col-3 col-lg-12 mb-5 d-flex align-items-center justify-content-center h-50px">
                                    <img src="{{ $image_path }}" alt="{{ $airline->iata }}"
                                        style="width: 100%; max-width: 128px;" loading="lazy">
                                </div>
                                <div class="col-3 col-lg-4 d-flex flex-column justify-content-center">
                                    <span class="text-muted mb-0 d-block order-2">IATA</span>
                                    <span class="fw-semibold mb-0 d-block order-1">{{ $airline->iata }}</span>
                                </div>
                                <div
                                    class="col-3 col-lg-4 d-flex flex-column justify-content-center border-start border-end border-dark border-opacity-25">
                                    <span class="text-muted mb-0 d-block order-2">ICAO</span>
                                    <span class="fw-semibold mb-0 d-block order-1">{{ $airline->icao }}</span>
                                </div>
                                <div class="col-3 col-lg-4 d-flex flex-column justify-content-center">
                                    <span class="text-muted mb-0 d-block order-2 ">IATA No.</span>
                                    <span class="fw-semibold mb-0 d-block order-1">{{ $airline->iata_form }}</span>
                                </div>
                            </div>
                            <div class="d-flex flex-column h-100 justify-content-between">
                                <hr class="my-3">
                                <div class="d-flex flex-column justify-content-center py-0">
                                    <div class="d-flex item align-items-center">
                                        <div
                                            class="d-flex justify-content-center align-items-center p-4 bg-secondary rounded-3 me-4 h-45px">
                                            <i class="fa-radio fa-solid" style="color: #4b5675 !important"></i>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <span class="text-muted mb-0 d-block order-2">Callsign</span>
                                            <span
                                                class="fw-semibold mb-0 d-block order-1">{{ $airline->callsign }}</span>
                                        </div>
                                    </div>
                                </div>
                                <hr class="my-3">
                                <div class="d-flex flex-column justify-content-center py-0">
                                    <div class="d-flex item align-items-center">
                                        <div
                                            class="d-flex justify-content-center align-items-center p-4 bg-secondary rounded-3 me-4 h-45px">
                                            <i class="fa-solid fa-plane-up" style="color: #4b5675 !important"></i>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <span class="text-muted mb-0 d-block order-2">Fleet Size</span>
                                            <span class="fw-semibold mb-0 d-block order-1">
                                                {{ $aircraft_types->sum('count') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <hr class="my-3">
                                <div class="d-flex flex-column justify-content-center py-0">
                                    <div class="d-flex item flex-column">
                                        <div class="d-flex align-items-center">
                                            <div
                                                class="d-flex justify-content-center align-items-center p-4 bg-secondary rounded-3 me-4 h-45px">
                                                <i class="fa-globe-americas fa-solid"
                                                    style="color: #4b5675 !important"></i>
                                            </div>
                                            <div>
                                                @forelse($handlingAirportsWithDestinations as $item)
                                                    <div class="d-flex align-items-center mt-1 w-100">
                                                        <span
                                                            class="fs-7 w-30px d-inline-flex fw-semibold mb-0">{{ $item['airport'] }}</span>
                                                        <span class="ki-solid ki-arrow-right fs-5 mx-2"
                                                            style="color: black !important"></span>
                                                        <span class="fs-7 fw-normal small text-muted">
                                                            {{ implode(' , ', $item['pairs']) }}
                                                        </span>
                                                    </div>
                                                @empty
                                                    <span class="fw-normal text-muted">No destinations found</span>
                                                @endforelse
                                            </div>
                                        </div>
                                        <div class="d-flex">
                                            <div class="w-55px">
                                            </div>
                                            <span class="text-muted mt-3">Online Destinations</span>
                                        </div>

                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
                    {{-- @php
                        // Manual overrides for Wikipedia links
                        $wikiOverrides = [
                            'AeroItalia SRL' => 'https://en.wikipedia.org/wiki/AeroItalia',
                            'GP Aviation' => 'https://de.wikipedia.org/wiki/GP_Aviation',
                            'Iberia' => 'https://en.wikipedia.org/wiki/Iberia_(airline)',
                            'Hibernian Airlines' => 'https://de.wikipedia.org/wiki/Hibernian_Airlines',
                            'Leav Aviation' => 'https://de.wikipedia.org/wiki/Leav_Aviation',
                            'SkyUp Airlines Europe' => 'https://en.wikipedia.org/wiki/SkyUp_Airlines',
                            'Star East Airlines' => 'https://de.wikipedia.org/wiki/Star_East_Airlines',
                        ];
                        $wikiUrl =
                            $wikiOverrides[$airline->name] ??
                            'https://en.wikipedia.org/wiki/' . str_replace(' ', '_', $airline->name);
                    @endphp

                    <div class="row">
                        <div class="col d-flex justify-content-center align-items-center">
                            <a href="{{ $wikiUrl }}" target="_blank" title="View on Wikipedia">
                                <button
                                    class="submitButton submitButton-info d-flex justify-content-center align-items-center w-100px">
                                    Wikipedia
                                </button>
                            </a>
                        </div>
                    </div> --}}
                </div>
                <div class="row equal-height mt-4">
                    <div class="col-12 col-lg-6">
                        <div class="">
                            {{-- Fleet Section --}}
                            <div class="d-flex align-items-center mb-2">
                                <h2 id="fleet" class="text-subtitle-2 flex-fill mb-0 ms-6">Fleet</h2>
                                <a href="javascript:void(0)" class="view-all-fleet"
                                    title="View the entire fleet">View all</a>
                            </div>
                            <div
                                class="rounded-4 border border-dark border-opacity-25 table-responsive text-nowrap content-box">
                                <table class="table align-middle mb-0 border-0">
                                    <tbody>
                                        @forelse($limitedAircrafts as $type)
                                            <tr class="border-bottom border-dark border-opacity-25">
                                                <td style="width: 90%;padding:0.24rem 1rem" class="border-0">
                                                    <a href="javascript:void(0)"
                                                        data-target="#type-{{ Str::slug($type->name) }}"
                                                        class="d-flex align-items-center go-to-type">
                                                        <span class="d-inline-flex me-2">
                                                            <svg height="30" viewBox="0 0 40 40" width="30"
                                                                xmlns="http://www.w3.org/2000/svg">
                                                                <path
                                                                    d="m61.1399988 66.0817022 1.4520953-1.4520952c.4809672-.4809673 1.8759658-2.0593527 4.6722532-1.4898372l3.8617702.9208055 2.4958038-2.4958039c.3188707-.3193545.8409669-.3193545 1.1598376 0l1.6645144 1.6640306c.3188706.3188706.3188706.8409668 0 1.1598375l-.7591928.7591927 3.6783833.8772572 3.4340287-3.4025771c1.086773-1.0775795 2.3153201-1.841611 3.6846736-2.2906428 1.3374179-.4383866 2.2553202-.4804834 2.9849969.104516.0343548.0275806.067258.06.0948386.0943548.5845155.7301605.5424188 1.6480628.104516 2.9854807-.4495157 1.3693534-1.2135471 2.5979006-2.2906428 3.6846736l-3.403061 3.4336416.8772572 3.6788672.7591927-.7591928c.3188707-.3188706.8414508-.3188706 1.1603214 0l1.6640306 1.6640305c.3188706.3188707.3188706.8414508 0 1.1603214l-2.4958039 2.4958039.9203216 3.8612863c.5699994 2.7967713-1.0088699 4.1917698-1.4898371 4.6727371l-1.4520953 1.4520953-5.9414455-12.1707939s-2.2301589 2.1111269-3.0982226 2.9791905c-.8680636.8680636-3.1006419 1.8599981-3.1006419 1.8599981s1.1501601 4.8101563 1.161773 4.8798336c.134516.8230637-.1088709.9333861-.3759674 1.2256439l-2.2920944 2.3656427-3.8593508-6.4117675-6.4122514-3.8593509 2.3656427-2.2925782c.2927416-.2666127.4030641-.5099995 1.2256439-.3754835.0701612.011129 4.8798336 1.1612891 4.8798336 1.1612891s.9919345-2.2320945 1.860482-3.1001581c.8680636-.8680636 2.9787066-3.0982226 2.9787066-3.0982226z"
                                                                    fill="#d3d3d3" fill-opacity=".571"
                                                                    fill-rule="evenodd"
                                                                    transform="translate(-56 -55)" />
                                                            </svg>
                                                        </span>
                                                        {{ $type->name }}
                                                    </a>
                                                </td>
                                                <td class="text-end border-0 px-4 py-1">{{ $type->count ?? 0 }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="2" class="text-center px-4 py-1">No aircraft types
                                                    found
                                                    for
                                                    this airline.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-6">
                        <div class="">
                            {{-- SLA Section --}}
                            <div class="d-flex align-items-center">
                                <h2 class="text-subtitle-2 flex-fill mb-0 ms-6">SLA</h2>
                                <ul class="nav nav-tabs nav-line-tabs ps-5" id="airport-filter" role="tablist"
                                    style="border-bottom: none;">
                                    <div class="d-flex w-50">
                                        @foreach ($airports as $airport)
                                            <span role="presentation" class="mr-3 nav-item-inner"> <a
                                                    href="javascript:void(0)"
                                                    class="nav-link subNav rounded-0 pt-2 pb-1 px-2 fs-6 my-0 me-0 text-dark border-0 position-relative text-center filter-anchor airport-tab ms-2 {{ $loop->first ? 'active' : '' }}"
                                                    data-airport-id="{{ $airport->id }}"
                                                    data-airline-id="{{ $airline->id }}"
                                                    style="margin-top: 0px !important"> {{ $airport->code }} <span
                                                        class="underline"></span> </a> </span>
                                        @endforeach
                                    </div>
                                </ul>
                            </div>
                            <div id="sla-content"
                                class="rounded-4 border border-dark border-opacity-25 px-5 pb-4 content-box">
                                @include('pages.apps.airlines.partials.airline.sla-block', ['sla' => $sla])
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-12">
                    <div class="col">
                        <div class="d-flex align-items-center mb-2">
                            <h2 id="upcoming" class="text-subtitle-2 flex-fill mb-0 ms-6">Today's Flights</h2>
                            <a href="javascript:void(0)" class="view-all-upcoming">
                                View all
                            </a>
                        </div>
                        <div class="rounded-4 border border-dark border-opacity-25 table-responsive mb-5">
                            <table class="table table-hover align-middle text-nowrap border-0 mb-0">
                                <thead>
                                    <tr>
                                        <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                            scope="col">
                                            Flight</th>
                                        <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                            style="width: 12%" scope="col">Date</th>
                                        <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                            style="width: 22%" scope="col">Departures</th>
                                        <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                            style="width: 16%" scope="col">From</th>
                                        <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                            style="width: 16%" scope="col">To</th>
                                        <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                            style="width: 22%" scope="col">Arrivals</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($limitedFlights as $flight)
                                        <tr class=" border-bottom border-dark border-opacity-25">
                                            <td class="p-3 border-0">
                                                <a href="{{ url('/data/flight/' . $flight->flight_info) }}">
                                                    {{ $flight->flight_info }}
                                                </a>
                                            </td>
                                            <td class="p-3 border-0">
                                                {{ $flight->scheduled_departure_time ? \Carbon\Carbon::parse($flight->scheduled_departure_time)->format('d M Y') : '' }}
                                            </td>


                                            <td class="p-3 border-0">
                                                <div class="d-inline-flex align-items-center">

                                                    {{-- Always show STD in light blue --}}
                                                    @if (!empty($flight->std_title))
                                                        <span class="me-2 lightBlueBtn">
                                                            {{ $flight->std_title }}
                                                        </span>
                                                        {{ $flight->std_time ?? '' }}
                                                    @endif

                                                    {{-- Actual Departure (ATD) --}}
                                                    @if (!empty($flight->departure_title) && $flight->departure_title === 'ATD')
                                                        <span class="mx-3 fw-bold {{ $flight->departure_color }}">
                                                            {{ $flight->departure_title }}
                                                        </span>
                                                        {{ $flight->departure_time ?? '' }}
                                                        @if (!empty($flight->departure_delay_title))
                                                            <span class="{{ $flight->departure_delay_color }} ms-2">
                                                                {{ $flight->departure_delay }}
                                                            </span>
                                                        @endif
                                                    @endif

                                                    {{-- Estimated Departure (ETD) --}}
                                                    @if (!empty($flight->departure_title) && $flight->departure_title === 'ETD')
                                                        <span class="mx-3 fw-bold yellowBtn">
                                                            {{ $flight->departure_title }}
                                                        </span>
                                                        {{ $flight->departure_time ?? '' }}
                                                        @if (!empty($flight->departure_delay_title))
                                                            <span class="{{ $flight->departure_delay_color }} ms-2">
                                                                {{ $flight->departure_delay }}
                                                            </span>
                                                        @endif
                                                    @endif

                                                </div>
                                            </td>


                                            <td class="p-3 border-0">
                                                <div class="d-flex align-items-center">
                                                    {{ $flight->departureAirport->iata_code }} |
                                                    {{ $flight->departureAirport->icao_code }}
                                                    {{-- <a class="tag">{{ $flight->departureAirport->iata_code }}</a> --}}
                                                </div>
                                            </td>
                                            <td class="p-3 border-0">
                                                <div class="d-flex align-items-center">
                                                    {{ $flight->arrivalAirport->iata_code }} |
                                                    {{ $flight->arrivalAirport->icao_code }}
                                                    {{-- <a class="tag">{{ $flight->arrivalAirport->iata_code }}</a> --}}
                                                </div>
                                            </td>
                                            <td class="p-3 border-0">
                                                <div class="d-inline-flex align-items-center">

                                                    {{-- Always show STA in light blue --}}
                                                    @if (!empty($flight->sta_title))
                                                        <span class="me-2 lightBlueBtn">
                                                            {{ $flight->sta_title }}
                                                        </span>
                                                        {{ $flight->sta_time ?? '' }}
                                                    @endif

                                                    {{-- Actual Arrival (ATA) --}}
                                                    @if (!empty($flight->arrival_title) && $flight->arrival_title === 'ATA')
                                                        <span class="mx-3 fw-bold {{ $flight->arrival_color }}">
                                                            {{ $flight->arrival_title }}
                                                        </span>
                                                        {{ $flight->arrival_time ?? '' }}
                                                        @if (!empty($flight->arrival_delay_title))
                                                            <span class="{{ $flight->arrival_delay_color }} ms-2">
                                                                {{ $flight->arrival_delay }}
                                                            </span>
                                                        @endif
                                                    @endif

                                                    {{-- Estimated Arrival (ETA) --}}
                                                    @if (!empty($flight->arrival_title) && $flight->arrival_title === 'ETA')
                                                        <span class="mx-3 fw-bold yellowBtn">
                                                            {{ $flight->arrival_title }}
                                                        </span>
                                                        {{ $flight->arrival_time ?? '' }}
                                                        @if (!empty($flight->arrival_delay_title))
                                                            <span class="{{ $flight->arrival_delay_color }} ms-2">
                                                                {{ $flight->arrival_delay }}
                                                            </span>
                                                        @endif
                                                    @endif

                                                </div>
                                            </td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">No flights scheduled today.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="airlineFleet" role="tabpanel" aria-labelledby="flightsTab-tab">
                @include('pages.apps.airlines.partials.airline.airlines_aircraft_type')
            </div>
            <div class="tab-pane fade" id="Upcoming" role="tabpanel" aria-labelledby="flightsTab-tab">
                <h2 class="text-subtitle-2 my-3 ms-6">Upcoming Flights</h2>
                <div class="rounded-4 border border-dark border-opacity-25 table-responsive mb-5">
                    <table class="table table-hover align-middle text-nowrap border-0 mb-0">
                        <thead>
                            <tr>
                                <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                    scope="col">
                                    Flight</th>
                                <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                    style="width: 12%" scope="col">Date</th>
                                <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                    style="width: 22%" scope="col">Departures</th>
                                <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                    style="width: 16%" scope="col">From</th>
                                <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                    style="width: 16%" scope="col">To</th>
                                <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                    style="width: 22%" scope="col">Arrivals</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($flights as $flight)
                                <tr class=" border-bottom border-dark border-opacity-25">
                                    <td class="p-3 border-0">
                                        <a href="{{ url('/data/flight/' . $flight->flight_info) }}">
                                            {{ $flight->flight_info }}
                                        </a>
                                    </td>
                                    <td class="p-3 border-0">
                                        {{ $flight->scheduled_departure_time ? \Carbon\Carbon::parse($flight->scheduled_departure_time)->format('d M Y') : '' }}
                                    </td>
                                    <td class="p-3 border-0">
                                        <div class="d-inline-flex align-items-center">

                                            {{-- Always show STD in light blue --}}
                                            @if (!empty($flight->std_title))
                                                <span class="me-2 lightBlueBtn">
                                                    {{ $flight->std_title }}
                                                </span>
                                                {{ $flight->std_time ?? '' }}
                                            @endif

                                            {{-- Actual Departure (ATD) --}}
                                            @if (!empty($flight->departure_title) && $flight->departure_title === 'ATD')
                                                <span class="mx-3 fw-bold {{ $flight->departure_color }}">
                                                    {{ $flight->departure_title }}
                                                </span>
                                                {{ $flight->departure_time ?? '' }}
                                                @if (!empty($flight->departure_delay_title))
                                                    <span class="{{ $flight->departure_delay_color }} ms-2">
                                                        {{ $flight->departure_delay }}
                                                    </span>
                                                @endif
                                            @endif
                                            {{-- Estimated Departure (ETD) --}}
                                            @if (!empty($flight->departure_title) && $flight->departure_title === 'ETD')
                                                <span class="mx-3 fw-bold yellowBtn">
                                                    {{ $flight->departure_title }}
                                                </span>
                                                {{ $flight->departure_time ?? '' }}
                                                @if (!empty($flight->departure_delay_title))
                                                    <span class="{{ $flight->departure_delay_color }} ms-2">
                                                        {{ $flight->departure_delay }}
                                                    </span>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                    <td class="p-3 border-0">
                                        <div class="d-flex align-items-center">
                                            {{ $flight->departureAirport->iata_code }} |
                                            {{ $flight->departureAirport->icao_code }}
                                            {{-- <a class="tag">{{ $flight->departureAirport->iata_code }}</a> --}}
                                        </div>
                                    </td>
                                    <td class="p-3 border-0">
                                        <div class="d-flex align-items-center">
                                            {{ $flight->arrivalAirport->iata_code }} |
                                            {{ $flight->arrivalAirport->icao_code }}
                                            {{-- <a class="tag">{{ $flight->arrivalAirport->iata_code }}</a> --}}
                                        </div>
                                    </td>
                                    <td class="p-3 border-0">
                                        <div class="d-inline-flex align-items-center">

                                            {{-- Always show STA in light blue --}}
                                            @if (!empty($flight->sta_title))
                                                <span class="me-2 lightBlueBtn">
                                                    {{ $flight->sta_title }}
                                                </span>
                                                {{ $flight->sta_time ?? '' }}
                                            @endif

                                            {{-- Actual Arrival (ATA) --}}
                                            @if (!empty($flight->arrival_title) && $flight->arrival_title === 'ATA')
                                                <span class="mx-3 fw-bold {{ $flight->arrival_color }}">
                                                    {{ $flight->arrival_title }}
                                                </span>
                                                {{ $flight->arrival_time ?? '' }}
                                                @if (!empty($flight->arrival_delay_title))
                                                    <span class="{{ $flight->arrival_delay_color }} ms-2">
                                                        {{ $flight->arrival_delay }}
                                                    </span>
                                                @endif
                                            @endif

                                            {{-- Estimated Arrival (ETA) --}}
                                            @if (!empty($flight->arrival_title) && $flight->arrival_title === 'ETA')
                                                <span class="mx-3 fw-bold yellowBtn">
                                                    {{ $flight->arrival_title }}
                                                </span>
                                                {{ $flight->arrival_time ?? '' }}
                                                @if (!empty($flight->arrival_delay_title))
                                                    <span class="{{ $flight->arrival_delay_color }} ms-2">
                                                        {{ $flight->arrival_delay }}
                                                    </span>
                                                @endif
                                            @endif

                                        </div>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No flights scheduled today.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
        <script src="{{ asset('js/leaflet.curve.js') }}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js"></script>
        <script src="https://unpkg.com/leaflet-rotatedmarker/leaflet.rotatedMarker.js"></script>
        <script>
            var countryName = @json($country_name);
            var handlingAirportsData = @json($handlingAirportsWithDestinations); // filtered for this airline
            var airports = @json($allMapAirports); // contains both handling + destination airports

            // Initialize map
            var map = L.map('map').setView([51.1657, 10.4515], 5);

            L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            // Layer groups
            var handlingGroup = L.layerGroup().addTo(map);
            var destinationGroup = L.layerGroup().addTo(map);
            var routeGroup = L.layerGroup().addTo(map);

            // Helper: find airport by IATA
            function findAirportByCode(code) {
                return airports.find(a => a.iata_code === code);
            }

            // Collect all coordinates to auto-fit bounds later
            var allCoords = [];

            // Custom Handling Airport Icon
            const handlingAirportIcon = L.divIcon({
                className: 'handling-airport-icon',
                html: `
        <div class="airport-marker handling">
            <span>✈</span>
        </div>
    `,
                iconSize: [35, 35],
                iconAnchor: [17, 17],
            });
            const pairedAirportIcon = L.divIcon({
                className: 'paired-airport-icon',
                html: `
        <div class="airport-marker paired">
            <span>✈</span>
        </div>
    `,
                iconSize: [35, 35],
                iconAnchor: [17, 17],
            });
            // === Store all route references and markers ===
            const routeMap = {};
            const markerMap = {};
            const controlLayers = {}; // for per-airport controls

            handlingAirportsData.forEach(function(item, index) {
                const from = findAirportByCode(item.airport);
                if (!from || !from.latitude || !from.longitude) return;

                // === Marker for Handling Airport ===
                const fromMarker = L.marker([from.latitude, from.longitude], {
                        icon: handlingAirportIcon
                    })
                    .bindPopup(`
        <strong>${from.name}</strong><br>
        ${from.iata_code} | ${from.icao_code}<br>
        Handling Airport
    `)
                    .addTo(handlingGroup);

                allCoords.push([from.latitude, from.longitude]);
                routeMap[from.iata_code] = [];
                markerMap[from.iata_code] = fromMarker;

                // === Routes and Destinations ===
                if (Array.isArray(item.pairs) && item.pairs.length > 0) {
                    item.pairs.forEach(function(toCode, j) {
                        const to = findAirportByCode(toCode);
                        if (!to || !to.latitude || !to.longitude) return;

                        const toMarker = L.marker([to.latitude, to.longitude], {
                                icon: pairedAirportIcon
                            })
                            .bindPopup(`
                <strong>${to.name}</strong><br>
                ${to.iata_code} | ${to.icao_code}<br>
                Destination Airport
            `)
                            .addTo(destinationGroup);

                        allCoords.push([to.latitude, to.longitude]);

                        // === Smooth Curve Calculation (less overlap) ===
                        const latlng1 = L.latLng(from.latitude, from.longitude);
                        const latlng2 = L.latLng(to.latitude, to.longitude);
                        const midLat = (latlng1.lat + latlng2.lat) / 2;
                        const midLng = (latlng1.lng + latlng2.lng) / 2;
                        const dLat = latlng2.lat - latlng1.lat;
                        const dLng = latlng2.lng - latlng1.lng;
                        const distance = Math.sqrt(dLat * dLat + dLng * dLng);
                        const normX = -dLng / distance;
                        const normY = dLat / distance;

                        // Curvature based on index (reduce overlap)
                        let curvature = 0.25 + (j * 0.05);
                        if ((latlng1.lng + latlng2.lng) / 2 > 0) curvature *= -1;

                        const offsetScale = Math.min(10, distance * 8);
                        const controlLat = midLat + curvature * normY * offsetScale;
                        const controlLng = midLng + curvature * normX * offsetScale;

                        const path = [
                            'M', [latlng1.lat, latlng1.lng],
                            'Q', [controlLat, controlLng],
                            [latlng2.lat, latlng2.lng]
                        ];

                        const curve = L.curve(path, {
                            color: 'red',
                            weight: 0.8,
                            opacity: 1,
                            dashArray: '4, 6'
                        }).addTo(routeGroup);

                        routeMap[from.iata_code].push(curve);
                    });
                }

                // === Hover highlight effect ===
                fromMarker.on('mouseover', function() {
                    (routeMap[from.iata_code] || []).forEach(r => {
                        r.setStyle({
                            weight: 1.5,
                            color: 'red',
                            opacity: 1,
                            dashArray: null
                        });
                    });
                });
                fromMarker.on('mouseout', function() {
                    (routeMap[from.iata_code] || []).forEach(r => {
                        r.setStyle({
                            weight: 0.8,
                            color: 'red',
                            opacity: 1,
                            dashArray: '4, 6'
                        });
                    });
                });

                // === Create LayerGroup for per-airport toggle ===
                const airportGroup = L.layerGroup([
                    fromMarker,
                    ...(routeMap[from.iata_code] || [])
                ]).addTo(map); // ✅ checked by default

                const airportLabel = ` ${from.iata_code}`;
                controlLayers[airportLabel] = airportGroup;
            });

            // === Fit map bounds ===
            if (allCoords.length > 0) {
                map.fitBounds(L.latLngBounds(allCoords), {
                    padding: [50, 50]
                });
            }

            // === Combine existing controls and per-airport controls ===
            const baseLayers = null;
            const overlays = {
                "Handling Airports": handlingGroup,
                "Destinations": destinationGroup,
                "Routes": routeGroup,
                ...controlLayers // append all handling airport controls
            };

            // === Add Control with all layers checked ===
            L.control.layers(baseLayers, overlays, {
                collapsed: false
            }).addTo(map);


            document.addEventListener("DOMContentLoaded", function() {
                $(document).on('click', '.airport-tab', function() {
                    var airportId = $(this).data('airport-id');
                    var airlineId = $(this).data('airline-id');

                    $('.airport-tab').removeClass('active');
                    $(this).addClass('active');

                    $.ajax({
                        url: "{{ route('admin.fetch-sla-by-airport') }}",
                        method: "POST",
                        data: {
                            airport_id: airportId,
                            airline_id: airlineId,
                            _token: "{{ csrf_token() }}"
                        },
                        beforeSend: function() {
                            $('#sla-content').html(
                                '<div class="text-center mt-5 text-muted">Loading...</div>');
                        },
                        success: function(response) {
                            $('#sla-content').html(response.html);
                        },
                        error: function(xhr) {
                            console.log(xhr.responseText);
                        }
                    });
                });

                function equalizeHeights() {
                    const boxes = document.querySelectorAll('.equal-height .content-box');
                    let max = 0;

                    boxes.forEach(b => {
                        b.style.height = 'auto';
                        max = Math.max(max, b.offsetHeight);
                    });

                    boxes.forEach(b => b.style.height = max + 'px');
                }

                // Delay equalization slightly and show section only after equal heights are set
                window.addEventListener('load', () => {
                    requestAnimationFrame(() => {
                        equalizeHeights();
                        document.querySelector('.equal-height')?.classList.add('ready');
                    });
                });

                window.addEventListener('resize', () => {
                    clearTimeout(window._resizeTimer);
                    window._resizeTimer = setTimeout(equalizeHeights, 150);
                });

                // After AJAX SLA content loads
                $(document).ajaxComplete(equalizeHeights);

                // Handle "View all fleet" click
                const fleetViewAll = document.querySelector(".view-all-fleet");
                if (fleetViewAll) {
                    fleetViewAll.addEventListener("click", function() {
                        const triggerEl = document.querySelector(
                            'a[data-bs-toggle="tab"][href="#airlineFleet"]');
                        if (triggerEl) {
                            new bootstrap.Tab(triggerEl).show();
                            document.querySelector("#airlineFleet")?.scrollIntoView({
                                behavior: "smooth"
                            });
                        }
                    });
                }

                // Handle "Go to type" clicks
                document.querySelectorAll(".go-to-type").forEach(function(el) {
                    el.addEventListener("click", function() {
                        const targetId = el.getAttribute("data-target");
                        const fleetTabTrigger = document.querySelector(
                            'a[data-bs-toggle="tab"][href="#airlineFleet"]');
                        if (fleetTabTrigger) {
                            new bootstrap.Tab(fleetTabTrigger).show();
                            setTimeout(() => {
                                document.querySelector(targetId)?.scrollIntoView({
                                    behavior: "smooth",
                                    block: "start"
                                });
                            }, 300);
                        }
                    });
                });

                // Handle "View all upcoming" click
                const upcomingViewAll = document.querySelector(".view-all-upcoming");
                if (upcomingViewAll) {
                    upcomingViewAll.addEventListener("click", function() {
                        const upcomingTabTrigger = document.querySelector(
                            'a[data-bs-toggle="tab"][href="#Upcoming"]');
                        if (upcomingTabTrigger) {
                            new bootstrap.Tab(upcomingTabTrigger).show();
                            setTimeout(() => {
                                document.querySelector("#Upcoming")?.scrollIntoView({
                                    behavior: "smooth",
                                    block: "start"
                                });
                            }, 300);
                        }
                    });
                }
            });
        </script>
    @endpush
</x-default-layout>
