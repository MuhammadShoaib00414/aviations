@push('styles')
    <style>
        .tree-item {
            border-left: 2px solid #ccc;
            transition: opacity 0.3s ease;
        }

        .tree-item.disabled {
            opacity: 0.5;
            pointer-events: none;
            position: relative;
        }

        .tree-item.disabled .form-check-input {
            pointer-events: auto;
            position: relative;
            z-index: 1;
        }

        .display-text {
            background-color: #f8f9fa;
            padding: 0.5rem;
            border: 1px solid #dee2e6;
            border-radius: 0.25rem;
        }

        .hidden-textarea {
            display: none;
            resize: vertical;
        }

        .submitButton {
            line-height: 26px;
            font-size: 14px;
            vertical-align: middle;
        }

        .submitButton i {
            margin-left: 8px;
            vertical-align: middle;
            font-size: 14px;
        }

        .shadow-sm {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06) !important;
        }
        input:valid~label {
            transform: translateY(0%) scale(0.95) !important;
        }
    </style>
@endpush
<ul class="nav nav-tabs nav-line-tabs ps-5" role="tablist">
    {{-- @can('Leave Notification') --}}
    <li class="nav-item-inner" role="presentation">
        <a role="tab" aria-selected="true" href="#LeaveTab" data-bs-toggle="tab"
            class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center active"
            tabindex="-1"> Leave
            <span class="underline"></span>
        </a>
    </li>
    {{-- @endCan --}}
    {{-- @can('Library Notification') --}}
    <li class="nav-item-inner ms-3" role="presentation">
        <a role="tab" aria-selected="false" href="#libraryTab" data-bs-toggle="tab" id="airline_info"
            class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
            Library
            <span class="underline"></span>
        </a>
    </li>
    {{-- @endCan --}}
    {{-- @can('License Notification') --}}
    <li class="nav-item-inner ms-3" role="presentation">
        <a role="tab" aria-selected="false" href="#licenseTab" data-bs-toggle="tab" id="airline_service"
            class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
            License
            <span class="underline"></span>
        </a>
    </li>
    {{-- @endCan --}}
    {{-- @can('Flights Notification') --}}
    <li class="nav-item-inner ms-3" role="presentation">
        <a role="tab" aria-selected="false" href="#flightsTab" data-bs-toggle="tab" id="airline_handling_airports"
            class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
            Flights
            <span class="underline"></span>
        </a>
    </li>
    {{-- @endCan --}}
</ul>
<div class="tab-content mb-2">
    <div class="tab-pane fade show active" id="LeaveTab" role="tabpanel">
        @include('pages.apps.settings.partials.LeavePage')
    </div>
    <div class="tab-pane fade" id="libraryTab" role="tabpanel">
        @include('pages.apps.settings.partials.libraryPage')
    </div>
    <div class="tab-pane fade" id="licenseTab" role="tabpanel">
        @include('pages.apps.settings.partials.licensePage')
    </div>
    <div class="tab-pane fade" id="flightsTab" role="tabpanel">
        @include('pages.apps.settings.partials.flightsPage')
    </div>
</div>
@push('scripts')
    <script>
        function toggleSection(id) {
            const section = document.getElementById(id);
            const toggleBtn = section.previousElementSibling.querySelector('.expand-toggle');
            section.style.display = section.style.display === 'none' ? 'block' : 'none';
            toggleBtn.innerHTML = section.style.display === 'block' ?
                `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
       </svg>` :
                `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
          <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
          <path d="M8 12H16" stroke-width="1.5"></path>
          <path d="M12 16V8" stroke-width="1.5"></path>
       </svg>`;

        }

        function enableEdit(button) {
            const treeItem = button.closest('.tree-item');
            if (treeItem.classList.contains('disabled')) return;

            const displayText = treeItem.querySelector('.display-text');
            const textarea = treeItem.querySelector('.hidden-textarea');
            const saveButton = treeItem.querySelector('.save-button');

            textarea.value = displayText.textContent.trim();
            displayText.style.display = 'none';
            textarea.style.display = 'block';
            textarea.disabled = false;
            button.style.display = 'none';
            saveButton.style.display = 'inline-block';
        }

        function saveEdit(button) {
            const treeItem = button.closest('.tree-item');
            const displayText = treeItem.querySelector('.display-text');
            const textarea = treeItem.querySelector('.hidden-textarea');
            const editButton = treeItem.querySelector('.edit-icon');

            displayText.textContent = textarea.value.trim();
            textarea.style.display = 'none';
            displayText.style.display = 'block';
            button.style.display = 'none';
            editButton.style.display = 'inline-block';
        }

        function toggleTreeItem(switchInput) {
            const treeItem = switchInput.closest('.tree-item');
            const disabled = !switchInput.checked;

            if (disabled) {
                treeItem.classList.add('disabled');
                treeItem.querySelectorAll('select, textarea, button').forEach(el => el.disabled = true);
            } else {
                treeItem.classList.remove('disabled');
                treeItem.querySelectorAll('select, button').forEach(el => el.disabled = false);
                const textarea = treeItem.querySelector('.hidden-textarea');
                if (textarea.style.display === 'block') {
                    textarea.disabled = false;
                }
            }
        }
    </script>
@endpush
