@extends('layouts.app')
@section('title', 'Kanban')

@push('styles')
    @include('components.tasks.styles')
    <style>
    /* ─── Kanban Board ───────────────────────────── */
    .kanban-board {
        display: flex;
        gap: 14px;
        overflow-x: auto;
        padding-bottom: 16px;
        align-items: flex-start;
    }
    .kanban-board::-webkit-scrollbar { height: 5px; }
    .kanban-board::-webkit-scrollbar-track { background: transparent; }
    .kanban-board::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }

    /* ─── Column ─────────────────────────────────── */
    .kanban-col {
        background: #F3F4F6;
        border-radius: 10px;
        padding: 12px;
        min-width: 280px;
        width: 280px;
        flex-shrink: 0;
        transition: background 0.2s;
        position: relative;
    }
    .kanban-col.drag-over { background: #E5E7EB; }

    .kanban-col-head {
        display: flex; align-items: center;
        justify-content: space-between;
        margin-bottom: 12px; padding: 0 2px;
    }
    .kanban-col-title {
        display: flex; align-items: center; gap: 7px;
        font-size: 13px; font-weight: 600; color: var(--text-1);
    }
    .kanban-col-count {
        font-size: 12px; font-weight: 400;
        color: var(--text-3); margin-left: 2px;
    }
    .kanban-col-menu {
        background: none; border: none; cursor: pointer;
        color: var(--text-3); line-height: 0; padding: 3px;
        border-radius: 4px; transition: background .12s;
        position: relative;
    }
    .kanban-col-menu:hover { background: var(--border); }
    .kanban-col-menu svg { width: 14px; height: 14px; }

    /* ─── Card ───────────────────────────────────── */
    .kanban-card {
        background: var(--card-bg, #fff);
        border: 1px solid var(--border, #ECEEF2);
        border-radius: 9px;
        padding: 12px 13px;
        margin-bottom: 8px;
        cursor: grab;
        transition: box-shadow .15s, transform .15s, opacity .2s;
        position: relative;
    }
    .kanban-card:active { cursor: grabbing; }
    .kanban-card.dragging { opacity: 0.5; cursor: grabbing; }
    .kanban-card:last-child { margin-bottom: 0; }
    .kanban-card:hover { box-shadow: 0 3px 12px rgba(0,0,0,.08); transform: translateY(-1px); }
    .kanban-card.selected {
        outline: 2px solid #6366F1;
        outline-offset: 1px;
    }
    .kanban-card.hidden-by-filter { display: none !important; }

    /* Selection checkbox */
    .kc-select-cb {
        position: absolute;
        top: 10px; right: 10px;
        width: 16px; height: 16px;
        border-radius: 4px;
        border: 2px solid #D1D5DB;
        background: #fff;
        cursor: pointer;
        display: none;
        align-items: center; justify-content: center;
        transition: border-color .15s, background .15s;
        z-index: 2;
    }
    .kanban-col.select-mode .kc-select-cb { display: flex; }
    .kc-select-cb.checked { background: #6366F1; border-color: #6366F1; }
    .kc-select-cb.checked::after {
        content: '';
        width: 5px; height: 8px;
        border: 2px solid #fff;
        border-top: none; border-left: none;
        transform: rotate(45deg) translateY(-1px);
        display: block;
    }
    .kanban-col.select-mode .kanban-card { padding-right: 30px; }

    /* Filter indicator */
    .filter-active-bar {
        display: none;
        font-size: 11px;
        color: #6366F1;
        font-weight: 500;
        padding: 4px 6px;
        background: #EEF0FF;
        border-radius: 6px;
        margin-bottom: 8px;
        align-items: center;
        gap: 6px;
    }
    .filter-active-bar.visible { display: flex; }
    .filter-active-bar .clear-filter {
        margin-left: auto;
        cursor: pointer;
        opacity: .7;
        font-size: 12px;
    }
    .filter-active-bar .clear-filter:hover { opacity: 1; }

    /* Project name */
    .kc-project {
        font-size: 11.5px; font-weight: 600;
        margin-bottom: 5px; cursor: pointer;
    }
    .kc-project.c-blue   { color: #3B82F6; }
    .kc-project.c-teal   { color: #2DD4BF; }
    .kc-project.c-purple { color: #8B5CF6; }
    .kc-project.c-pink   { color: #EC4899; }
    .kc-project.c-amber  { color: #F59E0B; }
    .kc-project.c-green  { color: #10B981; }

    /* Priority badge */
    .kc-priority {
        display: inline-flex; align-items: center;
        padding: 2px 8px; border-radius: 99px;
        font-size: 11px; font-weight: 500;
        white-space: nowrap; cursor: pointer;
        transition: filter .15s;
    }
    .kc-priority:hover { filter: brightness(.95); }
    .kc-high   { background: #FEE2E2; color: #DC2626; }
    .kc-medium { background: #FEF3C7; color: #D97706; }
    .kc-low    { background: #D1FAE5; color: #059669; }
    .kc-none   { background: #F3F4F6; color: var(--text-3, #6B7280); }

    .kc-top {
        display: flex; align-items: center;
        justify-content: space-between; margin-bottom: 5px;
    }
    .kc-title {
        font-size: 13px; font-weight: 500; color: var(--text-1, #111827);
        line-height: 1.4; margin-bottom: 9px; cursor: pointer;
    }
    .kc-title.completed { text-decoration: line-through; color: var(--text-3, #6B7280); }

    .kc-foot {
        display: flex; align-items: center;
        justify-content: space-between;
    }
    .kc-due { font-size: 11.5px; color: var(--text-3, #6B7280); cursor: pointer; }
    .kc-due.overdue { color: #EF4444; font-weight: 500; }

    .kc-avatar {
        width: 24px; height: 24px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 9px; font-weight: 700; color: #fff;
        text-transform: uppercase; cursor: pointer;
        transition: transform .15s;
    }
    .kc-avatar:hover { transform: scale(1.05); }
    .av-teal   { background: #2DD4BF; }
    .av-blue   { background: #3B82F6; }
    .av-purple { background: #8B5CF6; }
    .av-pink   { background: #EC4899; }
    .av-green  { background: #10B981; }
    .av-amber  { background: #F59E0B; }

    .kanban-add-btn {
        display: flex; align-items: center; gap: 5px;
        width: 100%; padding: 7px 4px;
        background: none; border: none; cursor: pointer;
        font-family: 'DM Sans', sans-serif;
        font-size: 12.5px; color: var(--text-3, #6B7280);
        border-radius: 7px; margin-top: 6px;
        transition: background .12s, color .12s;
    }
    .kanban-add-btn:hover { background: var(--border, #ECEEF2); color: var(--text-1, #111827); }
    .kanban-add-btn svg { width: 14px; height: 14px; }

    /* ─── Column Menu Panel ──────────────────────── */
    .col-menu-panel {
        position      : absolute;
        top           : 30px;
        right         : 0;
        z-index       : 9999;
        background    : #fff;
        border        : 0.5px solid #E5E7EB;
        border-radius : 12px;
        box-shadow    : 0 12px 32px rgba(0,0,0,.10), 0 2px 8px rgba(0,0,0,.06);
        width         : 228px;
        padding       : 5px;
        animation     : panelIn .13s cubic-bezier(.22,1,.36,1);
        pointer-events: auto;
    }
    @keyframes panelIn {
        from { opacity: 0; transform: translateY(-6px) scale(.97); }
        to   { opacity: 1; transform: translateY(0)    scale(1); }
    }

    /* ── Section label ── */
    .cmp-section-label {
        font-size      : 10px;
        font-weight    : 700;
        letter-spacing : .07em;
        text-transform : uppercase;
        color          : #C4C9D4;
        padding        : 8px 10px 3px;
    }

    /* ── Menu item ── */
    .cmp-item {
        display     : flex;
        align-items : center;
        gap         : 9px;
        padding     : 7px 10px;
        border-radius: 8px;
        font-size   : 12.5px;
        cursor      : pointer;
        color       : #374151;
        transition  : background .1s;
        user-select : none;
        position    : relative;
    }
    .cmp-item:hover { background: #F5F6FA; }
    .cmp-item.active {
        background : #EEEDFE;
        color      : #534AB7;
        font-weight: 500;
    }
    .cmp-item.danger       { color: #DC2626; }
    .cmp-item.danger:hover { background: #FEF2F2; }

    .cmp-item svg {
        width    : 14px;
        height   : 14px;
        flex-shrink: 0;
        opacity  : .55;
    }
    .cmp-item.active svg { opacity: 1; }

    /* Chevron arrow for items with sub-menu */
    .cmp-item .cmp-arrow {
        margin-left : auto;
        width       : 12px;
        height      : 12px;
        opacity     : .35;
        flex-shrink : 0;
        transition  : transform .18s, opacity .15s;
    }
    .cmp-item.sub-open .cmp-arrow {
        transform : rotate(90deg);
        opacity   : .6;
    }

    /* Active checkmark (appended via JS) */
    .cmp-check {
        margin-left : auto;
        width       : 11px;
        height      : 11px;
        color       : #6366F1;
        flex-shrink : 0;
    }

    .cmp-sep { height: 1px; background: #F3F4F6; margin: 3px 2px; }

    /* ── Sub-list ── */
    .cmp-sub {
        display       : none;
        border-radius : 7px;
        overflow      : hidden;
        background    : #FAFAFA;
        border        : 0.5px solid #F0F0F0;
        margin        : 2px 6px 4px;
        animation     : subIn .12s ease;
    }
    .cmp-sub.open { display: block; }
    @keyframes subIn {
        from { opacity: 0; transform: translateY(-4px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .cmp-sub-item {
        display     : flex;
        align-items : center;
        gap         : 8px;
        padding     : 6px 12px;
        font-size   : 12px;
        cursor      : pointer;
        color       : #374151;
        transition  : background .1s;
    }
    .cmp-sub-item:hover    { background: #F0F1FF; }
    .cmp-sub-item.selected { color: #534AB7; font-weight: 500; }

    .cmp-sub-item .dot {
        width        : 7px;
        height       : 7px;
        border-radius: 50%;
        flex-shrink  : 0;
    }
    .cmp-sub-item .mini-av {
        width           : 18px;
        height          : 18px;
        border-radius   : 50%;
        font-size       : 7.5px;
        font-weight     : 700;
        color           : #fff;
        display         : inline-flex;
        align-items     : center;
        justify-content : center;
        flex-shrink     : 0;
        text-transform  : uppercase;
    }
    .cmp-sub-item .sub-check {
        margin-left : auto;
        width       : 11px;
        height      : 11px;
        color       : #6366F1;
        flex-shrink : 0;
    }

    /* ─── Bulk action bar ────────────────────────── */
    .bulk-action-bar {
        display: none;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        background: #EEF0FF;
        border-radius: 8px;
        margin-bottom: 8px;
        font-size: 12px;
        color: #4F46E5;
        font-weight: 500;
    }
    .bulk-action-bar.visible { display: flex; }
    .bulk-action-bar .bulk-count { margin-right: 4px; }
    .bulk-deselect {
        margin-left: auto;
        cursor: pointer;
        font-size: 12px;
        opacity: .7;
    }
    .bulk-deselect:hover { opacity: 1; }
    
    /* Custom Dropdown for Bulk Actions */
    .bulk-dropdown {
        position: relative;
        display: inline-block;
        margin-left: 8px;
    }
    .bulk-dropdown-btn {
        background: #6366F1;
        color: white;
        padding: 4px 12px;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        cursor: pointer;
        font-weight: 500;
        transition: background 0.2s;
    }
    .bulk-dropdown-btn:hover {
        background: #4F46E5;
    }
    .bulk-dropdown-content {
        display: none;
        position: absolute;
        top: 100%;
        right: 0;
        background-color: white;
        min-width: 180px;
        box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        border-radius: 8px;
        z-index: 1000;
        margin-top: 4px;
        border: 1px solid #E5E7EB;
    }
    .bulk-dropdown-content.show {
        display: block;
        animation: dropdownFade 0.2s ease;
    }
    @keyframes dropdownFade {
        from { opacity: 0; transform: translateY(-8px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .bulk-dropdown-item {
        padding: 8px 12px;
        cursor: pointer;
        font-size: 12px;
        color: #374151;
        transition: background 0.2s;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .bulk-dropdown-item:hover {
        background-color: #F3F4F6;
    }
    .bulk-dropdown-item svg {
        width: 14px;
        height: 14px;
    }
    .bulk-dropdown-divider {
        height: 1px;
        background-color: #E5E7EB;
        margin: 4px 0;
    }

    /* ─── Notification ───────────────────────────── */
    @keyframes slideIn  { from { transform: translateX(110%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    @keyframes slideOut { from { transform: translateX(0); opacity: 1; } to { transform: translateX(110%); opacity: 0; } }
    .task-notification {
        position: fixed; top: 20px; right: 20px;
        padding: 10px 18px; border-radius: 8px;
        font-size: 13px; font-weight: 500;
        z-index: 10000; display: flex; align-items: center; gap: 8px;
        box-shadow: 0 4px 14px rgba(0,0,0,.1);
        animation: slideIn .25s cubic-bezier(.34,1.56,.64,1);
    }
    .ntf-success { background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0; }
    .ntf-error   { background: #FEF2F2; color: #991B1B; border: 1px solid #FECACA; }
    .ntf-info    { background: #DBEAFE; color: #1E40AF; border: 1px solid #93C5FD; }

    @keyframes spin { to { transform: rotate(360deg); } }
    </style>
@endpush

@section('content')

    @if(session('success'))
        <div class="task-flash task-flash-ok">{{ session('success') }}</div>
    @endif

    @include('components.tasks.header', ['btnLabel' => 'New Task', 'btnRoute' => 'tasks.create'])

    {{-- Tambahkan di atas kanban board --}}
    @if($selectedProjectId)
        @php
            $selectedProject = $projects->firstWhere('id', $selectedProjectId);
        @endphp
        <div style="padding: 10px 30px; background: #F3F4F6; border-radius: 8px; display: flex; align-items: center; justify-content: space-between; left: 90px;" >
            <div>
                <span style="font-size: 12px; color: #6B7280;">Showing tasks for project:</span>
                <strong style="font-size: 13px; margin-left: 8px; color: #1F2937;">{{ $selectedProject->name ?? 'Unknown' }}</strong>
            </div>
            <a href="{{ route(request()->route()->getName()) }}?clear_project=1" 
            style="font-size: 12px; color: #6366F1; text-decoration: none; padding: 4px 8px; border-radius: 6px;">
                ✕ Clear filter
            </a>
        </div>
    @endif

    @include('components.tasks.tabs', ['active' => 'kanban'])

    <div class="task-pg-body">
        <div class="kanban-board" id="kanban-board">
            @php
                $projectColors = ['c-blue','c-teal','c-purple','c-pink','c-amber','c-green'];
                $avatarColors  = ['av-teal','av-blue','av-purple','av-pink','av-green','av-amber'];
                $avBgMap = ['av-teal'=>'#2DD4BF','av-blue'=>'#3B82F6','av-purple'=>'#8B5CF6','av-pink'=>'#EC4899','av-green'=>'#10B981','av-amber'=>'#F59E0B'];
            @endphp

            @forelse ($columns as $statusName => $columnTasks)
                @php $statusId = $columnTasks->first()?->status_id ?? 0; @endphp
                <div class="kanban-col"
                     data-status-name="{{ $statusName }}"
                     data-status-id="{{ $statusId }}">

                    <div class="kanban-col-head">
                        <div class="kanban-col-title">
                            {{ $statusName }}
                            <span class="kanban-col-count">{{ $columnTasks->count() }}</span>
                        </div>
                        <button class="kanban-col-menu"
                                onclick="toggleColMenu(this, event)"
                                aria-label="Column options">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <circle cx="5"  cy="12" r="1.2"/>
                                <circle cx="12" cy="12" r="1.2"/>
                                <circle cx="19" cy="12" r="1.2"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Filter active indicator --}}
                    <div class="filter-active-bar" id="filter-bar-{{ $statusId }}">
                        <span id="filter-label-{{ $statusId }}">Filtered</span>
                        <span class="clear-filter" onclick="clearFilter({{ $statusId }})">✕ Clear</span>
                    </div>

                    {{-- Bulk action bar with custom dropdown --}}
                    <div class="bulk-action-bar" id="bulk-bar-{{ $statusId }}">
                        <span class="bulk-count" id="bulk-count-{{ $statusId }}">0 selected</span>
                        <span class="bulk-deselect" onclick="deselectAll({{ $statusId }})">✕</span>
                        <div class="bulk-dropdown">
                            <button class="bulk-dropdown-btn" onclick="toggleBulkDropdown(this, event)">Actions ▼</button>
                            <div class="bulk-dropdown-content" id="bulk-dropdown-{{ $statusId }}">
                                <div class="bulk-dropdown-item" onclick="bulkMoveTasks({{ $statusId }})">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="9 18 15 12 9 6"/>
                                    </svg>
                                    Move to...
                                </div>
                                <div class="bulk-dropdown-item" onclick="bulkUpdatePriority({{ $statusId }})">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/>
                                        <line x1="4" y1="22" x2="4" y2="15"/>
                                    </svg>
                                    Update Priority
                                </div>
                                <div class="bulk-dropdown-divider"></div>
                                <div class="bulk-dropdown-item" onclick="bulkDeleteTasks({{ $statusId }})" style="color: #DC2626;">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6"/>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                    </svg>
                                    Delete Selected
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="kanban-cards" data-status-id="{{ $statusId }}">
                        @foreach ($columnTasks as $task)
                            @php
                                $pName   = strtolower(optional($task->priority)->name ?? 'none');
                                $pClass  = match(true) {
                                    str_contains($pName,'high')   => 'kc-high',
                                    str_contains($pName,'medium') => 'kc-medium',
                                    str_contains($pName,'low')    => 'kc-low',
                                    default                       => 'kc-none',
                                };
                                $pOrder  = match(true) {
                                    str_contains($pName,'high')   => 1,
                                    str_contains($pName,'medium') => 2,
                                    str_contains($pName,'low')    => 3,
                                    default                       => 4,
                                };
                                $pLabel = ucfirst($pName === 'none' ? '—' : $pName);
                                $projColor = $projectColors[$task->id % count($projectColors)];
                                $avColor   = $avatarColors[$task->id % count($avatarColors)];
                                $assignees = $task->assignees ?? collect();
                                $firstAssignee = $assignees->isNotEmpty() ? $assignees->first() : null;
                                $initials = '';
                                if ($firstAssignee && !empty($firstAssignee->name)) {
                                    foreach (explode(' ', trim($firstAssignee->name)) as $part)
                                        if (!empty($part)) $initials .= strtoupper(substr($part,0,1));
                                    $initials = substr($initials,0,2);
                                }
                                $isOverdue   = $task->due_date && $task->due_date->isPast() && is_null($task->completed_at);
                                $isCompleted = !is_null($task->completed_at);
                            @endphp

                            <div class="kanban-card"
                                 data-task-id="{{ $task->id }}"
                                 data-status-id="{{ $task->status_id }}"
                                 data-priority="{{ $pName }}"
                                 data-priority-order="{{ $pOrder }}"
                                 data-assignee="{{ $firstAssignee?->name ?? '' }}"
                                 data-assignee-id="{{ $firstAssignee?->id ?? '' }}"
                                 data-due="{{ $task->due_date?->format('Y-m-d') ?? '' }}"
                                 data-title="{{ $task->title }}"
                                 draggable="true"
                                 ondragstart="dragStart(event)"
                                 ondragend="dragEnd(event)">

                                {{-- Selection checkbox --}}
                                <div class="kc-select-cb" onclick="toggleCardSelect(this, event)"></div>

                                <div class="kc-top">
                                    <span class="kc-project {{ $projColor }}" onclick="editProject({{ $task->id }}, event)">
                                        {{ optional($task->project)->name ?? 'No Project' }}
                                    </span>
                                    <span class="kc-priority {{ $pClass }}" onclick="editPriority({{ $task->id }}, event)">
                                        {{ $pLabel }}
                                    </span>
                                </div>

                                <div class="kc-title {{ $isCompleted ? 'completed' : '' }}"
                                     onclick="editTitle({{ $task->id }}, this)">
                                    {{ $task->title }}
                                </div>

                                <div class="kc-foot">
                                    <span class="kc-due {{ $isOverdue ? 'overdue' : '' }}"
                                          onclick="editDueDate({{ $task->id }}, event)">
                                        {{ $task->due_date ? $task->due_date->format('M d, Y') : 'Set due date' }}
                                    </span>
                                    @if ($firstAssignee)
                                        <div class="kc-avatar {{ $avColor }}"
                                             title="{{ $firstAssignee->name }}"
                                             onclick="editAssignee({{ $task->id }}, event)">{{ $initials }}</div>
                                    @else
                                        <div class="kc-avatar" style="background:#E5E7EB;color:#9CA3AF;cursor:pointer"
                                             onclick="editAssignee({{ $task->id }}, event)">+</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div style="font-size:13px;color:var(--text-3);padding:20px 0;">
                    Belum ada data. Pastikan tabel task_statuses sudah terisi.
                </div>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
<script>
const priorities = @json($priorities ?? []);
const statuses   = @json($statuses   ?? []);
const users      = @json($users      ?? []);
const projects   = @json($projects   ?? []);

// Priority sort order helper
const PRIORITY_ORDER = { high:1, medium:2, low:3, none:4, '—':4 };

let draggedTask   = null;
let activePanel   = null;   // currently open col-menu panel element
let colStates     = {};     // per statusId: { sort, filterAssignee, filterPriority }

/* ═══════════════════════════════════════════
   COLUMN MENU — open / close
═══════════════════════════════════════════ */
function toggleColMenu(btn, event) {
    event.stopPropagation();

    // Close any open panel
    if (activePanel) {
        activePanel.remove();
        activePanel = null;
        if (activePanel === btn._panel) return;
    }

    const col      = btn.closest('.kanban-col');
    const statusId = parseInt(col.dataset.statusId);

    const panel = buildColMenuPanel(col, statusId);
    btn.appendChild(panel);
    btn._panel = panel;
    activePanel = panel;

    // Close on outside click
    setTimeout(() => {
        document.addEventListener('click', function outsideClose(e) {
            if (!panel.contains(e.target)) {
                panel.remove();
                activePanel = null;
                document.removeEventListener('click', outsideClose);
            }
        });
    }, 0);
}

/* ═══════════════════════════════════════════
   BUILD PANEL
═══════════════════════════════════════════ */
function buildColMenuPanel(col, statusId) {
    const state = getColState(statusId);

    const panel = document.createElement('div');
    panel.className = 'col-menu-panel';
    panel.addEventListener('click', e => e.stopPropagation());

    /* ── SORT section ── */
    panel.appendChild(sectionLabel('Sort'));

    const sortOptions = [
        { key:'priority', label:'By priority',  icon:sortIcon() },
        { key:'due',      label:'By due date',   icon:calIcon()  },
        { key:'assignee', label:'By assignee',   icon:userIcon() },
        { key:'title',    label:'By title',      icon:textIcon() },
    ];
    sortOptions.forEach(opt => {
        const isActive = state.sort === opt.key;
        const el = menuItem(opt.icon, opt.label, isActive, false);
        el.dataset.sortKey = opt.key;
        el._sortEl = true;
        el.addEventListener('click', () => {
            applySort(col, statusId, opt.key);
            closePanel();
        });
        panel.appendChild(el);
    });

    panel.appendChild(separator());

    /* ── FILTER section ── */
    panel.appendChild(sectionLabel('Filter'));

    // Filter by Assignee
    const assigneeParent = menuItem(userIcon(), 'By assignee', !!state.filterAssignee, !state.filterAssignee);
    panel.appendChild(assigneeParent);
    const assigneeSub = buildAssigneeSub(col, statusId, state);
    panel.appendChild(assigneeSub);
    assigneeParent.addEventListener('click', () => {
        const isOpen = assigneeSub.classList.contains('open');
        prioritySub.classList.remove('open');
        priorityParent.classList.remove('sub-open');
        assigneeSub.classList.toggle('open', !isOpen);
        assigneeParent.classList.toggle('sub-open', !isOpen);
    });

    // Filter by Priority
    const priorityParent = menuItem(flagIcon(), 'By priority', !!state.filterPriority, !state.filterPriority);
    panel.appendChild(priorityParent);
    const prioritySub = buildPrioritySub(col, statusId, state);
    panel.appendChild(prioritySub);
    priorityParent.addEventListener('click', () => {
        const isOpen = prioritySub.classList.contains('open');
        assigneeSub.classList.remove('open');
        assigneeParent.classList.remove('sub-open');
        prioritySub.classList.toggle('open', !isOpen);
        priorityParent.classList.toggle('sub-open', !isOpen);
    });

    return panel;
}

function closePanel() {
    if (activePanel) { activePanel.remove(); activePanel = null; }
}

/* ── Sub-panels ── */
function buildAssigneeSub(col, statusId, state) {
    const sub = document.createElement('div');
    sub.className = 'cmp-sub';

    const allItem = subItem('All assignees', null, !state.filterAssignee);
    allItem.addEventListener('click', () => {
        applyFilter(col, statusId, 'assignee', null);
        closePanel();
    });
    sub.appendChild(allItem);

    const seen = new Set();
    col.querySelectorAll('.kanban-card').forEach(card => {
        const name = card.dataset.assignee;
        const id   = card.dataset.assigneeId;
        if (name && !seen.has(id)) {
            seen.add(id);
            const avEl   = card.querySelector('.kc-avatar');
            const bgCol  = avEl ? (avEl.style.background || '#9CA3AF') : '#9CA3AF';
            const ini    = name.split(' ').map(w => w[0]).join('').toUpperCase().slice(0, 2);
            const avHtml = `<span class="mini-av" style="background:${bgCol}">${ini}</span>`;
            const item   = subItem(name, null, state.filterAssignee === id, avHtml);
            item.addEventListener('click', () => {
                applyFilter(col, statusId, 'assignee', id);
                closePanel();
            });
            sub.appendChild(item);
        }
    });
    return sub;
}

function buildPrioritySub(col, statusId, state) {
    const sub  = document.createElement('div');
    sub.className = 'cmp-sub';

    const opts = [
        { label:'All',    val:null,     dotColor:'#9CA3AF' },
        { label:'High',   val:'high',   dotColor:'#DC2626' },
        { label:'Medium', val:'medium', dotColor:'#D97706' },
        { label:'Low',    val:'low',    dotColor:'#059669' },
        { label:'None',   val:'none',   dotColor:'#9CA3AF' },
    ];
    opts.forEach(o => {
        const item = subItem(o.label, o.dotColor, state.filterPriority === o.val);
        item.addEventListener('click', () => {
            applyFilter(col, statusId, 'priority', o.val);
            closePanel();
        });
        sub.appendChild(item);
    });
    return sub;
}

/* ── DOM helpers ── */
function sectionLabel(text) {
    const el = document.createElement('div');
    el.className = 'cmp-section-label';
    el.textContent = text;
    return el;
}
function separator() {
    const el = document.createElement('div');
    el.className = 'cmp-sep';
    return el;
}
function menuItem(iconSVG, label, isActive=false, hasArrow=false) {
    const el = document.createElement('div');
    el.className = 'cmp-item' + (isActive ? ' active' : '');
    let html = iconSVG + `<span>${label}</span>`;
    if (isActive) {
        html += `<svg class="cmp-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>`;
    } else if (hasArrow) {
        html += `<svg class="cmp-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>`;
    }
    el.innerHTML = html;
    return el;
}
function subItem(label, dotColor, isSelected, miniAvHtml='') {
    const el = document.createElement('div');
    el.className = 'cmp-sub-item' + (isSelected ? ' selected' : '');
    let inner = '';
    if (miniAvHtml)  inner += miniAvHtml;
    if (dotColor)    inner += `<span class="dot" style="background:${dotColor}"></span>`;
    inner += `<span>${label}</span>`;
    if (isSelected)  inner += `<svg class="sub-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>`;
    el.innerHTML = inner;
    return el;
}

/* ── Icon SVGs ── */
const sortIcon = () => `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M7 12h10M11 18h2"/></svg>`;
const calIcon  = () => `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>`;
const userIcon = () => `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>`;
const textIcon = () => `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="15" y2="12"/><line x1="3" y1="18" x2="18" y2="18"/></svg>`;
const flagIcon = () => `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/></svg>`;
const checkIcon= () => `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>`;
const moveIcon = () => `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>`;

/* ═══════════════════════════════════════════
   STATE MANAGEMENT
═══════════════════════════════════════════ */
function getColState(statusId) {
    if (!colStates[statusId]) colStates[statusId] = { sort:null, filterAssignee:null, filterPriority:null };
    return colStates[statusId];
}

/* ═══════════════════════════════════════════
   SORT
═══════════════════════════════════════════ */
function applySort(col, statusId, sortKey) {
    const state  = getColState(statusId);
    // Toggle off if same
    state.sort   = state.sort === sortKey ? null : sortKey;

    const container = col.querySelector('.kanban-cards');
    const cards     = Array.from(container.querySelectorAll('.kanban-card'));

    cards.sort((a, b) => {
        switch (state.sort) {
            case 'priority':
                return (parseInt(a.dataset.priorityOrder)||4) - (parseInt(b.dataset.priorityOrder)||4);
            case 'due': {
                const da = a.dataset.due || '9999-12-31';
                const db = b.dataset.due || '9999-12-31';
                return da.localeCompare(db);
            }
            case 'assignee':
                return (a.dataset.assignee||'').localeCompare(b.dataset.assignee||'');
            case 'title':
                return (a.dataset.title||'').localeCompare(b.dataset.title||'');
            default:
                return 0;
        }
    });

    cards.forEach(c => container.appendChild(c));
    showNotification('success', state.sort ? `Sorted by ${sortKey}` : 'Sort cleared');
}

/* ═══════════════════════════════════════════
   FILTER
═══════════════════════════════════════════ */
function applyFilter(col, statusId, type, value) {
    const state = getColState(statusId);
    if (type === 'assignee') state.filterAssignee = value;
    if (type === 'priority') state.filterPriority = value;

    col.querySelectorAll('.kanban-card').forEach(card => {
        let show = true;
        if (state.filterAssignee && card.dataset.assigneeId !== state.filterAssignee) show = false;
        if (state.filterPriority && card.dataset.priority    !== state.filterPriority) show = false;
        card.classList.toggle('hidden-by-filter', !show);
    });

    updateFilterBar(col, statusId);
    updateColumnCounts();
}

function updateFilterBar(col, statusId) {
    const state = getColState(statusId);
    const bar   = document.getElementById(`filter-bar-${statusId}`);
    const label = document.getElementById(`filter-label-${statusId}`);
    if (!bar) return;

    const parts = [];
    if (state.filterAssignee) {
        const card = col.querySelector(`.kanban-card[data-assignee-id="${state.filterAssignee}"]`);
        parts.push('Assignee: ' + (card?.dataset.assignee || state.filterAssignee));
    }
    if (state.filterPriority) parts.push('Priority: ' + state.filterPriority);

    if (parts.length) {
        label.textContent = parts.join(' · ');
        bar.classList.add('visible');
    } else {
        bar.classList.remove('visible');
    }
}

function clearFilter(statusId) {
    const col = document.querySelector(`.kanban-col[data-status-id="${statusId}"]`);
    if (!col) return;
    const state = getColState(statusId);
    state.filterAssignee = null;
    state.filterPriority = null;
    col.querySelectorAll('.kanban-card').forEach(c => c.classList.remove('hidden-by-filter'));
    updateFilterBar(col, statusId);
    updateColumnCounts();
}

/* ═══════════════════════════════════════════
   BULK ACTIONS - Fixed
═══════════════════════════════════════════ */
function toggleBulkDropdown(btn, event) {
    event.stopPropagation();
    const dropdown = btn.parentElement.querySelector('.bulk-dropdown-content');
    const isOpen = dropdown.classList.contains('show');
    
    // Close all dropdowns first
    document.querySelectorAll('.bulk-dropdown-content').forEach(d => d.classList.remove('show'));
    
    if (!isOpen) {
        dropdown.classList.add('show');
        // Close dropdown when clicking outside
        setTimeout(() => {
            document.addEventListener('click', function closeDropdown(e) {
                if (!dropdown.contains(e.target) && !btn.contains(e.target)) {
                    dropdown.classList.remove('show');
                    document.removeEventListener('click', closeDropdown);
                }
            });
        }, 0);
    }
}

function toggleCardSelect(cb, event) {
    event.stopPropagation();
    const card     = cb.closest('.kanban-card');
    const col      = card.closest('.kanban-col');
    const statusId = parseInt(col.dataset.statusId);

    cb.classList.toggle('checked');
    card.classList.toggle('selected');
    updateBulkBar(col, statusId);
}

function selectAll(col, statusId) {
    col.classList.add('select-mode');
    col.querySelectorAll('.kanban-card:not(.hidden-by-filter)').forEach(card => {
        const cb = card.querySelector('.kc-select-cb');
        if (cb) { cb.classList.add('checked'); card.classList.add('selected'); }
    });
    updateBulkBar(col, statusId);
}

function deselectAll(statusId) {
    const col = document.querySelector(`.kanban-col[data-status-id="${statusId}"]`);
    if (!col) return;
    col.querySelectorAll('.kanban-card').forEach(card => {
        card.classList.remove('selected');
        const cb = card.querySelector('.kc-select-cb');
        if (cb) cb.classList.remove('checked');
    });
    col.classList.remove('select-mode');
    updateBulkBar(col, statusId);
}

function updateBulkBar(col, statusId) {
    const bar   = document.getElementById(`bulk-bar-${statusId}`);
    const count = document.getElementById(`bulk-count-${statusId}`);
    if (!bar || !count) return;
    const selected = col.querySelectorAll('.kanban-card.selected').length;
    if (selected > 0) {
        bar.classList.add('visible');
        count.textContent = `${selected} selected`;
        col.classList.add('select-mode');
    } else {
        bar.classList.remove('visible');
        col.classList.remove('select-mode');
    }
}

function getSelectedIds(col) {
    return Array.from(col.querySelectorAll('.kanban-card.selected')).map(c => c.dataset.taskId);
}

// New function for bulk move with status selection
async function bulkMoveTasks(statusId) {
    const col = document.querySelector(`.kanban-col[data-status-id="${statusId}"]`);
    if (!col) return;
    
    const selectedCards = col.querySelectorAll('.kanban-card.selected');
    if (selectedCards.length === 0) {
        showNotification('info', 'No tasks selected');
        return;
    }
    
    // Create status selection dropdown
    const statusOptions = Array.from(document.querySelectorAll('.kanban-col')).map(c => ({
        id: parseInt(c.dataset.statusId),
        name: c.dataset.statusName
    }));
    
    const selectedStatus = await showStatusSelectionDialog(statusOptions);
    if (!selectedStatus) return;
    
    let moved = 0;
    for (const card of selectedCards) {
        const taskId = card.dataset.taskId;
        card.style.opacity = '.5';
        try {
            const r = await fetch(`/tasks/${taskId}`, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ status_id: selectedStatus.id }),
            });
            const d = await r.json();
            if (d.success) {
                const targetCol = document.querySelector(`.kanban-cards[data-status-id="${selectedStatus.id}"]`);
                if (targetCol) {
                    targetCol.appendChild(card);
                    card.dataset.statusId = selectedStatus.id;
                    card.style.opacity = '';
                    // Remove selection
                    card.classList.remove('selected');
                    const cb = card.querySelector('.kc-select-cb');
                    if (cb) cb.classList.remove('checked');
                    moved++;
                }
            } else {
                throw new Error(d.message);
            }
        } catch (err) {
            card.style.opacity = '';
            showNotification('error', err.message);
        }
    }
    
    if (moved > 0) {
        updateColumnCounts();
        showNotification('success', `${moved} task${moved !== 1 ? 's' : ''} moved to ${selectedStatus.name}`);
        // Clear selection after moving
        deselectAll(statusId);
    }
}

// Function to show status selection dialog
function showStatusSelectionDialog(statuses) {
    return new Promise((resolve) => {
        const modal = document.createElement('div');
        modal.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10001;
        `;
        
        const dialog = document.createElement('div');
        dialog.style.cssText = `
            background: white;
            border-radius: 12px;
            padding: 20px;
            width: 300px;
            max-width: 90%;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        `;
        
        dialog.innerHTML = `
            <h3 style="margin: 0 0 12px 0; font-size: 16px; font-weight: 600;">Move tasks to...</h3>
            <div style="display: flex; flex-direction: column; gap: 8px; max-height: 300px; overflow-y: auto;">
                ${statuses.map(s => `
                    <div class="status-option" data-status-id="${s.id}" style="
                        padding: 10px;
                        border-radius: 8px;
                        cursor: pointer;
                        transition: background 0.2s;
                        &:hover { background: #F3F4F6; }
                    ">
                        ${s.name}
                    </div>
                `).join('')}
            </div>
            <button id="cancelMove" style="
                margin-top: 16px;
                padding: 8px 16px;
                background: #F3F4F6;
                border: none;
                border-radius: 6px;
                cursor: pointer;
                width: 100%;
            ">Cancel</button>
        `;
        
        modal.appendChild(dialog);
        document.body.appendChild(modal);
        
        const handleSelect = (statusId) => {
            const selected = statuses.find(s => s.id === statusId);
            modal.remove();
            resolve(selected);
        };
        
        const handleCancel = () => {
            modal.remove();
            resolve(null);
        };
        
        dialog.querySelectorAll('.status-option').forEach(opt => {
            opt.addEventListener('click', () => handleSelect(parseInt(opt.dataset.statusId)));
        });
        dialog.querySelector('#cancelMove').addEventListener('click', handleCancel);
        
        modal.addEventListener('click', (e) => {
            if (e.target === modal) handleCancel();
        });
    });
}

// Bulk update priority with selection
async function bulkUpdatePriority(statusId) {
    const col = document.querySelector(`.kanban-col[data-status-id="${statusId}"]`);
    if (!col) return;
    
    const selectedCards = col.querySelectorAll('.kanban-card.selected');
    if (selectedCards.length === 0) {
        showNotification('info', 'No tasks selected');
        return;
    }
    
    // Create priority selection dropdown
    const priorityOptions = [
        { id: null, name: 'None', val: 'none', class: 'kc-none', order: 4 },
        { id: 1, name: 'Low', val: 'low', class: 'kc-low', order: 3 },
        { id: 2, name: 'Medium', val: 'medium', class: 'kc-medium', order: 2 },
        { id: 3, name: 'High', val: 'high', class: 'kc-high', order: 1 }
    ];
    
    const selectedPriority = await showPrioritySelectionDialog(priorityOptions);
    if (!selectedPriority) return;
    
    let updated = 0;
    for (const card of selectedCards) {
        const taskId = card.dataset.taskId;
        card.style.opacity = '.5';
        try {
            const r = await fetch(`/tasks/${taskId}`, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ priority_id: selectedPriority.id }),
            });
            const d = await r.json();
            if (d.success) {
                // Update badge in card
                const badge = card.querySelector('.kc-priority');
                if (badge) {
                    badge.className = `kc-priority ${selectedPriority.class}`;
                    badge.textContent = selectedPriority.name === 'None' ? '—' : selectedPriority.name;
                }
                // Update data attributes
                card.dataset.priority = selectedPriority.val;
                card.dataset.priorityOrder = selectedPriority.order;
                card.style.opacity = '';
                updated++;
            } else {
                throw new Error(d.message);
            }
        } catch (err) {
            card.style.opacity = '';
            showNotification('error', err.message);
        }
    }
    
    if (updated > 0) {
        showNotification('success', `${updated} task${updated !== 1 ? 's' : ''} updated to ${selectedPriority.name}`);
        // Optionally resort if needed
        const state = getColState(statusId);
        if (state.sort === 'priority') {
            applySort(col, statusId, 'priority');
        }
        // Clear selection
        deselectAll(statusId);
    }
}

// Priority selection dialog
function showPrioritySelectionDialog(priorities) {
    return new Promise((resolve) => {
        const modal = document.createElement('div');
        modal.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10001;
        `;
        
        const dialog = document.createElement('div');
        dialog.style.cssText = `
            background: white;
            border-radius: 12px;
            padding: 20px;
            width: 300px;
            max-width: 90%;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        `;
        
        dialog.innerHTML = `
            <h3 style="margin: 0 0 12px 0; font-size: 16px; font-weight: 600;">Update priority to...</h3>
            <div style="display: flex; flex-direction: column; gap: 8px;">
                ${priorities.map(p => `
                    <div class="priority-option" data-priority-id="${p.id}" style="
                        padding: 10px;
                        border-radius: 8px;
                        cursor: pointer;
                        transition: background 0.2s;
                        &:hover { background: #F3F4F6; }
                        display: flex;
                        align-items: center;
                        gap: 10px;
                    ">
                        <span class="${p.class}" style="padding: 2px 8px; border-radius: 99px; font-size: 11px;">${p.name}</span>
                        <span style="font-size: 13px;">${p.name === 'None' ? 'No priority' : `${p.name} priority`}</span>
                    </div>
                `).join('')}
            </div>
            <button id="cancelPriority" style="
                margin-top: 16px;
                padding: 8px 16px;
                background: #F3F4F6;
                border: none;
                border-radius: 6px;
                cursor: pointer;
                width: 100%;
            ">Cancel</button>
        `;
        
        modal.appendChild(dialog);
        document.body.appendChild(modal);
        
        const handleSelect = (priority) => {
            modal.remove();
            resolve(priority);
        };
        
        const handleCancel = () => {
            modal.remove();
            resolve(null);
        };
        
        dialog.querySelectorAll('.priority-option').forEach(opt => {
            const priorityId = parseInt(opt.dataset.priorityId);
            const priority = priorities.find(p => p.id === priorityId);
            opt.addEventListener('click', () => handleSelect(priority));
        });
        dialog.querySelector('#cancelPriority').addEventListener('click', handleCancel);
        
        modal.addEventListener('click', (e) => {
            if (e.target === modal) handleCancel();
        });
    });
}

// Bulk delete tasks
async function bulkDeleteTasks(statusId) {
    const col = document.querySelector(`.kanban-col[data-status-id="${statusId}"]`);
    if (!col) return;
    
    const selectedCards = col.querySelectorAll('.kanban-card.selected');
    if (selectedCards.length === 0) {
        showNotification('info', 'No tasks selected');
        return;
    }
    
    const confirmed = confirm(`Are you sure you want to delete ${selectedCards.length} task(s)? This action cannot be undone.`);
    if (!confirmed) return;
    
    let deleted = 0;
    for (const card of selectedCards) {
        const taskId = card.dataset.taskId;
        card.style.opacity = '.5';
        try {
            const r = await fetch(`/tasks/${taskId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
            });
            const d = await r.json();
            if (d.success) {
                card.remove();
                deleted++;
            } else {
                throw new Error(d.message);
            }
        } catch (err) {
            card.style.opacity = '';
            showNotification('error', err.message);
        }
    }
    
    if (deleted > 0) {
        updateColumnCounts();
        showNotification('success', `${deleted} task${deleted !== 1 ? 's' : ''} deleted`);
        // Clear selection after deletion
        deselectAll(statusId);
    }
}

/* ═══════════════════════════════════════════
   DRAG & DROP - Fixed
═══════════════════════════════════════════ */
function dragStart(event) {
    draggedTask = event.target.closest('.kanban-card');
    if (!draggedTask) return;
    event.dataTransfer.setData('text/plain', draggedTask.dataset.taskId);
    event.dataTransfer.effectAllowed = 'move';
    draggedTask.classList.add('dragging');
}

function dragEnd(event) {
    if (draggedTask) { draggedTask.classList.remove('dragging'); draggedTask = null; }
    document.querySelectorAll('.kanban-col').forEach(c => c.classList.remove('drag-over'));
}

document.querySelectorAll('.kanban-col').forEach(col => {
    col.addEventListener('dragover', e => {
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';
        col.classList.add('drag-over');
    });
    col.addEventListener('dragleave', () => col.classList.remove('drag-over'));
    col.addEventListener('drop', async e => {
        e.preventDefault();
        col.classList.remove('drag-over');
        const taskId = e.dataTransfer.getData('text/plain');
        if (!taskId) return;
        const targetContainer = col.querySelector('.kanban-cards');
        const newStatusId = targetContainer?.dataset.statusId;
        if (!newStatusId) return;
        const card = document.querySelector(`.kanban-card[data-task-id="${taskId}"]`);
        if (!card) return;
        const oldStatusId = card?.dataset.statusId;
        if (oldStatusId === newStatusId) return;
        
        card.style.opacity = '.5';
        targetContainer.appendChild(card);
        updateColumnCounts();
        
        try {
            const r = await fetch(`/tasks/${taskId}`, {
                method: 'PUT',
                headers: { 
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json' 
                },
                body: JSON.stringify({ status_id: parseInt(newStatusId) }),
            });
            const d = await r.json();
            if (d.success) {
                card.dataset.statusId = newStatusId;
                card.style.opacity = '';
                showNotification('success', 'Task moved');
                window.dispatchEvent(new CustomEvent('task-updated', { detail:{ taskId, statusId: newStatusId } }));
                // Update column counts after successful move
                updateColumnCounts();
            } else {
                throw new Error(d.message);
            }
        } catch (err) {
            showNotification('error', err.message);
            // Revert move on error
            const orig = document.querySelector(`.kanban-cards[data-status-id="${oldStatusId}"]`);
            if (orig && card) { 
                orig.appendChild(card); 
                card.style.opacity = ''; 
            }
            updateColumnCounts();
        }
    });
});

function updateColumnCounts() {
    document.querySelectorAll('.kanban-col').forEach(col => {
        const visible = col.querySelectorAll('.kanban-card:not(.hidden-by-filter)').length;
        const total   = col.querySelectorAll('.kanban-card').length;
        const span    = col.querySelector('.kanban-col-count');
        if (span) span.textContent = visible < total ? `${visible}/${total}` : total;
    });
}

/* ═══════════════════════════════════════════
   INLINE EDIT (title — existing behaviour kept)
═══════════════════════════════════════════ */
function editTitle(taskId, element) {
    const originalText = element.textContent.trim();
    const input = document.createElement('input');
    input.type = 'text';
    input.value = originalText;
    input.style.cssText = 'width:100%;border:1px solid #6366F1;border-radius:4px;padding:4px 8px;font-size:13px;font-weight:500;font-family:inherit;background:#fff;outline:none';
    element.replaceWith(input);
    input.focus(); input.select();
    function save() {
        const newText = input.value.trim();
        const s = document.createElement('div');
        s.className = element.className; 
        s.textContent = newText || originalText;
        s.setAttribute('onclick', `editTitle(${taskId}, this)`);
        input.replaceWith(s);
        if (newText !== originalText) updateTaskField(taskId, 'title', newText, s);
    }
    input.addEventListener('blur', save);
    input.addEventListener('keydown', e => {
        if (e.key === 'Enter') save();
        if (e.key === 'Escape') { input.value = originalText; save(); }
    });
}

async function updateTaskField(taskId, field, value, element) {
    const orig = element?.innerHTML;
    if (element) element.style.opacity = '.5';
    try {
        const r = await fetch(`/tasks/${taskId}`, {
            method: 'PUT',
            headers: { 
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json' 
            },
            body: JSON.stringify({ [field]: value }),
        });
        const d = await r.json();
        if (d.success) {
            showNotification('success', 'Task updated');
            window.dispatchEvent(new CustomEvent('task-updated', { detail:{ taskId, [field]: value } }));
        } else {
            throw new Error(d.message);
        }
    } catch (err) {
        showNotification('error', err.message);
        if (element) element.innerHTML = orig;
    } finally {
        if (element) element.style.opacity = '';
    }
}

function editPriority(taskId, e)  { e.stopPropagation(); showNotification('info', 'Click on task to edit priority'); }
function editAssignee(taskId, e)  { e.stopPropagation(); showNotification('info', 'Click on task to edit assignee'); }
function editDueDate(taskId, e)   { e.stopPropagation(); showNotification('info', 'Click on task to edit due date'); }
function editProject(taskId, e)   { e.stopPropagation(); showNotification('info', 'Click on task to edit project'); }

/* ═══════════════════════════════════════════
   NOTIFICATION
═══════════════════════════════════════════ */
function showNotification(type, message) {
    document.querySelectorAll('.task-notification').forEach(n => n.remove());
    const n = document.createElement('div');
    n.className = 'task-notification ' + (type === 'success' ? 'ntf-success' : type === 'error' ? 'ntf-error' : 'ntf-info');
    const icons = {
        success: '<polyline points="20 6 9 17 4 12"/>',
        error:   '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>',
        info:    '<circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12.01" y2="16"/><line x1="12" y1="8" x2="12" y2="12"/>',
    };
    n.innerHTML = `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">${icons[type]||icons.info}</svg>${escapeHtml(message)}`;
    document.body.appendChild(n);
    setTimeout(() => {
        n.style.animation = 'slideOut .25s ease forwards';
        setTimeout(() => n.remove(), 250);
    }, 3000);
}

function escapeHtml(s) {
    return String(s||'').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

/* Sync from table view */
window.addEventListener('task-updated', event => {
    const { taskId, statusId, title } = event.detail;
    if (statusId) {
        const card = document.querySelector(`.kanban-card[data-task-id="${taskId}"]`);
        if (card && card.dataset.statusId != statusId) {
            const target = document.querySelector(`.kanban-cards[data-status-id="${statusId}"]`);
            if (target) { 
                target.appendChild(card); 
                card.dataset.statusId = statusId; 
                updateColumnCounts(); 
            }
        }
    }
    if (title) {
        const el = document.querySelector(`.kanban-card[data-task-id="${taskId}"] .kc-title`);
        if (el) el.textContent = title;
    }
});
</script>
@endpush