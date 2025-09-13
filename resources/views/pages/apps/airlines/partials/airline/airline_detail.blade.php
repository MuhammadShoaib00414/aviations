<x-default-layout>
    @section('title')
        Airline Details
    @endsection
    <style>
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
                            {{-- <img src="{{ $image_path }}" alt="{{ $airline->iata }}"
                                style="width: 100%; max-width: 60px" loading="lazy"> --}}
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
                        <ul class="nav nav-tabs nav-line-tabs ps-3" role="tablist">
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
                                    tabindex="-1">Upcoming Flights
                                    <span class="underline"></span>
                                </a>
                            </li>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-content">
            <div class="tab-pane fade show active" id="General" role="tabpanel" aria-labelledby="flightsTab-tab">
                <div class="row mt-4">
                    <div class="d-none d-lg-block col-lg-9">

                    </div>
                    <div class="col-12 col-lg-3">
                        <div class="pane flex rounded-4 p-4 border border-dark border-opacity-25">
                            <div class="row text-center">
                                <div class="col-3 col-lg-12 mb-lg-3 d-flex align-items-center justify-content-center">
                                    <img src="{{ $image_path }}" alt="{{ $airline->iata }}"
                                        style="width: 100%; max-width: 128px" loading="lazy">
                                </div>
                                <div class="col-3 col-lg-4 d-flex flex-column justify-content-center">
                                    <span class="text-muted mb-0 d-block order-2">IATA</span>
                                    <span class="fw-semibold mb-0 d-block order-1">{{ $airline->iata }}</span>
                                </div>
                                <div
                                    class="col-3 col-lg-4 d-flex flex-column justify-content-center border-start border-end">
                                    <span class="text-muted mb-0 d-block order-2">ICAO</span>
                                    <span class="fw-semibold mb-0 d-block order-1">{{ $airline->icao }}</span>
                                </div>
                                <div class="col-3 col-lg-4 d-flex flex-column justify-content-center">
                                    <span class="text-muted mb-0 d-block order-2 text-uppercase">Prefix</span>
                                    <span class="fw-semibold mb-0 d-block order-1">{{ $airline->iata }}</span>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col">
                                    <div class="d-flex item border-top-0">
                                        <div
                                            class="d-flex justify-content-center align-items-center p-4 bg-secondary rounded-3 me-4">
                                            <i class="fa-plane-up fa-solid" style="color: #4b5675 !important"></i>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <span class="text-muted mb-0 d-block order-2">Fleet Size</span>
                                            <span class="fw-semibold mb-0 d-block order-1">60</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col">
                                    <div class="d-flex item">
                                        <div
                                            class="d-flex justify-content-center align-items-center p-4 bg-secondary rounded-3 me-4">
                                            <i class="fa-globe-americas fa-solid" style="color: #4b5675 !important"></i>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <span class="text-muted mb-0 d-block order-2">Destinations</span>
                                            <span class="fw-semibold mb-0 d-block order-1">104</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3 mb-3">
                                <div class="col">
                                    <div class="d-flex item">
                                        <div
                                            class="d-flex justify-content-center align-items-center p-4 bg-secondary rounded-3 me-4">
                                            <i class="fa-radio fa-solid" style="color: #4b5675 !important"></i>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <span class="text-muted mb-0 d-block order-2">Callsign</span>
                                            <span
                                                class="fw-semibold mb-0 d-block order-1">{{ $airline->callsign }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @php
                                $wikiUrl = 'https://en.wikipedia.org/wiki/' . str_replace(' ', '_', $airline->name);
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
                            </div>

                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="row">
                        <div class="col-12 col-lg-6">
                            <div class="d-flex align-items-center mb-2">
                                <h2 id="fleet" class="text-subtitle-2 flex-fill mb-0">Fleet</h2>
                                <a href="{{ url('/admin/airlines/fleet/' . $airline->id) }}"
                                    title="View the entire fleet">View all</a>
                            </div>
                            <div class="rounded-4 border border-dark border-opacity-25 table-responsive text-nowrap">
                                <table class="table align-middle mb-0 border-0">
                                    <tbody>
                                        @forelse($aircraft_types as $type)
                                            <tr class="border-bootom border border-dark border-opacity-25">
                                                <td style="width: 90%" class="border-0">
                                                    <a href="{{ url('/admin/airlines/fleet/' . $airline->id . '#' . $type->name) }}"
                                                        class="d-flex align-items-center">
                                                        <span class="d-inline-flex me-2">
                                                            <svg height="40" viewBox="0 0 40 40" width="40"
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
                                                <td class="text-end border-0">{{ $type->count ?? 0 }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="2" class="text-center">No aircraft types found for
                                                    this airline.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-6 mt-4 mt-lg-0 d-flex flex-column">
                        <h2 id="gallery" class="text-subtitle-2 mb-2">Gallery</h2>
                        {{-- <div class="d-flex flex-row flex-grow-1">
                            <div class="d-flex flex-grow me-2 w-75">
                                <div class="d-flex flex-grow-1">
                                    <a href="/photos/view/7304444:PhotoEntry:5333273" class="photo">
                                        <img src="https://photo-serve.planefinder.net/remote/lh3.googleusercontent.com/8OzqxYv7EGoC6dHLe7NIMwGE7FRJ7SORQ8NBHbzN-GjNJ-PuRiu35c4LbUdlsiWBous4x43_eqd2c3B4PAlldRa02iRxoy8LEhFD"
                                            alt="">
                                        <span class="attribution text-x-small">
                                            © Noah Fleshman
                                        </span>
                                    </a>
                                </div>
                            </div>
                            <div class="d-flex flex-column w-25">
                                <div class="d-flex flex-grow-1 ">
                                    <a href="/photos/view/7304444:PhotoEntry:5320880" class="photo">
                                        <img src="https://photo-serve.planefinder.net/remote/lh3.googleusercontent.com/NylxLiM2hb2KwmTdqKjmz8QYvCjI9_T2VHEky9wVK0xjI4R1R-HdzazjaDo1YqrLMYguks4RO80J2Tqe7kpnZ6m-IVyZIaP_unU"
                                            alt="">
                                        <span class="attribution text-x-small">
                                            © King F Hui
                                        </span>
                                    </a>
                                </div>
                                <div class="d-flex flex-grow-1 mt-2">
                                    <a href="/photos/view/7304444:PhotoEntry:5312201" class="photo">
                                        <img src="https://photo-serve.planefinder.net/remote/lh3.googleusercontent.com/Ia1CuolJtq7J8sJU_8z54_AgoNIQsfYxyvHTbwVAnU99IrL8gIWRtY-0EBk09kjmYfaYsxnfjM05jqP1-BtcS9UzNqIdaZCBXYIX"
                                            alt="">
                                        <span class="attribution text-x-small">
                                            © Jeff Griffiths
                                        </span>
                                    </a>
                                </div>
                                <div class="d-flex flex-grow-1 mt-2">
                                    <a href="/photos/view/7304444:PhotoEntry:5311930" class="photo">
                                        <img src="https://photo-serve.planefinder.net/remote/lh3.googleusercontent.com/6gZv-ilDsBRZehaIsBe4yIxHCzQ7I12NTmqzCjPwk-eQKvIZjM7OglRnqefDiHE1EcuucAA7TeAG3j65fVvuirrnuFVcYuP8W1HI"
                                            alt="">
                                        <span class="attribution text-x-small">
                                            © Jeff Griffiths
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col">
                        <a id="flight-timeline"></a>

                        <h2 class="text-subtitle-2 mb-3">Upcoming Flights</h2>
                        <div class="table-prominent table-responsive mb-5">
                            <table class="table table-hover align-middle text-nowrap">
                                <thead>
                                    <tr>
                                        <th style="width: 12%" scope="col">Date</th>
                                        <th style="width: 12%" scope="col">Departing</th>
                                        <th style="width: 20%" scope="col">From</th>
                                        <th style="width: 20%" scope="col">To</th>
                                        <th style="width: 12%" scope="col">Arriving</th>
                                        <th scope="col">
                                            Flight
                                        </th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>13 Sep 2025</td>
                                        <td><span class="dot ontime"></span>
                                            <div class="d-inline-flex align-items-center">
                                                12:10
                                                <span class="tag" data-bs-toggle="tooltip" data-bs-offset="0,8"
                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                    title="+02:00 GMT">CEST</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="d-inline-flex me-2"><img
                                                        src="https://planefinder.net/build/assets/IT-CjUy6mfv.svg"
                                                        alt="Italy" style="width: 20px;" loading="lazy"
                                                        onerror="this.onerror=null; this.src='/img/ui/no-airline-icon.svg'">
                                                </span>
                                                Venice <a href="/data/airport/VCE" class="tag"
                                                    data-bs-toggle="tooltip" data-bs-offset="0,8"
                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                    title="Venezia Tessera, Venice, Italy">VCE</a>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="d-inline-flex me-2"><img
                                                        src="https://planefinder.net/build/assets/IE-cZIjjgpn.svg"
                                                        alt="Ireland" style="width: 20px;" loading="lazy"
                                                        onerror="this.onerror=null; this.src='/img/ui/no-airline-icon.svg'">
                                                </span>
                                                Dublin <a href="/data/airport/DUB" class="tag"
                                                    data-bs-toggle="tooltip" data-bs-offset="0,8"
                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                    title="Dublin, Dublin, Ireland">DUB</a>
                                            </div>
                                        </td>
                                        <td><span class="dot ontime"></span>
                                            <div class="d-inline-flex align-items-center">
                                                14:05
                                                <span class="tag" data-bs-toggle="tooltip" data-bs-offset="0,8"
                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                    title="+01:00 GMT">IST</span>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="/data/flight/EI423">EI423</a>
                                        </td>
                                        <td class="text-end"><a href="/flight/number/EI423" aria-disabled="true"
                                                class="btn btn-secondary no-hover disabled"><span
                                                    data-nosnippet="">Play</span></a></td>
                                    </tr>
                                    <tr>
                                        <td>13 Sep 2025</td>
                                        <td><span class="dot ontime"></span>
                                            <div class="d-inline-flex align-items-center">
                                                11:10
                                                <span class="tag" data-bs-toggle="tooltip" data-bs-offset="0,8"
                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                    title="+01:00 GMT">IST</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="d-inline-flex me-2"><img
                                                        src="https://planefinder.net/build/assets/IE-cZIjjgpn.svg"
                                                        alt="Ireland" style="width: 20px;" loading="lazy"
                                                        onerror="this.onerror=null; this.src='/img/ui/no-airline-icon.svg'">
                                                </span>
                                                Dublin <a href="/data/airport/DUB" class="tag"
                                                    data-bs-toggle="tooltip" data-bs-offset="0,8"
                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                    title="Dublin, Dublin, Ireland">DUB</a>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="d-inline-flex me-2"><img
                                                        src="https://planefinder.net/build/assets/GB-BOcnfGYw.svg"
                                                        alt="United Kingdom" style="width: 20px;" loading="lazy"
                                                        onerror="this.onerror=null; this.src='/img/ui/no-airline-icon.svg'">
                                                </span>
                                                Exeter <a href="/data/airport/EXT" class="tag"
                                                    data-bs-toggle="tooltip" data-bs-offset="0,8"
                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                    title="Exeter, Exeter, United Kingdom">EXT</a>
                                            </div>
                                        </td>
                                        <td><span class="dot ontime"></span>
                                            <div class="d-inline-flex align-items-center">
                                                12:35
                                                <span class="tag" data-bs-toggle="tooltip" data-bs-offset="0,8"
                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                    title="+01:00 GMT">BST</span>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="/data/flight/EI3330">EI3330</a>
                                        </td>
                                        <td class="text-end"><a href="/flight/number/EI3330" aria-disabled="true"
                                                class="btn btn-secondary no-hover disabled"><span
                                                    data-nosnippet="">Play</span></a></td>
                                    </tr>
                                    <tr>
                                        <td>13 Sep 2025</td>
                                        <td><span class="dot ontime"></span>
                                            <div class="d-inline-flex align-items-center">
                                                11:15
                                                <span class="tag" data-bs-toggle="tooltip" data-bs-offset="0,8"
                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                    title="+01:00 GMT">WEST</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="d-inline-flex me-2"><img
                                                        src="https://planefinder.net/build/assets/ES-DtfKbMTt.svg"
                                                        alt="Spain" style="width: 20px;" loading="lazy"
                                                        onerror="this.onerror=null; this.src='/img/ui/no-airline-icon.svg'">
                                                </span>
                                                Lanzarote <a href="/data/airport/ACE" class="tag"
                                                    data-bs-toggle="tooltip" data-bs-offset="0,8"
                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                    title="Arrecife, Lanzarote, Spain">ACE</a>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="d-inline-flex me-2"><img
                                                        src="https://planefinder.net/build/assets/IE-cZIjjgpn.svg"
                                                        alt="Ireland" style="width: 20px;" loading="lazy"
                                                        onerror="this.onerror=null; this.src='/img/ui/no-airline-icon.svg'">
                                                </span>
                                                Cork <a href="/data/airport/ORK" class="tag"
                                                    data-bs-toggle="tooltip" data-bs-offset="0,8"
                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                    title="Cork, Cork, Ireland">ORK</a>
                                            </div>
                                        </td>
                                        <td><span class="dot ontime"></span>
                                            <div class="d-inline-flex align-items-center">
                                                15:00
                                                <span class="tag" data-bs-toggle="tooltip" data-bs-offset="0,8"
                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                    title="+01:00 GMT">IST</span>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="/data/flight/EI877">EI877</a>
                                        </td>
                                        <td class="text-end"><a href="/flight/number/EI877" aria-disabled="true"
                                                class="btn btn-secondary no-hover disabled"><span
                                                    data-nosnippet="">Play</span></a></td>
                                    </tr>
                                    <tr>
                                        <td>13 Sep 2025</td>
                                        <td><span class="dot ontime"></span>
                                            <div class="d-inline-flex align-items-center">
                                                11:15
                                                <span class="tag" data-bs-toggle="tooltip" data-bs-offset="0,8"
                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                    title="+01:00 GMT">BST</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="d-inline-flex me-2"><img
                                                        src="https://planefinder.net/build/assets/GB-BOcnfGYw.svg"
                                                        alt="United Kingdom" style="width: 20px;" loading="lazy"
                                                        onerror="this.onerror=null; this.src='/img/ui/no-airline-icon.svg'">
                                                </span>
                                                Liverpool <a href="/data/airport/LPL" class="tag"
                                                    data-bs-toggle="tooltip" data-bs-offset="0,8"
                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                    title="Liverpool, Liverpool, United Kingdom">LPL</a>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="d-inline-flex me-2"><img
                                                        src="https://planefinder.net/build/assets/IE-cZIjjgpn.svg"
                                                        alt="Ireland" style="width: 20px;" loading="lazy"
                                                        onerror="this.onerror=null; this.src='/img/ui/no-airline-icon.svg'">
                                                </span>
                                                Dublin <a href="/data/airport/DUB" class="tag"
                                                    data-bs-toggle="tooltip" data-bs-offset="0,8"
                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                    title="Dublin, Dublin, Ireland">DUB</a>
                                            </div>
                                        </td>
                                        <td><span class="dot ontime"></span>
                                            <div class="d-inline-flex align-items-center">
                                                12:20
                                                <span class="tag" data-bs-toggle="tooltip" data-bs-offset="0,8"
                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                    title="+01:00 GMT">IST</span>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="/data/flight/EI3193">EI3193</a>
                                        </td>
                                        <td class="text-end"><a href="/flight/number/EI3193" aria-disabled="true"
                                                class="btn btn-secondary no-hover disabled"><span
                                                    data-nosnippet="">Play</span></a></td>
                                    </tr>
                                    <tr>
                                        <td>13 Sep 2025</td>
                                        <td><span class="dot ontime"></span>
                                            <div class="d-inline-flex align-items-center">
                                                11:15
                                                <span class="tag" data-bs-toggle="tooltip" data-bs-offset="0,8"
                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                    title="+01:00 GMT">IST</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="d-inline-flex me-2"><img
                                                        src="https://planefinder.net/build/assets/IE-cZIjjgpn.svg"
                                                        alt="Ireland" style="width: 20px;" loading="lazy"
                                                        onerror="this.onerror=null; this.src='/img/ui/no-airline-icon.svg'">
                                                </span>
                                                Dublin <a href="/data/airport/DUB" class="tag"
                                                    data-bs-toggle="tooltip" data-bs-offset="0,8"
                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                    title="Dublin, Dublin, Ireland">DUB</a>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="d-inline-flex me-2"><img
                                                        src="https://planefinder.net/build/assets/GB-BOcnfGYw.svg"
                                                        alt="United Kingdom" style="width: 20px;" loading="lazy"
                                                        onerror="this.onerror=null; this.src='/img/ui/no-airline-icon.svg'">
                                                </span>
                                                London <a href="/data/airport/LHR" class="tag"
                                                    data-bs-toggle="tooltip" data-bs-offset="0,8"
                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                    title="Heathrow, London, United Kingdom">LHR</a>
                                            </div>
                                        </td>
                                        <td><span class="dot ontime"></span>
                                            <div class="d-inline-flex align-items-center">
                                                12:40
                                                <span class="tag" data-bs-toggle="tooltip" data-bs-offset="0,8"
                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                    title="+01:00 GMT">BST</span>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="/data/flight/EI162">EI162</a>
                                        </td>
                                        <td class="text-end"><a href="/flight/number/EI162" aria-disabled="true"
                                                class="btn btn-secondary no-hover disabled"><span
                                                    data-nosnippet="">Play</span></a></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="airlineFleet" role="tabpanel" aria-labelledby="flightsTab-tab">
                Fleet
            </div>
            <div class="tab-pane fade" id="Upcoming" role="tabpanel" aria-labelledby="flightsTab-tab">
                upcomng
            </div>
        </div>
    </main>
</x-default-layout>
