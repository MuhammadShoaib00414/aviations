
<div class="mainAction ps-5 pt-2 row">
    {{-- Section 1: Leave Applied --}}
    <div class="col-6">
        <h3 class="p-2 shadow-sm bg-light mb-5 d-flex justify-content-between">
            Leave Applied
            <button class="button ms-1 border-0 bg-transparent expand-toggle cursor-pointer"
                onclick="toggleSection('applied1')">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
        </h3>
        <div id="applied1" style="display:none;">
            @php
                $appliedMsgs = [
                    [
                        'label' => 'Leave Applier',
                        'text' => 'You have requested leave from May 20, 2025 to May 22, 2025.',
                    ],
                    [
                        'label' => '1st Approver',
                        'text' =>
                            'Babar Azam has submitted a leave request for the period from May 20, 2025, to May 22, 2025.',
                    ],
                    ['label' => '2nd Approver', 'text' => ''],
                    [
                        'label' => 'Overrider',
                        'text' =>
                            'Babar Azam has submitted a leave request for the period from May 20, 2025, to May 22, 2025.',
                    ],
                ];
            @endphp
            @foreach ($appliedMsgs as $index => $item)
                @include('pages.apps.settings.partials.treeItem', ['item' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
    {{-- Section 2: Declined by 1st Approver --}}
    <div class="col-6">
        <h3 class="p-2 shadow-sm bg-light mb-5 d-flex justify-content-between">
            Declined by 1st Approver
            <button class="button ms-1 border-0 bg-transparent expand-toggle cursor-pointer"
                onclick="toggleSection('declined1')">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
        </h3>
        <div id="declined1" style="display:none;">
            @php
                $declinedMsgs1 = [
                    [
                        'label' => 'Leave Applier',
                        'text' =>
                            'Your Leave request for the period between 2025-05-20 to 2025-05-22 has been declined by Carstin Folker',
                    ],
                    [
                        'label' => '1st Approver',
                        'text' => 'You have declined Babar Azam Leave for the period between 2025-05-20 to 2025-05-22',
                    ],
                    [
                        'label' => '2nd Approver',
                        'text' =>
                            'Carstin Folker has declined Babar Azam Leave for the period between 2025-05-20 to 2025-05-22',
                    ],
                    [
                        'label' => 'Overrider',
                        'text' =>
                            'Carstin Folker has declined Babar Azam Leave for the period between 2025-05-20 to 2025-05-22',
                    ],
                ];
            @endphp
            @foreach ($declinedMsgs1 as $index => $item)
                @include('pages.apps.settings.partials.treeItem', ['item' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
    {{-- Section 3: Approved by 1st Approver --}}
    <div class="col-6">
        <h3 class="p-2 shadow-sm bg-light mb-5 d-flex justify-content-between">
            Approved by 1st Approver
            <button class="button ms-1 border-0 bg-transparent expand-toggle cursor-pointer"
                onclick="toggleSection('approved1')">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
        </h3>
        <div id="approved1" style="display:none;">
            @php
                $approved1Msgs = [
                    ['label' => 'Leave Applier', 'text' => ''],
                    [
                        'label' => '1st Approver',
                        'text' => 'You have approved Babar Azam Leave for the period between 2025-05-20 to 2025-05-22',
                    ],
                    [
                        'label' => '2nd Approver',
                        'text' =>
                            "Carsten Folker has approved Muhammad Babar Azam's leave request for the period between 2025-05-20 to 2025-05-22",
                    ],
                    ['label' => 'Overrider', 'text' => ''],
                ];
            @endphp
            @foreach ($approved1Msgs as $index => $item)
                @include('pages.apps.settings.partials.treeItem', ['item' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
    {{-- Section 4: Approved by 2nd Approver --}}
    <div class="col-6">
        <h3 class="p-2 shadow-sm bg-light mb-5 d-flex justify-content-between">
            Approved by 2nd Approver
            <button class="button ms-1 border-0 bg-transparent expand-toggle cursor-pointer"
                onclick="toggleSection('approved2')">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
        </h3>
        <div id="approved2" style="display:none;">
            @php
                $approved2Msgs = [
                    [
                        'label' => 'Leave Applier',
                        'text' =>
                            'Your Leave request for the period between 2025-05-20 to 2025-05-22 has been approved by James Anderson',
                    ],
                    ['label' => '1st Approver', 'text' => ''],
                    [
                        'label' => '2nd Approver',
                        'text' => 'You have approved Babar Azam Leave for the period between 2025-05-20 to 2025-05-22',
                    ],
                    ['label' => 'Overrider', 'text' => ''],
                ];
            @endphp
            @foreach ($approved2Msgs as $index => $item)
                @include('pages.apps.settings.partials.treeItem', ['item' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
    {{-- Section 5: Approved by overrider --}}
    <div class="col-6">
        <h3 class="p-2 shadow-sm bg-light mb-5 d-flex justify-content-between">
            Approved by overrider
            <button class="button ms-1 border-0 bg-transparent expand-toggle cursor-pointer"
                onclick="toggleSection('approved3')">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
        </h3>
        <div id="approved3" style="display:none;">
            @php
                $approved3Msgs = [
                    [
                        'label' => 'Leave Applier',
                        'text' =>
                            'Your Leave request forthe period between 2025-05-20 to 2025-05-22 has been approved by James Anderson',
                    ],
                    [
                        'label' => '1st Approver',
                        'text' =>
                            'Ejaz Ahmed has approved Muhammad Babar Azam leave request for the period between 2025-05-20 to 2025-05-22',
                    ],
                    [
                        'label' => '2nd Approver',
                        'text' =>
                            'Ejaz Ahmed has approved Muhammad Babar Azam leave request for the period between 2025-05-20 to 2025-05-22',
                    ],
                    [
                        'label' => 'Overrider',
                        'text' => 'You have approved Babar Azam Leave for the period between 2025-05-20 to 2025-05-22',
                    ],
                ];
            @endphp
            @foreach ($approved3Msgs as $index => $item)
                @include('pages.apps.settings.partials.treeItem', ['item' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
    {{-- Section 6: Declined by 2nd Approver --}}
    <div class="col-6">
        <h3 class="p-2 shadow-sm bg-light mb-5 d-flex justify-content-between">
            Declined by 2nd Approver
            <button class="button ms-1 border-0 bg-transparent expand-toggle cursor-pointer"
                onclick="toggleSection('decline2')">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
        </h3>
        <div id="decline2" style="display:none;">
            @php
                $declineMsgs2 = [
                    [
                        'label' => 'Leave Applier',
                        'text' =>
                            'Your Leave request forthe period between 2025-05-20 to 2025-05-22 has been delclined by James Anderson',
                    ],
                    [
                        'label' => '1st Approver',
                        'text' =>
                            'Ejaz Ahmed has declined Muhammad Babar Azam leave request for the period between 2025-05-20 to 2025-05-22',
                    ],
                    [
                        'label' => '2nd Approver',
                        'text' => 'You have declined Babar Azam Leave for the period between 2025-05-20 to 2025-05-22',
                    ],
                    [
                        'label' => 'Overrider',
                        'text' =>
                            'Ejaz Ahmed has declined Muhammad Babar Azam leave request for the period between 2025-05-20 to 2025-05-22',
                    ],
                ];
            @endphp
            @foreach ($declineMsgs2 as $index => $item)
                @include('pages.apps.settings.partials.treeItem', ['item' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
    {{-- Section 7: Change request by 1st Approver --}}
    <div class="col-6">
        <h3 class="p-2 shadow-sm bg-light mb-5 d-flex justify-content-between">
            Change request by 1st Approver
            <button class="button ms-1 border-0 bg-transparent expand-toggle cursor-pointer"
                onclick="toggleSection('changeRequst1')">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
        </h3>
        <div id="changeRequst1" style="display:none;">
            @php
                $changeRequstMessage1 = [
                    [
                        'label' => 'Leave Applier',
                        'text' =>
                            'Carstin folker has requested you to change your leave request for the period between 2025-05-20 to 2025-05-22',
                    ],
                    [
                        'label' => '1st Approver',
                        'text' =>
                            'You have requested Babar Azam to change the leave request for the period between 2025-02-20 to 2025-02-22',
                    ],
                    [
                        'label' => '2nd Approver',
                        'text' => '',
                    ],
                    [
                        'label' => 'Overrider',
                        'text' =>
                            'Carstin folker has requested Babar Azam  to change the leave request for the period between 2025-05-20 to 2025-05-22',
                    ],
                ];
            @endphp
            @foreach ($changeRequstMessage1 as $index => $item)
                @include('pages.apps.settings.partials.treeItem', ['item' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
    {{-- Section 8: Change Request by 2nd Approver --}}
    <div class="col-6">
        <h3 class="p-2 shadow-sm bg-light mb-5 d-flex justify-content-between">
            Change Request by 2nd Approver
            <button class="button ms-1 border-0 bg-transparent expand-toggle cursor-pointer"
                onclick="toggleSection('changeRequst2')">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
        </h3>
        <div id="changeRequst2" style="display:none;">
            @php
                $changeRequstMessage2 = [
                    [
                        'label' => 'Leave Applier',
                        'text' =>
                            'John Smith has requested you to change your leave request for the period between 2025-05-20 to 2025-05-22',
                    ],
                    [
                        'label' => '1st Approver',
                        'text' =>
                            'John Smith has requested Babar Azam  to change the leave request for the period between 2025-05-20 to 2025-05-22',
                    ],
                    [
                        'label' => '2nd Approver',
                        'text' =>
                            'You have requested Babar Azam to change the leave request for the period between 2025-02-20 to 2025-02-22',
                    ],
                    [
                        'label' => 'Overrider',
                        'text' =>
                            'John Smith has requested Babar Azam  to change the leave request for the period between 2025-05-20 to 2025-05-22',
                    ],
                ];
            @endphp
            @foreach ($changeRequstMessage2 as $index => $item)
                @include('pages.apps.settings.partials.treeItem', ['item' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
    {{-- Section 9: Changes Made by Leave Applier --}}
    <div class="col-6">
        <h3 class="p-2 shadow-sm bg-light mb-5 d-flex justify-content-between">
            Changes Made by Leave Applier
            <button class="button ms-1 border-0 bg-transparent expand-toggle cursor-pointer"
                onclick="toggleSection('changeByApplier')">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
        </h3>
        <div id="changeByApplier" style="display:none;">
            @php
                $changeByApplier1 = [
                    [
                        'label' => 'Leave Applier',
                        'text' => 'You have make the changes on leave requst and submitted the application again',
                    ],
                    [
                        'label' => '1st Approver',
                        'text' => 'Babar Azam has made changes to leave request and submitted the Appliction again',
                    ],
                    [
                        'label' => '2nd Approver',
                        'text' => '',
                    ],
                    [
                        'label' => 'Overrider',
                        'text' => 'Babar Azam has made changes to leave request and submitted the Appliction again',
                    ],
                ];
            @endphp
            @foreach ($changeByApplier1 as $index => $item)
                @include('pages.apps.settings.partials.treeItem', ['item' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
    {{-- Section 10: Leave cancelled by Leave Applier --}}
    <div class="col-6">
        <h3 class="p-2 shadow-sm bg-light mb-5 d-flex justify-content-between">
            Leave cancelled by Leave Applier
            <button class="button ms-1 border-0 bg-transparent expand-toggle cursor-pointer"
                onclick="toggleSection('leaveCancelByApplier')">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                        stroke-width="1.5"></path>
                    <path d="M8 12H16" stroke-width="1.5"></path>
                    <path d="M12 16V8" stroke-width="1.5"></path>
                </svg>
            </button>
        </h3>
        <div id="leaveCancelByApplier" style="display:none;">
            @php
                $leaveCancelByApplier = [
                    [
                        'label' => 'Leave Applier',
                        'text' => 'You cancellled the leave request for the period between 2025-02-25 to 2025-02-27',
                    ],
                    [
                        'label' => '1st Approver',
                        'text' =>
                            'Babar Azam has cancelled the leave request for the period between 2025-02-25 to 2025-02-27',
                    ],
                    [
                        'label' => '2nd Approver',
                        'text' => '',
                    ],
                    [
                        'label' => 'Overrider',
                        'text' =>
                            'Babar Azam has cancelled the leave request for the period between 2025-02-25 to 2025-02-27',
                    ],
                ];
            @endphp
            @foreach ($leaveCancelByApplier as $index => $item)
                @include('pages.apps.settings.partials.treeItem', ['item' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
</div>

