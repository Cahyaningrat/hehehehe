<script>
const priorities = @json($priorities ?? []);
const statuses   = @json($statuses   ?? []);
const users      = @json($users      ?? []);
const projects   = @json($projects   ?? []);

// Get selected project ID from PHP filter
const selectedProjectIdFromFilter = {{ $selectedProjectId ?? 'null' }};
const selectedProjectFromFilter = @json($selectedProjectId ? ($selectedProject ?? null) : null);

const chevronSVG = `<svg class="dd-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>`;

let isAddingTask = false;
let selectedProjectId = selectedProjectIdFromFilter; // AUTO DETECT dari filter
let selectedAssigneeId = null;
let selectedPriorityId = null;
let selectedStatusId = '{{ $statuses->firstWhere('name', 'To Do')->id ?? '' }}';
let activeAddDropdown = null;

// Initialize selected project on page load
if (selectedProjectIdFromFilter && selectedProjectFromFilter) {
    document.addEventListener('DOMContentLoaded', function() {
        const projectDot = document.getElementById('add-project-dot');
        const projectName = document.getElementById('add-project-name');
        if (projectDot && projectName) {
            projectDot.style.background = selectedProjectFromFilter.color ?? '#6366F1';
            projectName.textContent = selectedProjectFromFilter.name;
        }
    });
}

