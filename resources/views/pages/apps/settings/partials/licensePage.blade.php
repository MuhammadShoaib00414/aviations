
<div class="mainAction ps-5 pt-2 row">
    {{-- Section 1: Licence Expiry --}}
    <div class="col-6">
        <h3 class="p-2 shadow-sm bg-light mb-5 d-flex justify-content-between">
            Licence Expiry
            <button class="button ms-1 border-0 bg-transparent expand-toggle cursor-pointer"
                onclick="toggleSection('LicenceExpiry')">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
        </h3>
        <div id="LicenceExpiry" style="display:none;">
            @php
                $LicenceExpiryMsgs = [
                    [
                        'label' => 'User',
                        'text' => 'Your "Airport Training" license is set to expire on 18th May. Please renew it promptly to avoid any disruptions."',
                    ]
                ];
            @endphp
            @foreach ($LicenceExpiryMsgs as $index => $item)
                @include('pages.apps.settings.partials.treeItem', ['item' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
</div>

