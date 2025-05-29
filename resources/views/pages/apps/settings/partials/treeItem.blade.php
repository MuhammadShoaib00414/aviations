<div class="tree-item p-2 shadow-sm bg-light ms-6 mb-4 ps-2" data-index="{{ $index }}">
    <div class="d-flex align-items-center justify-content-between mb-2">
        <label class="fw-bold">{{ $item['label'] }}:</label>
        <div class="d-flex justify-content-between align-items-center w-375px">
            <select class="input rounded h-25px w-175px">
                <option value="alert">Alert</option>
                <option value="normal">Normal</option>
                <option value="event">Event</option>
                <option value="notification">Notification</option>
            </select>
            <button class="submitButton submitButton-yellow edit-icon text-white" onclick="enableEdit(this)">
                Edit
                <i class="fa-solid fa-edit fs-4 text-white mt-n1"></i>
            </button>
            <button class="submitButton h-30px submitButton-green save-button" style="display:none;" onclick="saveEdit(this)">
                Save
                <i class="fa-save fa-solid ms-2"></i>
            </button>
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