/* ─────────────────────────────────────────
   ADD TASK DROPDOWNS (SAMA SEPERTI TABLE)
───────────────────────────────────────── */
function openAddDropdown(type, event) {
    event.stopPropagation();
    
    // Close any open add dropdown
    if (activeAddDropdown) {
        activeAddDropdown.classList.remove('add-open');
        const menu = activeAddDropdown.querySelector('.add-task-menu');
        if (menu) menu.remove();
        activeAddDropdown = null;
    }
    
    let wrap;
    if (type === 'project') wrap = document.getElementById('add-project-wrap');
    else if (type === 'assignee') wrap = document.getElementById('add-assignee-wrap');
    else if (type === 'priority') wrap = document.getElementById('add-priority-wrap');
    else if (type === 'status') wrap = document.getElementById('add-status-wrap');
    if (!wrap) return;
    
    activeAddDropdown = wrap;
    wrap.classList.add('add-open');
    
    const menu = document.createElement('div');
    menu.className = 'add-task-menu';
    menu.addEventListener('click', e => e.stopPropagation());
    
    if (type === 'project') {
        const currentName = document.getElementById('add-project-name').textContent;
        const none = document.createElement('div');
        none.className = 'add-task-item' + (currentName === 'No Project' ? ' active' : '');
        none.innerHTML = `<span class="add-proj-dot" style="background:#D1D5DB"></span><span>No Project</span>`;
        none.addEventListener('click', () => {
            selectedProjectId = null;
            document.getElementById('add-project-dot').style.background = '#D1D5DB';
            document.getElementById('add-project-name').textContent = 'No Project';
            closeAddDropdowns();
        });
        menu.appendChild(none);
        
        projects.forEach(p => {
            const el = document.createElement('div');
            el.className = 'add-task-item' + (p.name === currentName ? ' active' : '');
            el.innerHTML = `<span class="add-proj-dot" style="background:${p.color ?? '#6366F1'}"></span>
                            <span>${escapeHtml(p.name)}</span>`;
            el.addEventListener('click', () => {
                selectedProjectId = p.id;
                document.getElementById('add-project-dot').style.background = p.color ?? '#6366F1';
                document.getElementById('add-project-name').textContent = p.name;
                closeAddDropdowns();
            });
            menu.appendChild(el);
        });
    }
    else if (type === 'assignee') {
        const currentName = document.getElementById('add-assignee-name').textContent;
        const avatarColors = ['av-teal','av-blue','av-purple','av-pink','av-green','av-amber'];
        
        const none = document.createElement('div');
        none.className = 'add-task-item' + (currentName === 'Unassigned' ? ' active' : '');
        none.innerHTML = `<span style="width:22px;height:22px;border-radius:50%;background:#E5E7EB;flex-shrink:0;display:inline-block"></span>
                          <span>Unassigned</span>`;
        none.addEventListener('click', () => {
            selectedAssigneeId = null;
            document.getElementById('add-assignee-name').textContent = 'Unassigned';
            closeAddDropdowns();
        });
        menu.appendChild(none);
        
        users.forEach((u, idx) => {
            const cls = avatarColors[idx % avatarColors.length];
            const ini = u.name.split(' ').map(w => w[0]).join('').toUpperCase().slice(0, 2);
            const el = document.createElement('div');
            el.className = 'add-task-item' + (u.name === currentName ? ' active' : '');
            el.innerHTML = `<span class="add-avatar ${cls}">${ini}</span>
                            <span>${escapeHtml(u.name)}</span>`;
            el.addEventListener('click', () => {
                selectedAssigneeId = u.id;
                document.getElementById('add-assignee-name').textContent = u.name;
                closeAddDropdowns();
            });
            menu.appendChild(el);
        });
    }
    else if (type === 'priority') {
        const current = document.getElementById('add-priority-name').textContent;
        const priorityMap = [
            { id: null, name: '—', cls: 'pri-none' },
            ...priorities.map(p => ({
                id: p.id,
                name: p.name,
                cls: p.name.toLowerCase().includes('high') ? 'pri-high'
                    : p.name.toLowerCase().includes('medium') ? 'pri-medium'
                    : p.name.toLowerCase().includes('low') ? 'pri-low'
                    : 'pri-none',
            }))
        ];
        priorityMap.forEach(opt => {
            const el = document.createElement('div');
            el.className = 'add-task-item' + (opt.name === current ? ' active' : '');
            el.innerHTML = `<span class="tbl-priority ${opt.cls}" style="pointer-events:none">
                                <span style="width:5px;height:5px;border-radius:50%;background:currentColor;flex-shrink:0;display:inline-block"></span>
                                ${escapeHtml(opt.name)}
                            </span>`;
            el.addEventListener('click', () => {
                selectedPriorityId = opt.id;
                const triggerSpan = document.getElementById('add-priority-wrap').querySelector('.add-task-trigger');
                triggerSpan.className = `add-task-trigger is-badge tbl-priority ${opt.cls}`;
                document.getElementById('add-priority-name').textContent = opt.name;
                closeAddDropdowns();
            });
            menu.appendChild(el);
        });
    }
    else if (type === 'status') {
        const current = document.getElementById('add-status-name').textContent;
        statuses.forEach(s => {
            const sClass = s.name.includes('Progress') ? 'st-inprogress'
                : s.name.includes('Review') ? 'st-review'
                : s.name.includes('Done') ? 'st-done'
                : 'st-todo';
            const el = document.createElement('div');
            el.className = 'add-task-item' + (s.name === current ? ' active' : '');
            el.innerHTML = `<span class="tbl-status ${sClass}" style="pointer-events:none">
                                <span style="width:5px;height:5px;border-radius:50%;background:currentColor;flex-shrink:0;display:inline-block"></span>
                                ${escapeHtml(s.name)}
                            </span>`;
            el.addEventListener('click', () => {
                selectedStatusId = s.id;
                const triggerSpan = document.getElementById('add-status-wrap').querySelector('.add-task-trigger');
                triggerSpan.className = `add-task-trigger is-badge tbl-status ${sClass}`;
                document.getElementById('add-status-name').textContent = s.name;
                closeAddDropdowns();
            });
            menu.appendChild(el);
        });
    }
    
    wrap.appendChild(menu);
}

function closeAddDropdowns() {
    if (activeAddDropdown) {
        activeAddDropdown.classList.remove('add-open');
        const menu = activeAddDropdown.querySelector('.add-task-menu');
        if (menu) menu.remove();
        activeAddDropdown = null;
    }
}

// Close dropdowns on outside click
document.addEventListener('click', function(e) {
    if (!e.target.closest('.add-task-wrap')) {
        closeAddDropdowns();
    }
});

function showAddTaskRow() {
    if (isAddingTask) return;
    isAddingTask = true;
    
    const addRow = document.getElementById('add-task-row');
    addRow.style.display = 'block';
    addRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
    setTimeout(() => document.getElementById('new-task-title').focus(), 100);
}

