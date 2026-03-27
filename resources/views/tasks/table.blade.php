@extends('layouts.app')
@section('title', 'Table Tasks')

@push('styles')
    @include('components.tasks.styles')

    @include('components.tasks.table-style')
@endpush

@section('content')

    {{-- Flash --}}
    @if(session('success'))
        <div class="task-flash task-flash-ok">{{ session('success') }}</div>
    @endif

    {{-- Header --}}
    @include('components.tasks.header', [
        'btnLabel' => 'New Task',
        'btnRoute' => 'tasks.create',
    ])

    {{-- Tambahkan di atas tabel, setelah header --}}
    @if($selectedProjectId)
        @php
            $selectedProject = $projects->firstWhere('id', $selectedProjectId);
        @endphp
        <div style="padding: 10px 30px; background: #F3F4F6; border-radius: 8px; display: flex; align-items: center; justify-content: space-between; left: 90px;">
            <div>
                <span style="font-size: 12px; color: #6B7280;">Showing tasks for project:</span>
                <strong style="font-size: 13px; margin-left: 8px; color: #1F2937;">{{ $selectedProject->name ?? 'Unknown' }}</strong>
            </div>
            <a href="{{ route(request()->route()->getName()) }}?clear_project=1" 
            style="font-size: 12px; color: #6366F1; text-decoration: none; padding: 4px 8px; border-radius: 6px; transition: background 0.2s;"
            onmouseover="this.style.background='#EEF0FF'"
            onmouseout="this.style.background='transparent'">
                ✕ Clear filter
            </a>
        </div>
    @endif

    {{-- Tabs --}}
    @include('components.tasks.tabs', ['active' => 'table'])

    {{-- Body --}}
    <div class="task-pg-body">
        <div class="task-table-wrap">
            <table class="task-table" id="task-table">
                <thead>
                    <tr>
                        <th style="width:44px;"></th>
                        <th>Task</th>
                        <th>Project</th>
                        <th>Assignee</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th style="width:44px;"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tasks as $i => $task)
                        @php
                            $pName  = strtolower(optional($task->priority)->name ?? 'none');
                            $pClass = match(true) {
                                str_contains($pName,'high')   => 'pri-high',
                                str_contains($pName,'medium') => 'pri-medium',
                                str_contains($pName,'low')    => 'pri-low',
                                default                       => 'pri-none',
                            };
                            $pLabel = ucfirst($pName === 'none' ? '—' : $pName);

                            $sName  = optional($task->status)->name ?? '—';
                            $sClass = match(true) {
                                str_contains($sName,'Progress') => 'st-inprogress',
                                str_contains($sName,'Review')   => 'st-review',
                                str_contains($sName,'Done')     => 'st-done',
                                default                         => 'st-todo',
                            };

                            $assignees     = $task->relationLoaded('assignees') ? $task->assignees : collect();
                            $firstAssignee = $assignees->first();
                            $avatarColors  = ['av-teal','av-blue','av-purple','av-pink','av-green','av-amber'];
                            $avatarClass   = $avatarColors[$task->id % 6];
                            $initials = $firstAssignee
                                ? collect(explode(' ', $firstAssignee->name))->map(fn($w) => strtoupper($w[0]))->take(2)->join('')
                                : '?';

                            $isOverdue = $task->due_date && $task->due_date->isPast() && is_null($task->completed_at);
                        @endphp

                        <tr data-task-id="{{ $task->id }}">
                            <td class="text-center">
                                <span class="tbl-rownum">{{ $loop->iteration }}</span>
                                <span class="tbl-check {{ $task->completed_at ? 'checked' : '' }}"
                                      onclick="toggleComplete({{ $task->id }}, event)"></span>
                            </td>
                            <td>
                                <span class="tbl-title {{ $task->completed_at ? 'completed' : '' }}"
                                      ondblclick="editTitle(this, {{ $task->id }})">
                                    {{ $task->title }}
                                </span>
                            </td>
                            <td>
                                <div class="dd-wrap" id="dd-project-{{ $task->id }}">
                                    <div class="dd-trigger"
                                         onclick="openDropdown('project', {{ $task->id }}, event)"
                                         tabindex="0">
                                        <span class="dd-proj-dot"
                                              style="background:{{ $task->project->color ?? '#6366F1' }}"></span>
                                        <span class="project-name">{{ optional($task->project)->name ?? '—' }}</span>
                                        <svg class="dd-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="dd-wrap" id="dd-assignee-{{ $task->id }}">
                                    <div class="dd-trigger"
                                         onclick="openDropdown('assignee', {{ $task->id }}, event)"
                                         tabindex="0">
                                        @if ($firstAssignee)
                                            <div class="tbl-avatar {{ $avatarClass }}">{{ $initials }}</div>
                                            <span class="assignee-name">{{ $firstAssignee->name }}</span>
                                        @else
                                            <span class="assignee-name" style="color:#9CA3AF;">—</span>
                                        @endif
                                        <svg class="dd-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="dd-wrap" id="dd-priority-{{ $task->id }}">
                                    <div class="dd-trigger is-badge tbl-priority {{ $pClass }}"
                                         onclick="openDropdown('priority', {{ $task->id }}, event)"
                                         tabindex="0"
                                         style="border-color: transparent">
                                        <span style="width:5px;height:5px;border-radius:50%;background:currentColor;flex-shrink:0;display:inline-block"></span>
                                        <span class="priority-label">{{ $pLabel }}</span>
                                        <svg class="dd-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="dd-wrap" id="dd-status-{{ $task->id }}">
                                    <div class="dd-trigger is-badge tbl-status {{ $sClass }}"
                                         onclick="openDropdown('status', {{ $task->id }}, event)"
                                         tabindex="0"
                                         style="border-color: transparent">
                                        <span style="width:5px;height:5px;border-radius:50%;background:currentColor;flex-shrink:0;display:inline-block"></span>
                                        <span class="status-label">{{ $sName }}</span>
                                        <svg class="dd-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="dd-wrap" id="dd-due-{{ $task->id }}"
                                     data-value="{{ $task->due_date?->format('Y-m-d') ?? '' }}">
                                    <div class="dd-trigger"
                                         onclick="openDatePicker({{ $task->id }}, event)"
                                         tabindex="0">
                                        @if ($task->due_date)
                                            <span class="tbl-due {{ $isOverdue ? 'overdue' : '' }}">
                                                {{ $task->due_date->format('M d, Y') }}
                                            </span>
                                        @else
                                            <span class="tbl-due" style="color:#C4C9D4;">—</span>
                                        @endif
                                        <svg class="dd-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <button class="tbl-menu"
                                        onclick="openTaskMenu({{ $task->id }}, event)"
                                        title="More options">
                                    <svg viewBox="0 0 24 24" fill="currentColor">
                                        <circle cx="12" cy="5"  r="1.5"/>
                                        <circle cx="12" cy="12" r="1.5"/>
                                        <circle cx="12" cy="19" r="1.5"/>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="tbl-empty">
                                    <div class="tbl-empty-icon">📋</div>
                                    <p class="tbl-empty-text">No tasks yet. Click <strong>New Task</strong> to get started.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            
            {{-- Inline Add Button --}}
            <div class="inline-add-btn" onclick="showAddTaskRow()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Add a new task...
            </div>

            {{-- Add Task Row dengan dropdown custom dan auto-detect project --}}
            <div id="add-task-row" style="display: none; margin-top: 16px; padding: 12px 20px; background: #F9FAFB; border-radius: 8px;">
                <div class="add-task-form">
                    {{-- Title Input --}}
                    <input type="text" id="new-task-title" class="add-task-input" placeholder="Task title..." autocomplete="off" style="flex: 2;">
                    
                    {{-- Project Dropdown (custom) dengan auto-detect dari filter --}}
                    <div class="add-task-wrap" id="add-project-wrap">
                        <div class="add-task-trigger" onclick="openAddDropdown('project', event)" tabindex="0">
                            <span class="add-proj-dot" id="add-project-dot" style="background:{{ $selectedProjectId ? ($selectedProject->color ?? '#6366F1') : '#D1D5DB' }}"></span>
                            <span id="add-project-name">{{ $selectedProjectId ? ($selectedProject->name ?? 'No Project') : 'No Project' }}</span>
                            <svg class="add-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                        </div>
                    </div>
                    
                    {{-- Assignee Dropdown (custom) --}}
                    <div class="add-task-wrap" id="add-assignee-wrap">
                        <div class="add-task-trigger" onclick="openAddDropdown('assignee', event)" tabindex="0">
                            <span style="width:22px;height:22px;border-radius:50%;background:#E5E7EB;flex-shrink:0;display:inline-block"></span>
                            <span id="add-assignee-name">Unassigned</span>
                            <svg class="add-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                        </div>
                    </div>
                    
                    {{-- Priority Dropdown (badge style) --}}
                    <div class="add-task-wrap" id="add-priority-wrap">
                        <div class="add-task-trigger is-badge tbl-priority pri-none" onclick="openAddDropdown('priority', event)" tabindex="0" style="border-color: transparent">
                            <span style="width:5px;height:5px;border-radius:50%;background:currentColor;flex-shrink:0;display:inline-block"></span>
                            <span id="add-priority-name">—</span>
                            <svg class="add-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                        </div>
                    </div>
                    
                    {{-- Status Dropdown (badge style) --}}
                    <div class="add-task-wrap" id="add-status-wrap">
                        <div class="add-task-trigger is-badge tbl-status st-todo" onclick="openAddDropdown('status', event)" tabindex="0" style="border-color: transparent">
                            <span style="width:5px;height:5px;border-radius:50%;background:currentColor;flex-shrink:0;display:inline-block"></span>
                            <span id="add-status-name">To Do</span>
                            <svg class="add-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                        </div>
                    </div>
                    
                    {{-- Due Date Picker --}}
                    <input type="date" id="new-task-due-date" class="add-task-input" style="min-width: 130px;">
                    
                    {{-- Buttons --}}
                    <button class="add-task-btn" onclick="createNewTask()">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 14.66V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h5.34"></path>
                            <polygon points="18 2 22 6 12 16 8 16 8 12 18 2"></polygon>
                        </svg>
                        Add Task
                    </button>
                    <button class="cancel-add-btn" onclick="cancelAddTask()">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    @include('components.tasks.table-js') 
@endpush