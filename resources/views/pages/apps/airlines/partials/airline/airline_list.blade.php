 <div class="row mt-7">
     <div class="col">
         <h2 class="text-subtitle-1">
             {{ $letter ? $letter : 'All Airlines' }}
         </h2>
     </div>
 </div>
 <div class="row">
     @forelse ($airlines as $airline)
         @php
             $image_path = $airline->picture
                 ? asset('storage/airline_img/' . $airline->picture)
                 : asset('storage/airline_img/no_logo.png');
         @endphp
         <div class="col-12 col-md-6 col-lg-4 mt-6 mb-3">
            <a title="{{ $airline->name }}" href="{{ url('/admin/airlines/detail/' . $airline->id) }}" target="_blank"
                 class="index-link d-flex align-items-center text-dark p-3 shadow-sm rounded h-100">
                 <img src="{{ $image_path }}" class="me-8 ms-5 mw-85px w-100"
                     alt="{{ $airline->icao ?? $airline->name }}" loading="lazy">
                 <div class="d-flex flex-column justify-items-center">
                     <p class="mb-1 fw-semibold">{{ $airline->name }}</p>
                     <p class="mb-0 text-small">
                         {{ $airline->iata }} -
                         {{ $airline->icao }}
                         @if (!empty($airline->iata_form))
                             - {{ $airline->iata_form }}
                         @endif

                     </p>
                 </div>
             </a>
         </div>
     @empty
         <div class="col mt-6">
             <p>No airlines found {{ $letter ? 'for "' . $letter . '"' : '' }}</p>
         </div>
     @endforelse
 </div>
