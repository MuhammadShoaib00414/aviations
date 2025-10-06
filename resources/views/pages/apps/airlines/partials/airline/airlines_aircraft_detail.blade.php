 <x-default-layout>
     @section('title')
         Aircraft Detail View
     @endsection
     <style>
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
     </style>
     <div class=" d-flex align-items-start">
         <div aria-label="Breadcrumb" class="steps rounded">
             <ul class="d-flex mb-0 list-style-none ps-0">
                 <li><a href="#">Admin</a></li>
                 <li><a href="#" class="secondStep">Aircraft Detail</a></li>
             </ul>
         </div>
     </div>
     <div class="data-header bg-secondary bg-opacity-25 p-3 mt-4 rounded-3">
         <div class="container-md">
             <div class="row">
                 <div class="d-flex align-items-center">
                     @php
                         $image_path = $aircraft->airline->picture
                             ? asset('storage/airline_img/' . $aircraft->airline->picture)
                             : asset('storage/airline_img/no_logo.png');
                     @endphp
                     <a> <img src="{{ $image_path }}" alt="{{ $aircraft->airline->iata }}" class="mw-100px w-100"
                             loading="lazy">
                     </a>
                     <h3 class="text-title ms-3 me-3 mb-0">{{ $aircraft->name }} Aircraft History</h3>
                 </div>
             </div>
             <div class="row">
                 <div class="col-12 col-md-4 my-4 first">
                     <div class="d-flex align-items-center data-point">
                         <div
                             class="d-flex justify-content-center align-items-center px-4 py-6 bg-secondary rounded-3 me-4">
                             <i class="fa-solid fa-plane-up" style="color: #4b5675 !important"></i>
                         </div>
                         <div class="d-flex align-content-center flex-column">
                             <span class="text-muted mb-0 d-block order-2">Aircraft Type</span>

                             <span class="fw-semibold mb-0 d-block order-1">{{ $aircraft->aircraft_type->name ?? '-' }}
                             </span>

                         </div>
                     </div>
                 </div>
                 <div class="col-12 col-md-4 my-4">
                     <div class="d-flex align-items-center data-point">
                         <div
                             class="d-flex justify-content-center align-items-center px-4 py-6 bg-secondary rounded-3 me-4">
                             <i class="fa-solid fa-plane-departure" style="color: #4b5675 !important"></i>
                         </div>
                         <div class="d-flex align-content-center flex-column">
                             <span class="text-muted mb-0 d-block order-2">Operator</span>

                             <a href="/data/airline/ACA" title="Air Canada"> <span
                                     class="fw-semibold mb-0 d-block order-1">{{ $aircraft->airline->name ?? '-' }}
                                 </span>
                             </a>
                         </div>
                     </div>
                 </div>
                 <div class="col-12 col-md-4 my-4">
                     <div class="d-flex align-items-center data-point">
                         <div
                             class="d-flex justify-content-center align-items-center px-4 py-6 bg-secondary rounded-3 me-4">
                             <i class="fa-solid fa-hashtag" style="color: #4b5675 !important"></i>
                         </div>
                         <div class="d-flex align-content-center flex-column">
                             <span class="text-muted mb-0 d-block order-2">HEX Code</span>

                             <span class="fw-semibold mb-0 d-block order-1">{{ $aircraft->hex_code ?? '-' }}
                             </span>

                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
     @if ($limitedFlights->count() > 0)
         <div class="row mt-4">
             <div class="col">
                 <div class="d-flex align-items-center mb-2">
                     <h2 id="Live" class="text-subtitle-2 flex-fill mb-0 ms-6">Live Flights</h2>
                 </div>
                 <div class="rounded-4 border border-dark border-opacity-25 table-responsive mb-5">
                     <table class="table table-hover align-middle text-nowrap border-0 mb-0">
                         <thead>
                             <tr>
                                 <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                     style="width: 12%" scope="col">Date</th>
                                 <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                     scope="col">
                                     Flight</th>
                                 <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                     style="width: 22%" scope="col">Departing</th>
                                 <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                     style="width: 16%" scope="col">From</th>
                                 <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                     style="width: 16%" scope="col">To</th>
                                 <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                     style="width: 22%" scope="col">Arriving</th>
                             </tr>
                         </thead>
                         <tbody>
                             @forelse($limitedFlights as $flight)
                                 <tr class=" border-bottom border-dark border-opacity-25">
                                     <td class="p-3 border-0">
                                         {{ $flight->scheduled_departure_time ? \Carbon\Carbon::parse($flight->scheduled_departure_time)->format('d M Y') : '' }}
                                     </td>


                                     <td class="p-3 border-0">
                                         <a href="{{ url('/data/flight/' . $flight->flight_info) }}">
                                             {{ $flight->flight_info }}
                                         </a>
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
                                                         ({{ $flight->departure_delay_title }}
                                                         {{ $flight->departure_delay }})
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
                                                         ({{ $flight->departure_delay_title }}
                                                         {{ $flight->departure_delay }})
                                                     </span>
                                                 @endif
                                             @endif

                                         </div>
                                     </td>


                                     <td class="p-3 border-0">
                                         <div class="d-flex align-items-center">
                                             {{ $flight->departureAirport->city }}
                                             <a class="tag">{{ $flight->departureAirport->iata_code }}</a>
                                         </div>
                                     </td>
                                     <td class="p-3 border-0">
                                         <div class="d-flex align-items-center">
                                             {{ $flight->arrivalAirport->city }}
                                             <a class="tag">{{ $flight->arrivalAirport->iata_code }}</a>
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
                                                         ({{ $flight->arrival_delay_title }}
                                                         {{ $flight->arrival_delay }})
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
                                                         ({{ $flight->arrival_delay_title }}
                                                         {{ $flight->arrival_delay }})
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
     @endif
     @if ($upcomingFlights->count() > 0)
         <div class="row mt-4">
             <div class="col">
                 <div class="d-flex align-items-center mb-2">
                     <h2 id="upcoming" class="text-subtitle-2 flex-fill mb-0 ms-6">Upcoming Flights</h2>
                 </div>
                 <div class="rounded-4 border border-dark border-opacity-25 table-responsive mb-5">
                     <table class="table table-hover align-middle text-nowrap border-0 mb-0">
                         <thead>
                             <tr>
                                 <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                     style="width: 12%" scope="col">Date</th>
                                 <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                     scope="col">
                                     Flight</th>
                                 <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                     style="width: 22%" scope="col">Departing</th>
                                 <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                     style="width: 16%" scope="col">From</th>
                                 <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                     style="width: 16%" scope="col">To</th>
                                 <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                     style="width: 22%" scope="col">Arriving</th>
                             </tr>
                         </thead>
                         <tbody>
                             @forelse($upcomingFlights as $flight)
                                 <tr class=" border-bottom border-dark border-opacity-25">
                                     <td class="p-3 border-0">
                                         {{ $flight->scheduled_departure_time ? \Carbon\Carbon::parse($flight->scheduled_departure_time)->format('d M Y') : '' }}
                                     </td>


                                     <td class="p-3 border-0">
                                         <a href="{{ url('/data/flight/' . $flight->flight_info) }}">
                                             {{ $flight->flight_info }}
                                         </a>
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
                                                         ({{ $flight->departure_delay_title }}
                                                         {{ $flight->departure_delay }})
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
                                                         ({{ $flight->departure_delay_title }}
                                                         {{ $flight->departure_delay }})
                                                     </span>
                                                 @endif
                                             @endif

                                         </div>
                                     </td>


                                     <td class="p-3 border-0">
                                         <div class="d-flex align-items-center">
                                             {{ $flight->departureAirport->city }}
                                             <a class="tag">{{ $flight->departureAirport->iata_code }}</a>
                                         </div>
                                     </td>
                                     <td class="p-3 border-0">
                                         <div class="d-flex align-items-center">
                                             {{ $flight->arrivalAirport->city }}
                                             <a class="tag">{{ $flight->arrivalAirport->iata_code }}</a>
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
                                                         ({{ $flight->arrival_delay_title }}
                                                         {{ $flight->arrival_delay }})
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
                                                         ({{ $flight->arrival_delay_title }}
                                                         {{ $flight->arrival_delay }})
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
     @endif
     @if ($pastFlights->count() > 0)
         <div class="row mt-4">
             <div class="col">
                 <div class="d-flex align-items-center mb-2">
                     <h2 id="Past" class="text-subtitle-2 flex-fill mb-0 ms-6">Past Flights</h2>
                 </div>
                 <div class="rounded-4 border border-dark border-opacity-25 table-responsive mb-5">
                     <table class="table table-hover align-middle text-nowrap border-0 mb-0">
                         <thead>
                             <tr>
                                 <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                     style="width: 12%" scope="col">Date</th>
                                 <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                     scope="col">
                                     Flight</th>
                                 <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                     style="width: 22%" scope="col">Departing</th>
                                 <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                     style="width: 16%" scope="col">From</th>
                                 <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                     style="width: 16%" scope="col">To</th>
                                 <th class="p-3 border-bottom border-dark border-opacity-25 bg-secondary bg-opacity-75"
                                     style="width: 22%" scope="col">Arriving</th>
                             </tr>
                         </thead>
                         <tbody>
                             @forelse($pastFlights as $flight)
                                 <tr class=" border-bottom border-dark border-opacity-25">
                                     <td class="p-3 border-0">
                                         {{ $flight->scheduled_departure_time ? \Carbon\Carbon::parse($flight->scheduled_departure_time)->format('d M Y') : '' }}
                                     </td>


                                     <td class="p-3 border-0">
                                         <a href="{{ url('/data/flight/' . $flight->flight_info) }}">
                                             {{ $flight->flight_info }}
                                         </a>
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
                                                         ({{ $flight->departure_delay_title }}
                                                         {{ $flight->departure_delay }})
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
                                                         ({{ $flight->departure_delay_title }}
                                                         {{ $flight->departure_delay }})
                                                     </span>
                                                 @endif
                                             @endif

                                         </div>
                                     </td>


                                     <td class="p-3 border-0">
                                         <div class="d-flex align-items-center">
                                             {{ $flight->departureAirport->city }}
                                             <a class="tag">{{ $flight->departureAirport->iata_code }}</a>
                                         </div>
                                     </td>
                                     <td class="p-3 border-0">
                                         <div class="d-flex align-items-center">
                                             {{ $flight->arrivalAirport->city }}
                                             <a class="tag">{{ $flight->arrivalAirport->iata_code }}</a>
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
                                                         ({{ $flight->arrival_delay_title }}
                                                         {{ $flight->arrival_delay }})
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
                                                         ({{ $flight->arrival_delay_title }}
                                                         {{ $flight->arrival_delay }})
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
     @endif
     @push('scripts')
     @endpush
 </x-default-layout>
