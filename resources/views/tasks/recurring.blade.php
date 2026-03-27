@extends('layouts.app')
@section('title', 'Recurring Tasks')

@push('styles')
    @include('components.tasks.styles')
    <style>
    /* ─── Recurring Tasks Styles ─────────────────── */
    .task-row {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 14px 20px;
        border-bottom: 1px solid var(--border);
        transition: background 0.15s;
    }
    .task-row:hover {
        background: #F9FAFB;
    }
    
    .task-recur-icon {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #F3F4F6;
        border-radius: 8px;
        color: #6366F1;
        flex-shrink: 0;
    }
    .task-recur-icon svg {
        width: 20px;
        height: 20px;
    }
    
    .task-row-info {
        flex: 1;
    }
    
    .task-row-title {
        font-size: 14px;
        font-weight: 500;
        color: #111827;
        margin-bottom: 4px;
    }
    
    .task-row-meta {
        font-size: 12px;
        color: #6B7280;
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
    }
    
    .task-row-actions {
        display: flex;
        gap: 10px;
        align-items: center;
    }
    
    .task-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 500;
        background: #F3F4F6;
        color: #6B7280;
    }
    
    .badge-todo { background: #F3F4F6; color: #6B7280; }
    .badge-active { background: #DCFCE7; color: #15803D; }
    .badge-inactive { background: #FEE2E2; color: #DC2626; }
    
    .task-action-btn {
        background: none;
        border: none;
        cursor: pointer;
        padding: 6px;
        border-radius: 6px;
        color: #9CA3AF;
        transition: all 0.15s;
    }
    .task-action-btn:hover {
        background: #F3F4F6;
        color: #374151;
    }
    .task-action-btn.edit:hover { color: #6366F1; }
    .task-action-btn.delete:hover { color: #EF4444; background: #FEE2E2; }
    .task-action-btn.toggle:hover { color: #10B981; background: #D1FAE5; }
    
    .task-action-btn svg {
        width: 16px;
        height: 16px;
    }
    
    /* Add Task Row Styles */
    .add-recurring-row {
        background: #F9FAFB;
        border-top: 1px solid var(--border);
        padding: 16px 20px;
        margin-top: 8px;
    }
    
    .add-recurring-form {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    
    .add-recurring-input {
        flex: 2;
        min-width: 180px;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 13px;
        font-family: 'Geist', 'DM Sans', sans-serif;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    
    .add-recurring-input:focus {
        outline: none;
        border-color: #6366F1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }
    
    /* Custom Dropdown Styles */
    .custom-dropdown {
        position: relative;
        display: inline-flex;
        min-width: 120px;
    }
    
    .dropdown-trigger {
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 8px 12px;
        background: white;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        font-size: 13px;
        font-family: 'Geist', 'DM Sans', sans-serif;
        cursor: pointer;
        transition: all 0.15s;
        width: 100%;
    }
    
    .dropdown-trigger:hover {
        border-color: #6366F1;
        background: #F9FAFB;
    }
    
    .dropdown-trigger .chevron {
        width: 12px;
        height: 12px;
        transition: transform 0.2s;
        opacity: 0.5;
    }
    
    .dropdown-trigger.open .chevron {
        transform: rotate(180deg);
    }
    
    .dropdown-menu {
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        background: white;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        z-index: 1000;
        display: none;
        overflow: hidden;
        animation: dropdownFadeIn 0.15s ease;
    }
    
    .dropdown-menu.open {
        display: block;
    }
    
    .dropdown-item {
        padding: 8px 12px;
        font-size: 13px;
        cursor: pointer;
        transition: background 0.15s;
    }
    
    .dropdown-item:hover {
        background: #F3F4F6;
    }
    
    .dropdown-item.active {
        background: #EEF0FF;
        color: #6366F1;
        font-weight: 500;
    }
    
    @keyframes dropdownFadeIn {
        from {
            opacity: 0;
            transform: translateY(-4px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .add-recurring-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        background: #6366F1;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.15s, transform 0.1s;
        white-space: nowrap;
    }
    
    .add-recurring-btn:hover {
        background: #4F46E5;
        transform: translateY(-1px);
    }
    
    .cancel-add-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        background: #F3F4F6;
        color: #374151;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.15s;
    }
    
    .cancel-add-btn:hover {
        background: #E5E7EB;
    }
    
    .inline-add-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px 20px;
        margin-top: 8px;
        background: transparent;
        border: 1px dashed var(--border);
        border-radius: 8px;
        color: var(--text-3);
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.15s;
        width: 100%;
        justify-content: center;
    }
    
    .inline-add-btn:hover {
        background: #F9FAFB;
        border-color: #6366F1;
        color: #6366F1;
    }
    
    .inline-add-btn svg {
        width: 16px;
        height: 16px;
    }
    
    /* Modal Styles */
    .modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
    }
    .modal-backdrop.open {
        display: flex;
    }
    .modal-box {
        background: white;
        border-radius: 12px;
        width: 90%;
        max-width: 500px;
        max-height: 90vh;
        overflow-y: auto;
        animation: modalSlideIn 0.2s ease;
    }
    .modal-title {
        font-size: 18px;
        font-weight: 600;
        padding: 20px 24px;
        border-bottom: 1px solid #E5E7EB;
    }
    .modal-body {
        padding: 24px;
    }
    .modal-footer {
        padding: 16px 24px;
        border-top: 1px solid #E5E7EB;
        display: flex;
        gap: 12px;
        justify-content: flex-end;
    }
    .form-group {
        margin-bottom: 16px;
    }
    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 500;
        color: #374151;
        margin-bottom: 6px;
    }
    .form-control {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        font-size: 13px;
        font-family: inherit;
        transition: border-color 0.15s;
    }
    .form-control:focus {
        outline: none;
        border-color: #6366F1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }
    .form-row {
        display: flex;
        gap: 12px;
    }
    .form-row .form-group {
        flex: 1;
    }
    .btn-cancel {
        padding: 8px 16px;
        background: #F3F4F6;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        color: #374151;
        cursor: pointer;
        transition: all 0.15s;
    }
    .btn-cancel:hover {
        background: #E5E7EB;
    }
    .btn-submit {
        padding: 8px 16px;
        background: #6366F1;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        color: white;
        cursor: pointer;
        transition: all 0.15s;
    }
    .btn-submit:hover {
        background: #4F46E5;
    }
    
    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    </style>
@endpush

@section('content')

    {{-- Flash --}}
    @if(session('success'))
        <div class="task-flash task-flash-ok">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="task-flash task-flash-err">{{ session('error') }}</div>
    @endif

    {{-- Header --}}
    @include('components.tasks.header')

    {{-- Tabs --}}
    @include('components.tasks.tabs', ['active' => 'recurring'])

    {{-- Body --}}
    <div class="task-pg-body">

        <div class="task-list-head">
            <span class="task-list-count">
                {{ $tasks->count() }} recurring task{{ $tasks->count() !== 1 ? 's' : '' }}
            </span>
        </div>

        <div id="recurring-tasks-list">
            @forelse ($tasks as $task)
                <div class="task-row" data-task-id="{{ $task->id }}">
                    {{-- Icon Recurring --}}
                    <div class="task-recur-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M1 4v6h6"/>
                            <path d="M23 20v-6h-6"/>
                            <path d="M20.49 9A9 9 0 005.64 5.64L1 10M23 14l-4.64 4.36A9 9 0 013.51 15"/>
                        </svg>
                    </div>

                    {{-- Info --}}
                    <div class="task-row-info">
                        <div class="task-row-title">{{ $task->title }}</div>
                        <div class="task-row-meta">
                            @if ($task->description)
                                <span>{{ Str::limit($task->description, 50) }}</span>
                            @endif
                            @if ($task->recurrence_type)
                                <span class="task-badge">{{ ucfirst($task->recurrence_type) }}</span>
                            @endif
                            @if ($task->start_date)
                                <span>Starts: {{ \Carbon\Carbon::parse($task->start_date)->format('M d, Y') }}</span>
                            @endif
                            @if ($task->end_date)
                                <span>Ends: {{ \Carbon\Carbon::parse($task->end_date)->format('M d, Y') }}</span>
                            @endif
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="task-row-actions">
                        {{-- Active/Inactive Badge --}}
                        <span class="task-badge {{ $task->is_active ? 'badge-active' : 'badge-inactive' }}">
                            {{ $task->is_active ? 'Active' : 'Inactive' }}
                        </span>
                        
                        {{-- Toggle Active Button --}}
                        <button class="task-action-btn toggle" onclick="toggleRecurringActive({{ $task->id }})" title="{{ $task->is_active ? 'Deactivate' : 'Activate' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M18 10a4 4 0 0 1 4 4v4H2v-4a4 4 0 0 1 4-4h12z"/>
                                <path d="M12 2v8M8 6l4-4 4 4"/>
                            </svg>
                        </button>
                        
                        {{-- Edit Button --}}
                        <button class="task-action-btn edit" onclick="editRecurringTask({{ $task->id }})" title="Edit">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                            </svg>
                        </button>
                        
                        {{-- Delete Button --}}
                        <button class="task-action-btn delete" onclick="deleteRecurringTask({{ $task->id }})" title="Delete">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="3 6 5 6 21 6"/>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                            </svg>
                        </button>
                    </div>
                </div>
            @empty
                <div class="task-row" style="justify-content:center;">
                    <p class="task-empty-msg" style="padding:0;">Belum ada recurring task.</p>
                </div>
            @endforelse
        </div>

        {{-- Inline Add Button --}}
        <div class="inline-add-btn" onclick="showAddRecurringRow()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Add a recurring task...
        </div>

        {{-- Add Recurring Row (Sederhana) --}}
        <div id="add-recurring-row" style="display: none;">
            <div class="add-recurring-row">
                <div class="add-recurring-form">
                    <input type="text" id="new-recurring-title" class="add-recurring-input" placeholder="Task title..." autocomplete="off" style="flex: 2;">
                    <textarea id="new-recurring-desc" class="add-recurring-input" placeholder="Description (optional)" rows="1" style="flex: 2;"></textarea>
                    
                    {{-- Recurrence Type Dropdown --}}
                    <div class="custom-dropdown" id="recurrence-dropdown">
                        <div class="dropdown-trigger" onclick="toggleDropdown('recurrence-dropdown')">
                            <span id="selected-recurrence">Weekly</span>
                            <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </div>
                        <div class="dropdown-menu">
                            <div class="dropdown-item" data-value="daily" onclick="selectRecurrence('daily')">Daily</div>
                            <div class="dropdown-item active" data-value="weekly" onclick="selectRecurrence('weekly')">Weekly</div>
                            <div class="dropdown-item" data-value="monthly" onclick="selectRecurrence('monthly')">Monthly</div>
                        </div>
                    </div>
                    
                    <input type="date" id="new-recurring-start-date" class="add-recurring-input" placeholder="Start date" style="width: auto; flex: 1;">
                    <input type="date" id="new-recurring-end-date" class="add-recurring-input" placeholder="End date (optional)" style="width: auto; flex: 1;">
                    
                    <button class="add-recurring-btn" onclick="createRecurringTask()">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 14.66V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h5.34"></path>
                            <polygon points="18 2 22 6 12 16 8 16 8 12 18 2"></polygon>
                        </svg>
                        Add Task
                    </button>
                    <button class="cancel-add-btn" onclick="cancelAddRecurring()">Cancel</button>
                </div>
            </div>
        </div>

    </div>{{-- end pg-body --}}

    {{-- ── Modal Edit Recurring (Sederhana) ─────────────────── --}}
    <div class="modal-backdrop" id="modal-edit-recurring">
        <div class="modal-box">
            <div class="modal-title">Edit Recurring Task</div>
            <form id="edit-recurring-form">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit-task-id" name="task_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Task Title <span style="color:#EF4444">*</span></label>
                        <input type="text" id="edit-title" name="title" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea id="edit-description" name="description" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Recurrence Type</label>
                        <div class="custom-dropdown" id="edit-recurrence-dropdown">
                            <div class="dropdown-trigger" onclick="toggleDropdown('edit-recurrence-dropdown')">
                                <span id="edit-selected-recurrence">Weekly</span>
                                <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </div>
                            <div class="dropdown-menu">
                                <div class="dropdown-item" data-value="daily" onclick="selectEditRecurrence('daily')">Daily</div>
                                <div class="dropdown-item" data-value="weekly" onclick="selectEditRecurrence('weekly')">Weekly</div>
                                <div class="dropdown-item" data-value="monthly" onclick="selectEditRecurrence('monthly')">Monthly</div>
                            </div>
                        </div>
                        <input type="hidden" id="edit-recurrence-type" name="recurrence_type">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Start Date</label>
                            <input type="date" id="edit-start-date" name="start_date" class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="form-label">End Date</label>
                            <input type="date" id="edit-end-date" name="end_date" class="form-control">
                        </div>
                    </div>

                    <div class="form-group">
                        <label style="display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox" id="edit-is-active" name="is_active" value="1">
                            Active
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('modal-edit-recurring')">
                        Cancel
                    </button>
                    <button type="submit" class="btn-submit">Update Task</button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
<script>
let isAddingRecurring = false;
let activeDropdown = null;

/* ─────────────────────────────────────────
   CUSTOM DROPDOWN FUNCTIONS
───────────────────────────────────────── */
function toggleDropdown(dropdownId) {
    const dropdown = document.getElementById(dropdownId);
    const menu = dropdown.querySelector('.dropdown-menu');
    const trigger = dropdown.querySelector('.dropdown-trigger');
    
    if (activeDropdown && activeDropdown !== dropdown) {
        const prevMenu = activeDropdown.querySelector('.dropdown-menu');
        const prevTrigger = activeDropdown.querySelector('.dropdown-trigger');
        if (prevMenu) prevMenu.classList.remove('open');
        if (prevTrigger) prevTrigger.classList.remove('open');
    }
    
    menu.classList.toggle('open');
    trigger.classList.toggle('open');
    
    if (menu.classList.contains('open')) {
        activeDropdown = dropdown;
    } else if (activeDropdown === dropdown) {
        activeDropdown = null;
    }
}

function closeAllDropdowns() {
    document.querySelectorAll('.dropdown-menu').forEach(menu => {
        menu.classList.remove('open');
    });
    document.querySelectorAll('.dropdown-trigger').forEach(trigger => {
        trigger.classList.remove('open');
    });
    activeDropdown = null;
}

document.addEventListener('click', function(e) {
    if (!e.target.closest('.custom-dropdown')) {
        closeAllDropdowns();
    }
});

/* ─────────────────────────────────────────
   ADD FORM SELECTIONS
───────────────────────────────────────── */
function selectRecurrence(value) {
    document.getElementById('selected-recurrence').textContent = value.charAt(0).toUpperCase() + value.slice(1);
    closeAllDropdowns();
}

/* ─────────────────────────────────────────
   EDIT FORM SELECTIONS
───────────────────────────────────────── */
function selectEditRecurrence(value) {
    const label = value.charAt(0).toUpperCase() + value.slice(1);
    document.getElementById('edit-selected-recurrence').textContent = label;
    document.getElementById('edit-recurrence-type').value = value;
    closeAllDropdowns();
}

/* ─────────────────────────────────────────
   ADD RECURRING TASK
───────────────────────────────────────── */
function showAddRecurringRow() {
    if (isAddingRecurring) return;
    isAddingRecurring = true;
    
    const addRow = document.getElementById('add-recurring-row');
    addRow.style.display = 'block';
    addRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
    setTimeout(() => document.getElementById('new-recurring-title').focus(), 100);
}

function cancelAddRecurring() {
    const addRow = document.getElementById('add-recurring-row');
    addRow.style.display = 'none';
    
    document.getElementById('new-recurring-title').value = '';
    document.getElementById('new-recurring-desc').value = '';
    document.getElementById('new-recurring-start-date').value = '';
    document.getElementById('new-recurring-end-date').value = '';
    document.getElementById('selected-recurrence').textContent = 'Weekly';
    
    isAddingRecurring = false;
}

function createRecurringTask() {
    const title = document.getElementById('new-recurring-title').value.trim();
    
    if (!title) {
        showNotification('error', 'Task title is required');
        document.getElementById('new-recurring-title').focus();
        return;
    }
    
    const startDate = document.getElementById('new-recurring-start-date').value;
    if (!startDate) {
        showNotification('error', 'Start date is required');
        document.getElementById('new-recurring-start-date').focus();
        return;
    }
    
    const addBtn = document.querySelector('.add-recurring-btn');
    const originalText = addBtn.innerHTML;
    addBtn.innerHTML = '<span class="loading-spinner-sm"></span> Creating...';
    addBtn.disabled = true;
    
    const recurrenceType = document.getElementById('selected-recurrence').textContent.toLowerCase();
    
    const formData = {
        title: title,
        description: document.getElementById('new-recurring-desc').value,
        recurrence_type: recurrenceType,
        recurrence_rule: { type: recurrenceType, interval: 1 },
        start_date: startDate,
        end_date: document.getElementById('new-recurring-end-date').value || null,
        is_active: true,
    };
    
    fetch('{{ route("tasks.recurring.store") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(formData)
    })
    .then(async response => {
        const data = await response.json();
        if (!response.ok) {
            if (response.status === 422 && data.errors) {
                const errors = Object.values(data.errors).flat().join(', ');
                throw new Error(errors);
            }
            throw new Error(data.message || 'Failed to create recurring task');
        }
        return data;
    })
    .then(data => {
        if (data.success) {
            showNotification('success', 'Recurring task created successfully');
            setTimeout(() => window.location.reload(), 500);
        } else {
            throw new Error(data.message || 'Failed to create recurring task');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', error.message);
        addBtn.innerHTML = originalText;
        addBtn.disabled = false;
    });
}

/* ─────────────────────────────────────────
   EDIT RECURRING TASK
───────────────────────────────────────── */
function openModal(id) { 
    document.getElementById(id).classList.add('open'); 
}

function closeModal(id) { 
    document.getElementById(id).classList.remove('open'); 
}

document.querySelectorAll('.modal-backdrop').forEach(function(el) {
    el.addEventListener('click', function(e) {
        if (e.target === el) closeModal(el.id);
    });
});

function editRecurringTask(taskId) {
    fetch(`/tasks/recurring/${taskId}/edit`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(async response => {
        const data = await response.json();
        if (!response.ok) throw new Error(data.message);
        return data;
    })
    .then(data => {
        if (data.success) {
            const task = data.task;
            document.getElementById('edit-task-id').value = task.id;
            document.getElementById('edit-title').value = task.title;
            document.getElementById('edit-description').value = task.description || '';
            
            // Set recurrence
            const recurrenceLabel = task.recurrence_type ? 
                task.recurrence_type.charAt(0).toUpperCase() + task.recurrence_type.slice(1) : 'Weekly';
            document.getElementById('edit-selected-recurrence').textContent = recurrenceLabel;
            document.getElementById('edit-recurrence-type').value = task.recurrence_type || 'weekly';
            
            document.getElementById('edit-start-date').value = task.start_date || '';
            document.getElementById('edit-end-date').value = task.end_date || '';
            document.getElementById('edit-is-active').checked = task.is_active ?? true;
            
            openModal('modal-edit-recurring');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', error.message);
    });
}

document.getElementById('edit-recurring-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const taskId = document.getElementById('edit-task-id').value;
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="loading-spinner-sm"></span> Updating...';
    submitBtn.disabled = true;
    
    const formData = {
        title: document.getElementById('edit-title').value,
        description: document.getElementById('edit-description').value,
        recurrence_type: document.getElementById('edit-recurrence-type').value,
        start_date: document.getElementById('edit-start-date').value,
        end_date: document.getElementById('edit-end-date').value || null,
        is_active: document.getElementById('edit-is-active').checked ? 1 : 0,
    };
    
    fetch(`/tasks/recurring/${taskId}`, {
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(formData)
    })
    .then(async response => {
        const data = await response.json();
        if (!response.ok) throw new Error(data.message || 'Update failed');
        return data;
    })
    .then(data => {
        if (data.success) {
            showNotification('success', 'Recurring task updated successfully');
            setTimeout(() => window.location.reload(), 500);
        } else {
            throw new Error(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', error.message);
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});

/* ─────────────────────────────────────────
   TOGGLE ACTIVE STATUS
───────────────────────────────────────── */
function toggleRecurringActive(taskId) {
    fetch(`/tasks/recurring/${taskId}/toggle-active`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(async response => {
        const data = await response.json();
        if (!response.ok) throw new Error(data.message);
        return data;
    })
    .then(data => {
        if (data.success) {
            showNotification('success', data.message);
            setTimeout(() => window.location.reload(), 500);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', error.message);
    });
}

/* ─────────────────────────────────────────
   DELETE RECURRING TASK
───────────────────────────────────────── */
function deleteRecurringTask(taskId) {
    showDeleteConfirmation(taskId);
}

function showDeleteConfirmation(taskId) {
    let modal = document.getElementById('delete-recurring-modal');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'delete-recurring-modal';
        modal.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 10001;
            display: none;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.2s ease;
        `;
        modal.innerHTML = `
            <div style="background: white; border-radius: 12px; width: 90%; max-width: 400px; overflow: hidden; animation: modalSlideIn 0.2s ease;">
                <div style="padding: 24px;">
                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
                        <div style="width: 40px; height: 40px; background: #FEE2E2; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            </svg>
                        </div>
                        <h3 style="font-size: 18px; font-weight: 600; color: #111827;">Delete Recurring Task</h3>
                    </div>
                    <p style="color: #6B7280; margin-bottom: 24px; line-height: 1.5;">
                        Are you sure you want to delete this recurring task? This action cannot be undone.
                    </p>
                    <div style="display: flex; gap: 12px; justify-content: flex-end;">
                        <button onclick="closeDeleteModal()" style="padding: 8px 16px; background: #F3F4F6; border: 1px solid #E5E7EB; border-radius: 8px; font-size: 13px; font-weight: 500; color: #374151; cursor: pointer;">
                            Cancel
                        </button>
                        <button id="confirm-delete-btn" style="padding: 8px 16px; background: #DC2626; border: none; border-radius: 8px; font-size: 13px; font-weight: 500; color: white; cursor: pointer;">
                            Delete Task
                        </button>
                    </div>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
    }
    
    modal.style.display = 'flex';
    modal.dataset.taskId = taskId;
}

function closeDeleteModal() {
    const modal = document.getElementById('delete-recurring-modal');
    if (modal) {
        modal.style.display = 'none';
    }
}

document.addEventListener('click', function(e) {
    if (e.target.id === 'confirm-delete-btn') {
        const modal = document.getElementById('delete-recurring-modal');
        const taskId = modal?.dataset.taskId;
        if (taskId) {
            confirmDeleteRecurring(taskId);
        }
    }
});

function confirmDeleteRecurring(taskId) {
    const confirmBtn = document.getElementById('confirm-delete-btn');
    const originalText = confirmBtn.innerHTML;
    confirmBtn.innerHTML = '<span class="loading-spinner-sm"></span> Deleting...';
    confirmBtn.disabled = true;
    
    fetch(`/tasks/recurring/${taskId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(async response => {
        const data = await response.json();
        if (!response.ok) throw new Error(data.message);
        return data;
    })
    .then(data => {
        if (data.success) {
            showNotification('success', 'Recurring task deleted successfully');
            const row = document.querySelector(`.task-row[data-task-id="${taskId}"]`);
            if (row) {
                row.style.transition = 'opacity 0.2s, transform 0.2s';
                row.style.opacity = '0';
                row.style.transform = 'translateX(8px)';
                setTimeout(() => row.remove(), 200);
            }
            const countSpan = document.querySelector('.task-list-count');
            if (countSpan) {
                const remainingRows = document.querySelectorAll('.task-row:not([style*="display: none"])').length;
                countSpan.textContent = `${remainingRows} recurring task${remainingRows !== 1 ? 's' : ''}`;
            }
            closeDeleteModal();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', error.message);
    })
    .finally(() => {
        confirmBtn.innerHTML = originalText;
        confirmBtn.disabled = false;
    });
}

function showNotification(type, message) {
    const existing = document.querySelector('.task-notification');
    if (existing) existing.remove();
    
    const notification = document.createElement('div');
    notification.className = `task-notification ${type === 'success' ? 'ntf-success' : 'ntf-error'}`;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 12px 20px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        z-index: 10000;
        animation: slideIn 0.3s ease;
        ${type === 'success' 
            ? 'background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0;' 
            : 'background: #FEF2F2; color: #991B1B; border: 1px solid #FECACA;'}
    `;
    notification.innerHTML = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.25s ease forwards';
        setTimeout(() => notification.remove(), 250);
    }, 3000);
}

document.addEventListener('keydown', function(e) {
    if (isAddingRecurring && (e.metaKey || e.ctrlKey) && e.key === 'Enter') {
        e.preventDefault();
        createRecurringTask();
    }
    if (isAddingRecurring && e.key === 'Escape') {
        e.preventDefault();
        cancelAddRecurring();
    }
});

const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    .loading-spinner-sm {
        display: inline-block;
        width: 12px;
        height: 12px;
        border: 2px solid rgba(255,255,255,0.3);
        border-top-color: white;
        border-radius: 50%;
        animation: spin 0.6s linear infinite;
        margin-right: 6px;
    }
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
`;
document.head.appendChild(style);
</script>
@endpush