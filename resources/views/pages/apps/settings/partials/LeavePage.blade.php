@push('styles')
    <style>
        .tree-item {
            margin-left: 20px;
            margin-bottom: 15px;
            border-left: 2px solid #ccc;
            padding-left: 10px !important;
            width: 600px;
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
        input:valid~label{
            transform: translateY(0%) scale(0.95) !important;
        }
    </style>
@endpush
<div class="mainAction ps-5 pt-2">
    <h3 class="p-2 shadow-sm bg-light">
        Leave Applied
        <span class="expand-toggle cursor-pointer" onclick="toggleSection('leaveApplied')">[+]</span>
    </h3>

    <div id="leaveApplied" style="display:none;">
        @foreach ([['label' => 'Leave Applier', 'text' => 'You have requested leave from May 20, 2025 to May 22, 2025.'], ['label' => '1st Approver', 'text' => 'Babar Azam has submitted a leave request for the period from May 20, 2025, to May 22, 2025.'], ['label' => '2nd Approver', 'text' => ''], ['label' => 'Overrider', 'text' => 'Babar Azam has submitted a leave request for the period from May 20, 2025, to May 22, 2025.']] as $index => $item)
            <div class="tree-item p-2 shadow-sm bg-light" data-index="{{ $index }}">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <label class="fw-bold">{{ $item['label'] }}:</label>
                    <div class="d-flex gap-3 align-items-center">

                        <select class="input rounded h-25px">
                            <option value="alert">Alert</option>
                            <option value="normal">Normal</option>
                            <option value="event">Event</option>
                            <option value="notification">Notification</option>
                        </select>

                        <button class="btn btn-sm btn-outline-primary edit-icon" onclick="enableEdit(this)">
                            ✏️
                        </button>
                        <button class="submitButton h-30px submitButton-green save-button" style="display:none;"
                            onclick="saveEdit(this)">Save
                            <i class="fa-save fa-solid ms-2"></i></button>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" onchange="toggleTreeItem(this)" checked>
                            <label class="form-check-label">Enable</label>
                        </div>
                    </div>
                </div>

                <div class="text-container">
                    <p class="display-text mb-2">{{ $item['text'] }}</p>
                    <textarea class="form-control hidden-textarea" rows="3" disabled>{{ $item['text'] }}</textarea>
                </div>
            </div>
        @endforeach
    </div>
</div>

@push('scripts')
    <script>
        function toggleSection(id) {
            const section = document.getElementById(id);
            const toggleBtn = section.previousElementSibling.querySelector('.expand-toggle');
            section.style.display = section.style.display === 'none' ? 'block' : 'none';
            toggleBtn.textContent = section.style.display === 'block' ? '[-]' : '[+]';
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
