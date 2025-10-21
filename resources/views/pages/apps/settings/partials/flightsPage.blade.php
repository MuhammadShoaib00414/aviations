
<div class="mainAction ps-5 pt-2 row">

    {{-- Section 1: ETA Recieved --}}
    <div class="col-6">
        <h3 class="p-2 shadow-sm bg-light mb-5 d-flex justify-content-between">
            ETA Recieved
            <button class="button ms-1 border-0 bg-transparent expand-toggle cursor-pointer"
                onclick="toggleSection('ETA')">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
        </h3>
        <div id="ETA" style="display:none;">
            @php
                $ETAMsgs = [
                    [
                        'label' => 'User',
                        'text' => '',
                    ]
                ];
            @endphp
            @foreach ($ETAMsgs as $index => $item)
                @include('pages.apps.settings.partials.treeItem', ['item' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
    {{-- Section 1: ETD Recieved --}}
    <div class="col-6">
        <h3 class="p-2 shadow-sm bg-light mb-5 d-flex justify-content-between">
            ETD Recieved
            <button class="button ms-1 border-0 bg-transparent expand-toggle cursor-pointer"
                onclick="toggleSection('ETD')">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
        </h3>
        <div id="ETD" style="display:none;">
            @php
                $ETDMsgs = [
                    [
                        'label' => 'User',
                        'text' => '',
                    ]
                ];
            @endphp
            @foreach ($ETDMsgs as $index => $item)
                @include('pages.apps.settings.partials.treeItem', ['item' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
    {{-- Section 1: ATA Recieved --}}
    <div class="col-6">
        <h3 class="p-2 shadow-sm bg-light mb-5 d-flex justify-content-between">
            ATA Recieved
            <button class="button ms-1 border-0 bg-transparent expand-toggle cursor-pointer"
                onclick="toggleSection('ATA')">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
        </h3>
        <div id="ATA" style="display:none;">
            @php
                $ATAMsgs = [
                    [
                        'label' => 'User',
                        'text' => '',
                    ]
                ];
            @endphp
            @foreach ($ATAMsgs as $index => $item)
                @include('pages.apps.settings.partials.treeItem', ['item' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
    {{-- Section 1: ATD Recieved --}}
    <div class="col-6">
        <h3 class="p-2 shadow-sm bg-light mb-5 d-flex justify-content-between">
            ATD Recieved
            <button class="button ms-1 border-0 bg-transparent expand-toggle cursor-pointer"
                onclick="toggleSection('ATD')">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
        </h3>
        <div id="ATD" style="display:none;">
            @php
                $ATDMsgs = [
                    [
                        'label' => 'User',
                        'text' => '',
                    ]
                ];
            @endphp
            @foreach ($ATDMsgs as $index => $item)
                @include('pages.apps.settings.partials.treeItem', ['item' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
    {{-- Section 1: STA Recieved --}}
    <div class="col-6">
        <h3 class="p-2 shadow-sm bg-light mb-5 d-flex justify-content-between">
            STA Recieved
            <button class="button ms-1 border-0 bg-transparent expand-toggle cursor-pointer"
                onclick="toggleSection('STA')">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
        </h3>
        <div id="STA" style="display:none;">
            @php
                $STAMsgs = [
                    [
                        'label' => 'User',
                        'text' => '',
                    ]
                ];
            @endphp
            @foreach ($STAMsgs as $index => $item)
                @include('pages.apps.settings.partials.treeItem', ['item' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
    {{-- Section 1: STD Recieved --}}
    <div class="col-6">
        <h3 class="p-2 shadow-sm bg-light mb-5 d-flex justify-content-between">
            STD Recieved
            <button class="button ms-1 border-0 bg-transparent expand-toggle cursor-pointer"
                onclick="toggleSection('STD')">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
        </h3>
        <div id="STD" style="display:none;">
            @php
                $STDMsgs = [
                    [
                        'label' => 'User',
                        'text' => '',
                    ]
                ];
            @endphp
            @foreach ($STDMsgs as $index => $item)
                @include('pages.apps.settings.partials.treeItem', ['item' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
        {{-- Section 1: Flight Diversion --}}
    <div class="col-6">
        <h3 class="p-2 shadow-sm bg-light mb-5 d-flex justify-content-between">
            Flight Diversion
            <button class="button ms-1 border-0 bg-transparent expand-toggle cursor-pointer"
                onclick="toggleSection('Diversion')">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
        </h3>
        <div id="Diversion" style="display:none;">
            @php
                $DiversionMsgs = [
                    [
                        'label' => 'User',
                        'text' => '',
                    ]
                ];
            @endphp
            @foreach ($DiversionMsgs as $index => $item)
                @include('pages.apps.settings.partials.treeItem', ['item' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
    {{-- Section 1: Flight Cancelled --}}
    <div class="col-6">
        <h3 class="p-2 shadow-sm bg-light mb-5 d-flex justify-content-between">
            Flight Cancelled
            <button class="button ms-1 border-0 bg-transparent expand-toggle cursor-pointer"
                onclick="toggleSection('FlightCancelled')">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
        </h3>
        <div id="FlightCancelled" style="display:none;">
            @php
                $FlightCancelledMsgs = [
                    [
                        'label' => 'User',
                        'text' => '',
                    ]
                ];
            @endphp
            @foreach ($FlightCancelledMsgs as $index => $item)
                @include('pages.apps.settings.partials.treeItem', ['item' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
    {{-- Section 1: Flight Removed --}}
    <div class="col-6">
        <h3 class="p-2 shadow-sm bg-light mb-5 d-flex justify-content-between">
            Flight Removed
            <button class="button ms-1 border-0 bg-transparent expand-toggle cursor-pointer"
                onclick="toggleSection('FlightRemoved')">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
        </h3>
        <div id="FlightRemoved" style="display:none;">
            @php
                $FlightRemovedMsgs = [
                    [
                        'label' => 'User',
                        'text' => '',
                    ]
                ];
            @endphp
            @foreach ($FlightRemovedMsgs as $index => $item)
                @include('pages.apps.settings.partials.treeItem', ['item' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
</div>