function cancelAddTask() {
    const addRow = document.getElementById('add-task-row');
    addRow.style.display = 'none';
    
    // Reset all fields but keep selected project from filter
    document.getElementById('new-task-title').value = '';
    selectedAssigneeId = null;
    selectedPriorityId = null;
    selectedStatusId = '{{ $statuses->firstWhere('name', 'To Do')->id ?? '' }}';
    document.getElementById('new-task-due-date').value = '';
    
    // Reset UI but keep project from filter
    document.getElementById('add-assignee-name').textContent = 'Unassigned';
    
    const priorityTrigger = document.getElementById('add-priority-wrap').querySelector('.add-task-trigger');
    priorityTrigger.className = 'add-task-trigger is-badge tbl-priority pri-none';
    document.getElementById('add-priority-name').textContent = '—';
    
    const statusTrigger = document.getElementById('add-status-wrap').querySelector('.add-task-trigger');
    statusTrigger.className = 'add-task-trigger is-badge tbl-status st-todo';
    document.getElementById('add-status-name').textContent = 'To Do';
    
    // Reset project back to filter value if exists
    if (selectedProjectIdFromFilter && selectedProjectFromFilter) {
        selectedProjectId = selectedProjectIdFromFilter;
        const projectDot = document.getElementById('add-project-dot');
        const projectName = document.getElementById('add-project-name');
        if (projectDot && projectName) {
            projectDot.style.background = selectedProjectFromFilter.color ?? '#6366F1';
            projectName.textContent = selectedProjectFromFilter.name;
        }
    } else {
        selectedProjectId = null;
        document.getElementById('add-project-dot').style.background = '#D1D5DB';
        document.getElementById('add-project-name').textContent = 'No Project';
    }
    
    isAddingTask = false;
}

function createNewTask() {
    const title = document.getElementById('new-task-title').value.trim();
    
    if (!title) {
        showNotification('error', 'Task title is required');
        document.getElementById('new-task-title').focus();
        return;
    }
    
    const dueDate = document.getElementById('new-task-due-date').value;
    
    // Get current date as start date
    const today = new Date();
    const startDate = today.toISOString().split('T')[0];
    
    const addBtn = document.querySelector('.add-task-btn');
    const originalText = addBtn.innerHTML;
    addBtn.innerHTML = '<span class="loading-spinner-sm"></span> Creating...';
    addBtn.disabled = true;
    
    const taskData = {
        title: title,
        project_id: selectedProjectId || null,
        assignee_id: selectedAssigneeId || null,
        priority_id: selectedPriorityId || null,
        status_id: selectedStatusId || null,
        due_date: dueDate || null,
        start_date: startDate
    };
    
    console.log('Creating task with data:', taskData);
    
    fetch('/tasks', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(taskData)
    })
    .then(async response => {
        const data = await response.json();
        if (!response.ok) {
            if (response.status === 422 && data.errors) {
                const errors = Object.values(data.errors).flat().join(', ');
                throw new Error(errors);
            }
            throw new Error(data.message || 'Failed to create task');
        }
        return data;
    })
    .then(data => {
        if (data.success || data.data) {
            showNotification('success', 'Task created successfully');
            
            // Trigger event untuk refresh timeline
            window.dispatchEvent(new CustomEvent('task-created', { 
                detail: { task: data.data, timestamp: Date.now() }
            }));
            
            // Reset form
            cancelAddTask();
            
            // Reload setelah delay
            setTimeout(() => {
                window.location.reload();
            }, 500);
        } else {
            throw new Error(data.message || 'Failed to create task');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', error.message);
        addBtn.innerHTML = originalText;
        addBtn.disabled = false;
    });
}

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    if (isAddingTask && (e.metaKey || e.ctrlKey) && e.key === 'Enter') {
        e.preventDefault();
        createNewTask();
    }
    if (isAddingTask && e.key === 'Escape') {
        e.preventDefault();
        cancelAddTask();
    }
});

function escapeHtml(str) {
    return String(str || '').replace(/[&<>"']/g, function(m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        if (m === '"') return '&quot;';
        if (m === "'") return '&#39;';
        return m;
    });
}

