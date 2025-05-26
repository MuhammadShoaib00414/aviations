<div class="mainAction ps-5 pt-2 row">
    {{-- Section 1: Read and sign Assigned --}}
    <div class="col-6">
        <h3 class="p-2 shadow-sm bg-light mb-5 d-flex justify-content-between">
            Read and sign Assigned
            <button class="button ms-1 border-0 bg-transparent expand-toggle cursor-pointer"
                onclick="toggleSection('readAndSignAssign')">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
        </h3>
        <div id="readAndSignAssign" style="display:none;">
            @php
                $readAndSignAssignMsgs = [
                    [
                        'label' => 'User',
                        'text' =>
                            'A new document titled "Airport Library" has been created. Please review and sign it by 19 May 2025 at 11:13 am',
                    ],
                    [
                        'label' => 'Admin',
                        'text' => 'You have assigned a new document "Airport Library" to Babar Azam',
                    ]
                ];
            @endphp
            @foreach ($readAndSignAssignMsgs as $index => $item)
                @include('pages.apps.settings.partials.treeItem', ['item' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
    {{-- Section 2: Read and sign Viewed --}}
    <div class="col-6">
        <h3 class="p-2 shadow-sm bg-light mb-5 d-flex justify-content-between">
            Read and sign Viewed
            <button class="button ms-1 border-0 bg-transparent expand-toggle cursor-pointer"
                onclick="toggleSection('readAndSignViewed')">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
        </h3>
        <div id="readAndSignViewed" style="display:none;">
            @php
                $readAndSignViewedMsgs = [
                    [
                        'label' => 'User',
                        'text' =>
                            'You have viewed the document "Airport Library" at 11:00 am',
                    ],
                    [
                        'label' => 'Admin',
                        'text' => 'Babar Azam has viewed the document "Airport Library" at 11:00 am',
                    ]
                ];
            @endphp
            @foreach ($readAndSignViewedMsgs as $index => $item)
                @include('pages.apps.settings.partials.treeItem', ['item' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
    {{-- Section 3: Read and sign Document Signed --}}
    <div class="col-6">
        <h3 class="p-2 shadow-sm bg-light mb-5 d-flex justify-content-between">
            Read and sign Document Signed
            <button class="button ms-1 border-0 bg-transparent expand-toggle cursor-pointer"
                onclick="toggleSection('readAndSignSigned')">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
        </h3>
        <div id="readAndSignSigned" style="display:none;">
            @php
                $readAndSignSignedMsgs = [
                    [
                        'label' => 'User',
                        'text' =>
                            'You have signed the document "Airport Library" at 11:00 am',
                    ],
                    [
                        'label' => 'Admin',
                        'text' => 'Babar Azam has Siggned the document "Airport Library" at 11:00 am',
                    ]
                ];
            @endphp
            @foreach ($readAndSignSignedMsgs as $index => $item)
                @include('pages.apps.settings.partials.treeItem', ['item' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
</div>
