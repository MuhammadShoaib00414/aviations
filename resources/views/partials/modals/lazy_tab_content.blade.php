@if($tabType === 'prl')
    {{-- PRL --}}
    @forelse($filteredMessages as $message)
        <div class="popupYellowBody mt-2 prl-body p-3 mb-2">
            {!! nl2br($message['message']) !!}
            @if ($message['merge_message'])
                <hr>
                Source: {{ $message['merge_message']['source'] }}<br>
                Received: {{ $message['merge_message']['received_datetime'] }}<br>
                Updated: {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
            @endif
            <hr>
            Source: {{ $message['source'] }}<br>
            Received: {{ $message['received_datetime'] }}<br>
            Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
        </div>
    @empty
        <div class="mt-2 prl-body p-3 mb-2">No PRL data available</div>
    @endforelse
    

@elseif($tabType === 'pnl')
    {{-- PNL --}}
    @forelse($filteredMessages as $message)
        <div class="popupYellowBody mt-2  p-3 mb-2">
            {!! nl2br($message['message']) !!}
            @if ($message['merge_message'])
                <hr>
                Source: {{ $message['merge_message']['source'] }}<br>
                Received: {{ $message['merge_message']['received_datetime'] }}<br>
                Updated: {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
            @endif
            <hr>
            Source: {{ $message['source'] }}<br>
            Received: {{ $message['received_datetime'] }}<br>
            Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
        </div>
    @empty
        <div class="mt-2 pnl-body p-3 mb-2" style="background: white">No PNL data available</div>
    @endforelse

@elseif($tabType === 'mvt')
    {{-- MVT --}}
    @if(count($filteredMessages) > 0)
        <div class="row mt-3">
            <div class="col">
                <div class="upperHead d-flex">
                    <div class="square1 mt-1"></div> &nbsp;- Departure
                </div>
                <div id="departure-msg">
                    @forelse($filteredMessages->where('is_arrival',0) as $message)
                        <div class="departureBody p-3 mb-2">
                            {!! nl2br($message['message']) !!}
                            @if ($message['merge_message'])
                                <hr>
                                Source: {{ $message['merge_message']['source'] }}<br>
                                Received: {{ $message['merge_message']['received_datetime'] }}<br>
                                Updated: {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                            @endif
                            <hr>
                            Source: {{ $message['source'] }}<br>
                            Received: {{ $message['received_datetime'] }}<br>
                            Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
                        </div>
                    @empty
                    @endforelse
                </div>
            </div>
            <div class="col">
                <div class="upperHead d-flex">
                    <div class="square2 mt-1"></div>&nbsp; - Arrival
                </div>
                <div id="arrival-msg">
                    @forelse($filteredMessages->where('is_arrival',1) as $message)
                        <div class="arrivalBody p-3 mb-2">
                            {!! nl2br($message['message']) !!}
                            @if ($message['merge_message'])
                                <hr>
                                Source: {{ $message['merge_message']['source'] }}<br>
                                Received: {{ $message['merge_message']['received_datetime'] }}<br>
                                Updated: {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
                            @endif
                            <hr>
                            Source: {{ $message['source'] }}<br>
                            Received: {{ $message['received_datetime'] }}<br>
                            Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
                        </div>
                    @empty
                    @endforelse
                </div>
            </div>
        </div>
    @else
        <div class="mt-2 mvt-body p-3 mb-2">No MVT data available</div>
    @endif

@elseif($tabType === 'ldm')
    {{-- LDM --}}
    @forelse($filteredMessages as $message)
        <div class="popupYellowBody mt-2 ldm-body p-3 mb-2">
            {!! nl2br($message['message']) !!}
            @if ($message['merge_message'])
                <hr>
                Source: {{ $message['merge_message']['source'] }}<br>
                Received: {{ $message['merge_message']['received_datetime'] }}<br>
                Updated: {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
            @endif
            <hr>
            Source: {{ $message['source'] }}<br>
            Received: {{ $message['received_datetime'] }}<br>
            Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
        </div>
    @empty
        <div class="mt-2 ldm-body p-3 mb-2">No LDM data available</div>
    @endforelse

@elseif($tabType === 'lir')
    {{-- LIR --}}
    @forelse($filteredMessages as $message)
        <div class="popupYellowBody mt-2 lir-body p-3 mb-2">
            {!! nl2br($message['message']) !!}
            @if ($message['merge_message'])
                <hr>
                Source: {{ $message['merge_message']['source'] }}<br>
                Received: {{ $message['merge_message']['received_datetime'] }}<br>
                Updated: {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
            @endif
            <hr>
            Source: {{ $message['source'] }}<br>
            Received: {{ $message['received_datetime'] }}<br>
            Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
        </div>
    @empty
        <div class="mt-2 lir-body p-3 mb-2">No LIR data available</div>
    @endforelse

@elseif($tabType === 'lds')
    {{-- LDS --}}
    @forelse($filteredMessages as $message)
        <div class="popupYellowBody mt-2 lds-body p-3 mb-2">
            {!! nl2br($message['message']) !!}
            @if ($message['merge_message'])
                <hr>
                Source: {{ $message['merge_message']['source'] }}<br>
                Received: {{ $message['merge_message']['received_datetime'] }}<br>
                Updated: {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
            @endif
            <hr>
            Source: {{ $message['source'] }}<br>
            Received: {{ $message['received_datetime'] }}<br>
            Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
        </div>
    @empty
        <div class="mt-2 lds-body p-3 mb-2">No LDS data available</div>
    @endforelse

@elseif($tabType === 'notoc')
    {{-- NOTOC --}}
    @forelse($filteredMessages as $message)
        <div class="popupYellowBody mt-2 notoc-body p-3 mb-2">
            {!! nl2br($message['message']) !!}
            @if ($message['merge_message'])
                <hr>
                Source: {{ $message['merge_message']['source'] }}<br>
                Received: {{ $message['merge_message']['received_datetime'] }}<br>
                Updated: {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
            @endif
            <hr>
            Source: {{ $message['source'] }}<br>
            Received: {{ $message['received_datetime'] }}<br>
            Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
        </div>
    @empty
        <div class="mt-2 notoc-body p-3 mb-2">No NOTOC data available</div>
    @endforelse

@elseif($tabType === 'pal_cal')
    {{-- PAL CAL --}}
    @forelse($filteredMessages as $message)
        <div class="arrivalBody mt-2 pal-cal-body p-3 mb-2">
            {!! nl2br($message['message']) !!}
            @if ($message['merge_message'])
                <hr>
                Source: {{ $message['merge_message']['source'] }}<br>
                Received: {{ $message['merge_message']['received_datetime'] }}<br>
                Updated: {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
            @endif
            <hr>
            Source: {{ $message['source'] }}<br>
            Received: {{ $message['received_datetime'] }}<br>
            Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
        </div>
    @empty
        <div class="mt-2 pal-cal-body p-3 mb-2">No PAL CAL data available</div>
    @endforelse

@elseif($tabType === 'cpm')
    {{-- CPM --}}
    @forelse($filteredMessages as $message)
        <div class="arrivalBody mt-2 cpm-body p-3 mb-2">
            {!! nl2br($message['message']) !!}
            @if ($message['merge_message'])
                <hr>
                Source: {{ $message['merge_message']['source'] }}<br>
                Received: {{ $message['merge_message']['received_datetime'] }}<br>
                Updated: {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
            @endif
            <hr>
            Source: {{ $message['source'] }}<br>
            Received: {{ $message['received_datetime'] }}<br>
            Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
        </div>
    @empty
        <div class="mt-2 cpm-body p-3 mb-2">No CPM data available</div>
    @endforelse

@elseif($tabType === 'psm')
    {{-- PSM --}}
    @forelse($filteredMessages as $message)
        <div class="arrivalBody mt-2 psm-body p-3 mb-2">
            {!! nl2br($message['message']) !!}
            @if ($message['merge_message'])
                <hr>
                Source: {{ $message['merge_message']['source'] }}<br>
                Received: {{ $message['merge_message']['received_datetime'] }}<br>
                Updated: {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
            @endif
            <hr>
            Source: {{ $message['source'] }}<br>
            Received: {{ $message['received_datetime'] }}<br>
            Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
        </div>
    @empty
        <div class="mt-2 psm-body p-3 mb-2">No PSM data available</div>
    @endforelse

@elseif($tabType === 'ptm')
    {{-- PTM --}}
    @forelse($filteredMessages as $message)
        <div class="arrivalBody mt-2 ptm-body p-3 mb-2">
            {!! nl2br($message['message']) !!}
            @if ($message['merge_message'])
                <hr>
                Source: {{ $message['merge_message']['source'] }}<br>
                Received: {{ $message['merge_message']['received_datetime'] }}<br>
                Updated: {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
            @endif
            <hr>
            Source: {{ $message['source'] }}<br>
            Received: {{ $message['received_datetime'] }}<br>
            Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
        </div>
    @empty
        <div class="mt-2 ptm-body p-3 mb-2">No PTM data available</div>
    @endforelse

@elseif($tabType === 'ucm')
    {{-- UCM --}}
    @forelse($filteredMessages as $message)
        <div class="arrivalBody mt-2 ucm-body p-3 mb-2">
            {!! nl2br($message['message']) !!}
            @if ($message['merge_message'])
                <hr>
                Source: {{ $message['merge_message']['source'] }}<br>
                Received: {{ $message['merge_message']['received_datetime'] }}<br>
                Updated: {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
            @endif
            <hr>
            Source: {{ $message['source'] }}<br>
            Received: {{ $message['received_datetime'] }}<br>
            Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
        </div>
    @empty
        <div class="mt-2 ucm-body p-3 mb-2">No UCM data available</div>
    @endforelse

@elseif($tabType === 'tpm')
    {{-- TPM --}}
    @forelse($filteredMessages as $message)
        <div class="arrivalBody mt-2 tpm-body p-3 mb-2">
            {!! nl2br($message['message']) !!}
            @if ($message['merge_message'])
                <hr>
                Source: {{ $message['merge_message']['source'] }}<br>
                Received: {{ $message['merge_message']['received_datetime'] }}<br>
                Updated: {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
            @endif
            <hr>
            Source: {{ $message['source'] }}<br>
            Received: {{ $message['received_datetime'] }}<br>
            Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
        </div>
    @empty
        <div class="mt-2 tpm-body p-3 mb-2">No TPM data available</div>
    @endforelse

@elseif($tabType === 'crew')
    {{-- CREW --}}
    @forelse($filteredMessages as $message)
        <div class="arrivalBody mt-2 crew-body p-3 mb-2">
            {!! nl2br($message['message']) !!}
            @if ($message['merge_message'])
                <hr>
                Source: {{ $message['merge_message']['source'] }}<br>
                Received: {{ $message['merge_message']['received_datetime'] }}<br>
                Updated: {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
            @endif
            <hr>
            Source: {{ $message['source'] }}<br>
            Received: {{ $message['received_datetime'] }}<br>
            Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
        </div>
    @empty
        <div class="mt-2 crew-body p-3 mb-2">No CREW data available</div>
    @endforelse

@elseif($tabType === 'acdm')
    {{-- ACDM --}}
    @forelse($filteredMessages as $message)
        <div class="arrivalBody mt-2 acdm-body p-3 mb-2">
            {!! nl2br($message['message']) !!}
            @if ($message['merge_message'])
                <hr>
                Source: {{ $message['merge_message']['source'] }}<br>
                Received: {{ $message['merge_message']['received_datetime'] }}<br>
                Updated: {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
            @endif
            <hr>
            Source: {{ $message['source'] }}<br>
            Received: {{ $message['received_datetime'] }}<br>
            Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
        </div>
    @empty
        <div class="mt-2 acdm-body p-3 mb-2">No ACDM data available</div>
    @endforelse

@elseif($tabType === 'oths')
    {{-- OTHS --}}
    @forelse($filteredMessages as $message)
        <div class="arrivalBody mt-2 oths-body p-3 mb-2">
            {!! nl2br($message['message']) !!}
            @if ($message['merge_message'])
                <hr>
                Source: {{ $message['merge_message']['source'] }}<br>
                Received: {{ $message['merge_message']['received_datetime'] }}<br>
                Updated: {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
            @endif
            <hr>
            Source: {{ $message['source'] }}<br>
            Received: {{ $message['received_datetime'] }}<br>
            Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
        </div>
    @empty
        <div class="mt-2 oths-body p-3 mb-2">No OTHS data available</div>
    @endforelse

@elseif($tabType === 'sod')
    {{-- SOD --}}
    {{--
    @forelse($filteredMessages as $message)
        <div class="arrivalBody mt-2 sod-body p-3 mb-2">
            {!! nl2br($message['message']) !!}
            @if ($message['merge_message'])
                <hr>
                Source: {{ $message['merge_message']['source'] }}<br>
                Received: {{ $message['merge_message']['received_datetime'] }}<br>
                Updated: {{ _format_date($message['merge_message']['updated_at'], 'Y-m-d H:i:s') }}
            @endif
            <hr>
            Source: {{ $message['source'] }}<br>
            Received: {{ $message['received_datetime'] }}<br>
            Updated: {{ _format_date($message['updated_at'], 'Y-m-d H:i:s') }}
        </div>
    @empty
    @endforelse
    --}}
    @include('partials/modals/sod-modals')

@else
    <div class="mt-2 sod-body p-3 mb-2">Unknown tab type: {{ $tabType }}</div>
@endif