function showNotification(type, message) {
    // Remove existing notification
    const existing = document.querySelector('.task-notification');
    if (existing) existing.remove();
    
    const notification = document.createElement('div');
    notification.className = `task-notification ${type === 'success' ? 'ntf-success' : 'ntf-error'}`;
    
    // Icon based on type
    const icon = type === 'success' 
        ? '<polyline points="20 6 9 17 4 12"></polyline>'
        : '<circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line>';
    
    notification.innerHTML = `
        <div style="display: flex; align-items: center; gap: 10px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                ${icon}
            </svg>
            <span>${escapeHtml(message)}</span>
        </div>
    `;
    
    notification.style.cssText = `
        position: fixed;
        top: 24px;
        right: 24px;
        padding: 12px 20px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 500;
        z-index: 10002;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        animation: slideIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        ${type === 'success' 
            ? 'background: #ECFDF5; color: #065F46; border-left: 4px solid #10B981;' 
            : 'background: #FEF2F2; color: #991B1B; border-left: 4px solid #EF4444;'}
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.25s ease forwards';
        setTimeout(() => notification.remove(), 250);
    }, 3000);
}

/* ─────────────────────────────────────────
   EDIT TITLE (DOUBLE-CLICK)
───────────────────────────────────────── */
function editTitle(span, taskId) {
    const original = span.textContent.trim();
    const input = document.createElement('input');
    input.type = 'text';
    input.value = original;
    input.className = 'title-inline-input';
    
    span.replaceWith(input);
    input.focus();
    input.select();
    
    function save() {
        const newVal = input.value.trim() || original;
        const newSpan = document.createElement('span');
        newSpan.className = span.className;
        newSpan.textContent = newVal;
        newSpan.setAttribute('ondblclick', `editTitle(this, ${taskId})`);
        
        input.replaceWith(newSpan);
        
        if (newVal !== original) {
            saveField(taskId, 'title', newVal, () => {
                showNotification('success', 'Task title updated');
            });
        }
    }
    
    input.addEventListener('blur', save);
    input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            save();
        }
        if (e.key === 'Escape') {
            input.value = original;
            save();
        }
    });
}

/* ─────────────────────────────────────────
   DROPDOWN SYSTEM
───────────────────────────────────────── */
let activeDropdown = null;

function closeAllDropdowns() {
    if (activeDropdown) {
        activeDropdown.classList.remove('dd-open');
        const menu = activeDropdown.querySelector('.dd-menu');
        if (menu) menu.remove();
        activeDropdown = null;
    }
}

document.addEventListener('click', closeAllDropdowns);

function openDropdown(field, taskId, event) {
    event.stopPropagation();
    const wrap = document.getElementById(`dd-${field}-${taskId}`);
    if (!wrap) return;
    
    if (activeDropdown === wrap) { closeAllDropdowns(); return; }
    closeAllDropdowns();
    
    activeDropdown = wrap;
    wrap.classList.add('dd-open');
    
    const trigger = wrap.querySelector('.dd-trigger');
    const menu = document.createElement('div');
    menu.className = 'dd-menu';
    menu.addEventListener('click', e => e.stopPropagation());
    
    if (field === 'priority') {
        const current = trigger.querySelector('.priority-label')?.textContent?.trim();
        const map = [
            { id: null, name: '—', cls: 'pri-none' },
            ...priorities.map(p => ({
                id: p.id,
                name: p.name,
                cls: p.name.toLowerCase().includes('high') ? 'pri-high'
                    : p.name.toLowerCase().includes('medium') ? 'pri-medium'
                    : p.name.toLowerCase().includes('low') ? 'pri-low'
                    : 'pri-none',
            }))
        ];
        map.forEach(opt => {
            const el = document.createElement('div');
            el.className = 'dd-item' + (opt.name === current ? ' active' : '');
            el.innerHTML = `<span class="tbl-priority ${opt.cls}" style="pointer-events:none">
                                <span style="width:5px;height:5px;border-radius:50%;background:currentColor;flex-shrink:0;display:inline-block"></span>
                                ${escapeHtml(opt.name)}
                            </span>`;
            el.addEventListener('click', () => {
                saveField(taskId, 'priority_id', opt.id, () => {
                    trigger.className = `dd-trigger is-badge tbl-priority ${opt.cls}`;
                    trigger.style.borderColor = 'transparent';
                    const labelSpan = trigger.querySelector('.priority-label');
                    if (labelSpan) labelSpan.textContent = opt.name;
                });
                closeAllDropdowns();
            });
            menu.appendChild(el);
        });
    }
    else if (field === 'status') {
        const current = trigger.querySelector('.status-label')?.textContent?.trim();
        const map = statuses.map(s => ({
            id: s.id,
            name: s.name,
            cls: s.name.includes('Progress') ? 'st-inprogress'
                : s.name.includes('Review') ? 'st-review'
                : s.name.includes('Done') ? 'st-done'
                : 'st-todo',
        }));
        map.forEach(opt => {
            const el = document.createElement('div');
            el.className = 'dd-item' + (opt.name === current ? ' active' : '');
            el.innerHTML = `<span class="tbl-status ${opt.cls}" style="pointer-events:none">
                                <span style="width:5px;height:5px;border-radius:50%;background:currentColor;flex-shrink:0;display:inline-block"></span>
                                ${escapeHtml(opt.name)}
                            </span>`;
            el.addEventListener('click', () => {
                saveField(taskId, 'status_id', opt.id, () => {
                    trigger.className = `dd-trigger is-badge tbl-status ${opt.cls}`;
                    trigger.style.borderColor = 'transparent';
                    const labelSpan = trigger.querySelector('.status-label');
                    if (labelSpan) labelSpan.textContent = opt.name;
                });
                closeAllDropdowns();
            });
            menu.appendChild(el);
        });
    }
    else if (field === 'project') {
        const currentName = trigger.querySelector('.project-name')?.textContent?.trim();
        const none = document.createElement('div');
        none.className = 'dd-item' + (!currentName || currentName === '—' ? ' active' : '');
        none.innerHTML = `<span class="dd-proj-dot" style="background:#D1D5DB"></span><span>— No Project —</span>`;
        none.addEventListener('click', () => {
            saveField(taskId, 'project_id', null, () => {
                trigger.querySelector('.dd-proj-dot').style.background = '#D1D5DB';
                trigger.querySelector('.project-name').textContent = '—';
            });
            closeAllDropdowns();
        });
        menu.appendChild(none);
        
        const sep = document.createElement('div'); sep.className = 'dd-sep';
        menu.appendChild(sep);
        
        projects.forEach(p => {
            const el = document.createElement('div');
            el.className = 'dd-item' + (p.name === currentName ? ' active' : '');
            el.innerHTML = `<span class="dd-proj-dot" style="background:${p.color ?? '#6366F1'}"></span>
                            <span>${escapeHtml(p.name)}</span>`;
            el.addEventListener('click', () => {
                saveField(taskId, 'project_id', p.id, () => {
                    trigger.querySelector('.dd-proj-dot').style.background = p.color ?? '#6366F1';
                    trigger.querySelector('.project-name').textContent = p.name;
                });
                closeAllDropdowns();
            });
            menu.appendChild(el);
        });
    }
    else if (field === 'assignee') {
        const currentName = trigger.querySelector('.assignee-name')?.textContent?.trim();
        const avatarColors = ['av-teal','av-blue','av-purple','av-pink','av-green','av-amber'];
        
        const none = document.createElement('div');
        none.className = 'dd-item' + (!currentName || currentName === '—' ? ' active' : '');
        none.innerHTML = `<span style="width:22px;height:22px;border-radius:50%;background:#E5E7EB;flex-shrink:0;display:inline-block"></span>
                          <span>— Unassigned —</span>`;
        none.addEventListener('click', () => {
            saveField(taskId, 'assignee_id', null, () => {
                trigger.innerHTML = `<span class="assignee-name" style="color:#9CA3AF;">—</span>${chevronSVG}`;
            });
            closeAllDropdowns();
        });
        menu.appendChild(none);
        
        const sep = document.createElement('div'); sep.className = 'dd-sep';
        menu.appendChild(sep);
        
        users.forEach((u, idx) => {
            const cls = avatarColors[idx % avatarColors.length];
            const ini = u.name.split(' ').map(w => w[0]).join('').toUpperCase().slice(0, 2);
            const el = document.createElement('div');
            el.className = 'dd-item' + (u.name === currentName ? ' active' : '');
            el.innerHTML = `<span class="dd-avatar ${cls}">${ini}</span>
                            <span>${escapeHtml(u.name)}</span>`;
            el.addEventListener('click', () => {
                saveField(taskId, 'assignee_id', u.id, () => {
                    trigger.innerHTML = `<div class="tbl-avatar ${cls}">${ini}</div>
                                         <span class="assignee-name">${escapeHtml(u.name)}</span>
                                         ${chevronSVG}`;
                });
                closeAllDropdowns();
            });
            menu.appendChild(el);
        });
    }
    
    wrap.appendChild(menu);
}

/* ─────────────────────────────────────────
   DATE PICKER
───────────────────────────────────────── */
function openDatePicker(taskId, event) {
    event.stopPropagation();
    const wrap = document.getElementById(`dd-due-${taskId}`);
    if (!wrap) return;
    
    if (activeDropdown === wrap) { closeAllDropdowns(); return; }
    closeAllDropdowns();
    
    activeDropdown = wrap;
    wrap.classList.add('dd-open');
    
    const currentVal = wrap.dataset.value ?? '';
    const menu = document.createElement('div');
    menu.className = 'dd-menu';
    menu.style.minWidth = '200px';
    menu.style.padding = '10px';
    menu.addEventListener('click', e => e.stopPropagation());
    
    menu.innerHTML = `
        <p style="font-size:11px;font-weight:600;color:#9CA3AF;text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px">Due date</p>
        <input type="date" id="date-input-${taskId}" value="${currentVal}"
               style="width:100%;padding:6px 8px;border:1px solid #E5E7EB;border-radius:7px;font-size:13px;font-family:inherit;outline:none;transition:border-color .15s">
        <div style="display:flex;gap:6px;margin-top:8px">
            <button onclick="saveDueDate(${taskId})" style="flex:1;padding:6px;background:#6366F1;color:#fff;border:none;border-radius:7px;font-size:12px;font-weight:500;cursor:pointer;">Save</button>
            <button onclick="clearDueDate(${taskId})" style="flex:1;padding:6px;background:#F3F4F6;color:#374151;border:none;border-radius:7px;font-size:12px;font-weight:500;cursor:pointer;">Clear</button>
        </div>`;
    
    wrap.appendChild(menu);
    setTimeout(() => document.getElementById(`date-input-${taskId}`)?.focus(), 50);
}

function saveDueDate(taskId) {
    const input = document.getElementById(`date-input-${taskId}`);
    const val = input?.value ?? '';
    saveField(taskId, 'due_date', val || null, () => {
        const wrap = document.getElementById(`dd-due-${taskId}`);
        if (!wrap) return;
        wrap.dataset.value = val;
        const trigger = wrap.querySelector('.dd-trigger');
        const isChecked = wrap.closest('tr')?.querySelector('.tbl-check')?.classList.contains('checked');
        if (val) {
            const d = new Date(val + 'T00:00:00');
            const formatted = d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
            const overdue = new Date(val) < new Date() && !isChecked;
            trigger.innerHTML = `<span class="tbl-due ${overdue ? 'overdue' : ''}">${formatted}</span>${chevronSVG}`;
        } else {
            trigger.innerHTML = `<span class="tbl-due" style="color:#C4C9D4;">—</span>${chevronSVG}`;
        }
    });
    closeAllDropdowns();
}

function clearDueDate(taskId) {
    saveField(taskId, 'due_date', null, () => {
        const wrap = document.getElementById(`dd-due-${taskId}`);
        if (!wrap) return;
        wrap.dataset.value = '';
        const trigger = wrap.querySelector('.dd-trigger');
        trigger.innerHTML = `<span class="tbl-due" style="color:#C4C9D4;">—</span>${chevronSVG}`;
    });
    closeAllDropdowns();
}

/* ─────────────────────────────────────────
   SAVE FIELD (Generic AJAX)
───────────────────────────────────────── */
function saveField(taskId, field, value, onSuccess) {
    fetch(`/tasks/${taskId}`, {
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        },
        body: JSON.stringify({ [field]: value }),
    })
    .then(async r => {
        const d = await r.json();
        if (!r.ok) throw new Error(d.message);
        return d;
    })
    .then(data => {
        if (data.success) {
            if (typeof onSuccess === 'function') onSuccess();
        } else {
            throw new Error(data.message);
        }
    })
    .catch(err => showNotification('error', err.message));
}

/* ─────────────────────────────────────────
   TOGGLE COMPLETE
───────────────────────────────────────── */
function toggleComplete(taskId, event) {
    event.stopPropagation();
    closeAllDropdowns();
    
    const checkbox = event.target;
    const newState = !checkbox.classList.contains('checked');
    checkbox.style.opacity = '.5';
    
    fetch(`/tasks/${taskId}/toggle-complete`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        },
        body: JSON.stringify({ completed: newState }),
    })
    .then(async r => {
        const d = await r.json();
        if (!r.ok) throw new Error(d.message);
        return d;
    })
    .then(data => {
        if (!data.success) return;
        checkbox.classList.toggle('checked', newState);
        const row = checkbox.closest('tr');
        const titleSpan = row.querySelector('.tbl-title');
        if (titleSpan) titleSpan.classList.toggle('completed', newState);
        
        const dueWrap = row.querySelector('[id^="dd-due-"]');
        if (dueWrap?.dataset.value) {
            const dueSpan = dueWrap.querySelector('.tbl-due');
            if (dueSpan) dueSpan.classList.toggle('overdue', new Date(dueWrap.dataset.value) < new Date() && !newState);
        }
        showNotification('success', data.message);
    })
    .catch(err => showNotification('error', err.message))
    .finally(() => { checkbox.style.opacity = '1'; });
}

/* ─────────────────────────────────────────
   CONTEXT MENU (kebab)
───────────────────────────────────────── */
let taskToDelete = null;

function openTaskMenu(taskId, event) {
    event.stopPropagation();
    closeAllDropdowns();
    document.querySelectorAll('.ctx-menu').forEach(m => m.remove());
    
    const menu = document.createElement('div');
    menu.className = 'ctx-menu';
    menu.innerHTML = `
        <div class="ctx-item danger" onclick="showDeleteModal(${taskId})">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
            Delete task
        </div>`;
    
    const vw = window.innerWidth, vh = window.innerHeight;
    let x = event.clientX, y = event.clientY;
    document.body.appendChild(menu);
    const { offsetWidth: w, offsetHeight: h } = menu;
    if (x + w > vw - 8) x = vw - w - 8;
    if (y + h > vh - 8) y = vh - h - 8;
    menu.style.left = x + 'px';
    menu.style.top = y + 'px';
    
    setTimeout(() => {
        document.addEventListener('click', function close(e) {
            if (!menu.contains(e.target)) { menu.remove(); document.removeEventListener('click', close); }
        });
    }, 0);
}

function showDeleteModal(taskId) {
    taskToDelete = taskId;
    
    // Create modal if it doesn't exist
    let modal = document.getElementById('delete-task-modal');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'delete-task-modal';
        modal.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 10001;
            display: flex;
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
                        <h3 style="font-size: 18px; font-weight: 600; color: #111827;">Delete Task</h3>
                    </div>
                    <p style="color: #6B7280; margin-bottom: 24px; line-height: 1.5;">
                        Are you sure you want to delete this task? This action cannot be undone.
                    </p>
                    <div style="display: flex; gap: 12px; justify-content: flex-end;">
                        <button onclick="closeDeleteModal()" style="padding: 8px 16px; background: #F3F4F6; border: 1px solid #E5E7EB; border-radius: 8px; font-size: 13px; font-weight: 500; color: #374151; cursor: pointer; transition: all 0.15s;">
                            Cancel
                        </button>
                        <button onclick="confirmDeleteTask()" id="confirm-delete-btn" style="padding: 8px 16px; background: #DC2626; border: none; border-radius: 8px; font-size: 13px; font-weight: 500; color: white; cursor: pointer; transition: all 0.15s;">
                            Delete Task
                        </button>
                    </div>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
        
        // Add styles
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
            @keyframes modalSlideIn {
                from { transform: translateY(-20px); opacity: 0; }
                to { transform: translateY(0); opacity: 1; }
            }
        `;
        document.head.appendChild(style);
    }
    
    modal.style.display = 'flex';
}

function closeDeleteModal() {
    const modal = document.getElementById('delete-task-modal');
    if (modal) {
        modal.style.display = 'none';
    }
    taskToDelete = null;
}

function confirmDeleteTask() {
    if (!taskToDelete) return;
    
    const confirmBtn = document.getElementById('confirm-delete-btn');
    const originalText = confirmBtn.innerHTML;
    confirmBtn.innerHTML = '<span class="loading-spinner-sm"></span> Deleting...';
    confirmBtn.disabled = true;
    
    fetch(`/tasks/${taskToDelete}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
    })
    .then(async response => {
        const data = await response.json();
        if (!response.ok) {
            throw new Error(data.message || 'Failed to delete task');
        }
        return data;
    })
    .then(data => {
        if (data.success) {
            showNotification('success', 'Task deleted successfully');
            
            // Remove row from table
            const row = document.querySelector(`tr[data-task-id="${taskToDelete}"]`);
            if (row) {
                row.style.transition = 'opacity 0.2s, transform 0.2s';
                row.style.opacity = '0';
                row.style.transform = 'translateX(8px)';
                setTimeout(() => row.remove(), 200);
            }
            
            closeDeleteModal();
        } else {
            throw new Error(data.message || 'Failed to delete task');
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
</script>