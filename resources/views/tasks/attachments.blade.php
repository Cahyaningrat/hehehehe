@extends('layouts.app')
@section('title', 'Attachments')

@push('styles')
    @include('components.tasks.styles')
    <style>
    /* ─── Attachment Styles ─────────────────── */
    .attachment-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 16px;
        border-bottom: 1px solid var(--border);
        transition: background 0.15s;
        cursor: pointer;
    }
    .attachment-row:hover {
        background: #F9FAFB;
    }
    
    .attachment-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #F3F4F6;
        border-radius: 8px;
        color: #6B7280;
        flex-shrink: 0;
        cursor: pointer;
        transition: transform 0.2s;
    }
    
    .attachment-icon:hover {
        transform: scale(1.05);
    }
    
    .attachment-icon svg {
        width: 20px;
        height: 20px;
    }
    
    .attachment-icon.file-image { color: #10B981; background: #D1FAE5; }
    .attachment-icon.file-pdf { color: #DC2626; background: #FEF2F2; }
    .attachment-icon.file-doc { color: #3B82F6; background: #DBEAFE; }
    .attachment-icon.file-zip { color: #F59E0B; background: #FEF3C7; }
    .attachment-icon.file-other { color: #6B7280; background: #F3F4F6; }
    
    .attachment-info {
        flex: 1;
    }
    
    .attachment-name {
        font-size: 13px;
        font-weight: 500;
        color: #111827;
        margin-bottom: 2px;
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    
    .attachment-meta {
        font-size: 11px;
        color: #6B7280;
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
    }
    
    .attachment-badge {
        padding: 2px 6px;
        border-radius: 10px;
        font-size: 9px;
        font-weight: 500;
        background: #F3F4F6;
        color: #6B7280;
    }
    
    .attachment-task-link {
        color: #6366F1;
        text-decoration: none;
        font-size: 11px;
    }
    
    .attachment-task-link:hover {
        text-decoration: underline;
    }
    
    .attachment-actions {
        display: flex;
        gap: 4px;
        align-items: center;
    }
    
    .attachment-btn {
        background: none;
        border: none;
        cursor: pointer;
        padding: 6px;
        border-radius: 4px;
        color: #9CA3AF;
        transition: all 0.15s;
    }
    
    .attachment-btn:hover {
        background: #F3F4F6;
    }
    
    .attachment-btn.download:hover {
        color: #6366F1;
        background: #EEF0FF;
    }
    
    .attachment-btn.preview:hover {
        color: #10B981;
        background: #D1FAE5;
    }
    
    .attachment-btn.delete:hover {
        color: #EF4444;
        background: #FEE2E2;
    }
    
    .attachment-btn svg {
        width: 14px;
        height: 14px;
    }
    
    /* ─── Preview Modal Styles ─────────────────── */
    .preview-modal {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.85);
        z-index: 10001;
        display: none;
        align-items: center;
        justify-content: center;
        animation: fadeIn 0.2s ease;
    }
    
    .preview-modal-content {
        position: relative;
        max-width: 90vw;
        max-height: 90vh;
        width: 90vw;
        height: 90vh;
        background: white;
        border-radius: 12px;
        overflow: hidden;
        animation: modalSlideIn 0.2s ease;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        display: flex;
        flex-direction: column;
    }
    
    .preview-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
        flex-shrink: 0;
    }
    
    .preview-modal-title {
        font-size: 13px;
        font-weight: 500;
        color: #111827;
        max-width: 500px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    
    .preview-modal-close {
        background: none;
        border: none;
        cursor: pointer;
        padding: 4px;
        border-radius: 4px;
        color: #6B7280;
        transition: all 0.15s;
    }
    
    .preview-modal-close:hover {
        background: #e5e7eb;
        color: #111827;
    }
    
    .preview-modal-body {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #1e293b;
        position: relative;
        overflow: auto;
    }
    
    .preview-image {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
    
    .preview-pdf {
        width: 100%;
        height: 100%;
        border: none;
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
    }
    
    .preview-placeholder {
        text-align: center;
        padding: 40px;
        color: #94a3b8;
    }
    
    .preview-placeholder svg {
        width: 64px;
        height: 64px;
        margin-bottom: 16px;
        stroke: #64748b;
    }
    
    .preview-download-btn {
        position: absolute;
        bottom: 20px;
        right: 20px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        background: #6366F1;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.15s;
        text-decoration: none;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        z-index: 10;
    }
    
    .preview-download-btn:hover {
        background: #4F46E5;
        transform: translateY(-1px);
    }
    
    /* Add Attachment Row Styles */
    .add-attachment-row {
        background: #F9FAFB;
        border-top: 1px solid var(--border);
        padding: 12px 16px;
        margin-top: 6px;
    }
    
    .add-attachment-form {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    .add-attachment-file {
        flex: 2;
        min-width: 180px;
        padding: 6px 10px;
        border: 1px solid #E5E7EB;
        border-radius: 6px;
        font-size: 12px;
        font-family: 'Geist', 'DM Sans', sans-serif;
        background: white;
        cursor: pointer;
    }
    
    .add-attachment-file:focus {
        outline: none;
        border-color: #6366F1;
    }
    
    /* Custom Dropdown Styles */
    .custom-dropdown {
        position: relative;
        display: inline-flex;
        min-width: 180px;
    }
    
    .dropdown-trigger {
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 6px 10px;
        background: white;
        border: 1px solid #E5E7EB;
        border-radius: 6px;
        font-size: 12px;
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
        width: 10px;
        height: 10px;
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
        font-size: 12px;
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
    
    .add-attachment-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        background: #6366F1;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.15s, transform 0.1s;
        white-space: nowrap;
    }
    
    .add-attachment-btn:hover {
        background: #4F46E5;
        transform: translateY(-1px);
    }
    
    .cancel-add-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        background: #F3F4F6;
        color: #374151;
        border: 1px solid #E5E7EB;
        border-radius: 6px;
        font-size: 12px;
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
        gap: 6px;
        padding: 8px 16px;
        margin-top: 6px;
        background: transparent;
        border: 1px dashed var(--border);
        border-radius: 6px;
        color: var(--text-3);
        font-size: 12px;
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
        width: 14px;
        height: 14px;
    }
    
    .file-name-preview {
        font-size: 11px;
        color: #10B981;
        background: #D1FAE5;
        padding: 4px 8px;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    
    /* Delete Modal Styles */
    .delete-modal {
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
    }
    
    .delete-modal-content {
        background: white;
        border-radius: 12px;
        width: 90%;
        max-width: 380px;
        overflow: hidden;
        animation: modalSlideIn 0.2s ease;
    }
    
    .delete-modal-header {
        padding: 20px 24px;
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid #E5E7EB;
    }
    
    .delete-modal-icon {
        width: 36px;
        height: 36px;
        background: #FEE2E2;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .delete-modal-icon svg {
        width: 18px;
        height: 18px;
        stroke: #DC2626;
    }
    
    .delete-modal-title {
        font-size: 16px;
        font-weight: 600;
        color: #111827;
    }
    
    .delete-modal-body {
        padding: 20px 24px;
        color: #6B7280;
        font-size: 13px;
        line-height: 1.5;
    }
    
    .delete-modal-footer {
        padding: 16px 24px;
        border-top: 1px solid #E5E7EB;
        display: flex;
        gap: 12px;
        justify-content: flex-end;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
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
    @include('components.tasks.header', [
        'title' => 'Attachments',
        'subtitle' => 'Manage files attached to tasks',
    ])

    {{-- Tabs --}}
    @include('components.tasks.tabs', ['active' => 'attachments'])

    {{-- Body --}}
    <div class="task-pg-body">

        <div class="task-list-head">
            <span class="task-list-count">
                {{ $attachments->count() }} attachment{{ $attachments->count() !== 1 ? 's' : '' }}
            </span>
        </div>

        <div id="attachments-list">
            @forelse ($attachments as $attachment)
                    <div class="attachment-row" 
                        data-attachment-id="{{ $attachment->id }}" 
                        data-attachment-path="{{ $attachment->public_url }}" 
                        data-attachment-mime="{{ $attachment->mime_type }}" 
                        data-attachment-name="{{ $attachment->original_filename }}">
                    <div class="attachment-icon {{ $attachment->icon_class }}" onclick="previewAttachment({{ $attachment->id }}, '{{ addslashes($attachment->original_filename) }}', '{{ $attachment->mime_type }}', '{{ Storage::url($attachment->path) }}')">
                        @if($attachment->is_image)
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="2" y="2" width="20" height="20" rx="2"/>
                                <circle cx="8.5" cy="8.5" r="2.5"/>
                                <path d="M21 15l-5-4-3 3-4-4-5 5"/>
                            </svg>
                        @elseif($attachment->is_pdf)
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <polyline points="14 2 14 8 20 8"/>
                                <path d="M9 13h6M9 17h6"/>
                            </svg>
                        @elseif($attachment->is_doc)
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M4 4h16v16H4z"/>
                                <line x1="8" y1="8" x2="16" y2="8"/>
                                <line x1="8" y1="12" x2="16" y2="12"/>
                                <line x1="8" y1="16" x2="12" y2="16"/>
                            </svg>
                        @else
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/>
                                <polyline points="13 2 13 9 20 9"/>
                            </svg>
                        @endif
                    </div>

                    <div class="attachment-info" onclick="previewAttachment({{ $attachment->id }}, '{{ addslashes($attachment->original_filename) }}', '{{ $attachment->mime_type }}', '{{ Storage::url($attachment->path) }}')">
                        <div class="attachment-name">
                            {{ $attachment->original_filename }}
                            <span class="attachment-badge">{{ strtoupper($attachment->extension) }}</span>
                            <span class="attachment-badge">{{ $attachment->size_formatted }}</span>
                        </div>
                        <div class="attachment-meta">
                            <span>Uploaded by {{ $attachment->user->name ?? 'Unknown' }}</span>
                            <span>&bull;</span>
                            <span>{{ $attachment->created_at->diffForHumans() }}</span>
                            @if($attachment->task)
                                <span>&bull;</span>
                                <span>
                                    <a href="{{ route('tasks.table') }}?task={{ $attachment->task_id }}" class="attachment-task-link" onclick="event.stopPropagation()">
                                        {{ $attachment->task->title }}
                                    </a>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="attachment-actions">
                        <button class="attachment-btn preview" onclick="previewAttachment({{ $attachment->id }}, '{{ addslashes($attachment->original_filename) }}', '{{ $attachment->mime_type }}', '{{ Storage::url($attachment->path) }}')" title="Preview">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                        <a href="{{ route('tasks.attachments.download', $attachment->id) }}" 
                           class="attachment-btn download" 
                           target="_blank"
                           title="Download"
                           onclick="event.stopPropagation()">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="7 10 12 15 17 10"/>
                                <line x1="12" y1="15" x2="12" y2="3"/>
                            </svg>
                        </a>
                        <button class="attachment-btn delete" onclick="showDeleteModal({{ $attachment->id }}, '{{ addslashes($attachment->original_filename) }}')" title="Delete">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="3 6 5 6 21 6"/>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                            </svg>
                        </button>
                    </div>
                </div>
            @empty
                <div class="attachment-row" style="justify-content:center;">
                    <div style="text-align: center; padding: 40px 20px;">
                        <div style="width: 48px; height: 48px; margin: 0 auto 12px; background: #F3F4F6; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#9CA3AF" stroke-width="1.8">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="17 8 12 3 7 8"/>
                                <line x1="12" y1="3" x2="12" y2="15"/>
                            </svg>
                        </div>
                        <p class="task-empty-msg" style="margin-top: 0; font-size: 13px;">No attachments yet.</p>
                        <p style="font-size: 11px; color: #9CA3AF;">Click "Add attachment" to add files to your tasks.</p>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Inline Add Button --}}
        <div class="inline-add-btn" onclick="showAddAttachmentRow()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Add attachment...
        </div>

        {{-- Add Attachment Row (Inline) --}}
        <div id="add-attachment-row" style="display: none;">
            <div class="add-attachment-row">
                <div class="add-attachment-form">
                    <input type="file" id="new-attachment-file" class="add-attachment-file" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.zip,.txt">
                    
                    {{-- Custom Dropdown for Task Selection --}}
                    <div class="custom-dropdown" id="task-dropdown">
                        <div class="dropdown-trigger" onclick="toggleTaskDropdown()">
                            <span id="selected-task">Select task...</span>
                            <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </div>
                        <div class="dropdown-menu" id="task-dropdown-menu">
                            @foreach($tasks ?? [] as $task)
                                <div class="dropdown-item" data-task-id="{{ $task->id }}" data-task-title="{{ $task->title }}" onclick="selectTask({{ $task->id }}, '{{ addslashes($task->title) }}')">
                                    {{ $task->title }} ({{ $task->project->name ?? 'No Project' }})
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <input type="hidden" id="selected-task-id">
                    
                    <div id="file-preview" style="display: none;" class="file-name-preview"></div>
                    <button class="add-attachment-btn" onclick="uploadNewAttachment()">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 14.66V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h5.34"></path>
                            <polygon points="18 2 22 6 12 16 8 16 8 12 18 2"></polygon>
                        </svg>
                        Upload
                    </button>
                    <button class="cancel-add-btn" onclick="cancelAddAttachment()">Cancel</button>
                </div>
            </div>
        </div>

    </div>

    {{-- Preview Modal --}}
    <div id="preview-modal" class="preview-modal">
        <div class="preview-modal-content">
            <div class="preview-modal-header">
                <span class="preview-modal-title" id="preview-title">Loading...</span>
                <button class="preview-modal-close" onclick="closePreviewModal()">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 6L6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="preview-modal-body" id="preview-body">
                <div class="preview-placeholder">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <p>Loading preview...</p>
                </div>
            </div>
            <a id="preview-download-btn" class="preview-download-btn" href="#" download>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/>
                    <line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                Download
            </a>
        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div id="delete-modal" class="delete-modal">
        <div class="delete-modal-content">
            <div class="delete-modal-header">
                <div class="delete-modal-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    </svg>
                </div>
                <h3 class="delete-modal-title">Delete Attachment</h3>
            </div>
            <div class="delete-modal-body">
                Are you sure you want to delete "<span id="delete-filename"></span>"? This action cannot be undone.
            </div>
            <div class="delete-modal-footer">
                <button onclick="closeDeleteModal()" style="padding: 6px 14px; background: #F3F4F6; border: 1px solid #E5E7EB; border-radius: 6px; font-size: 12px; font-weight: 500; cursor: pointer;">Cancel</button>
                <button id="confirm-delete-btn" style="padding: 6px 14px; background: #DC2626; border: none; border-radius: 6px; font-size: 12px; font-weight: 500; color: white; cursor: pointer;">Delete</button>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
let selectedFile = null;
let isAddingAttachment = false;
let activeDropdown = null;
let deleteAttachmentId = null;
let currentPreviewUrl = null;

/* ─────────────────────────────────────────
/* ─────────────────────────────────────────
   PREVIEW FUNCTION (Untuk Localhost)
───────────────────────────────────────── */
function previewAttachment(attachmentId, filename, mimeType, fileUrl) {
    const modal = document.getElementById('preview-modal');
    const title = document.getElementById('preview-title');
    const body = document.getElementById('preview-body');
    const downloadBtn = document.getElementById('preview-download-btn');
    
    title.textContent = filename;
    downloadBtn.href = fileUrl;
    downloadBtn.download = filename;
    
    // Clear previous content
    body.innerHTML = '<div class="preview-placeholder"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg><p>Loading preview...</p></div>';
    
    // For images
    if (mimeType.startsWith('image/')) {
        const img = document.createElement('img');
        img.src = fileUrl;
        img.className = 'preview-image';
        img.alt = filename;
        img.onload = () => {
            body.innerHTML = '';
            body.appendChild(img);
        };
        img.onerror = () => {
            body.innerHTML = '<div class="preview-placeholder"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4v16h16V4H4z"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="12" y1="4" x2="12" y2="20"/></svg><p>Failed to load image</p></div>';
        };
    } 
    // For PDFs - use direct embed (browser built-in)
    else if (mimeType === 'application/pdf') {
        const embed = document.createElement('embed');
        embed.src = fileUrl;
        embed.type = 'application/pdf';
        embed.style.width = '100%';
        embed.style.height = '100%';
        
        body.innerHTML = '';
        body.appendChild(embed);
        
        // Tambahkan tombol untuk membuka di tab baru
        const openNewTabBtn = document.createElement('button');
        openNewTabBtn.style.cssText = 'position: absolute; bottom: 20px; right: 20px; background: #1f2937; border: none; border-radius: 6px; padding: 6px 12px; font-size: 11px; color: #fff; cursor: pointer; display: flex; align-items: center; gap: 6px; z-index: 10;';
        openNewTabBtn.innerHTML = '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg> Open in new tab';
        openNewTabBtn.onclick = () => {
            window.open(fileUrl, '_blank');
        };
        body.appendChild(openNewTabBtn);
    }
    // For Office files (doc, docx, xls, xlsx, ppt, pptx) - show download message
    else if (mimeType.includes('word') || 
             mimeType.includes('excel') || 
             mimeType.includes('powerpoint') ||
             mimeType === 'application/msword' || 
             mimeType === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' ||
             mimeType === 'application/vnd.ms-excel' ||
             mimeType === 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' ||
             mimeType === 'application/vnd.ms-powerpoint' ||
             mimeType === 'application/vnd.openxmlformats-officedocument.presentationml.presentation') {
        
        body.innerHTML = `<div class="preview-placeholder">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
            </svg>
            <p>Preview not available for Office files</p>
            <p style="font-size: 11px; margin-top: 8px;">
                <a href="${fileUrl}" target="_blank" style="color: #60a5fa;">Click here to download</a>
            </p>
        </div>`;
    }
    // For text files
    else if (mimeType.startsWith('text/')) {
        fetch(fileUrl)
            .then(response => response.text())
            .then(text => {
                const pre = document.createElement('pre');
                pre.style.cssText = 'margin: 0; padding: 16px; font-size: 12px; font-family: monospace; white-space: pre-wrap; word-wrap: break-word; color: #f1f5f9; background: #0f172a; overflow: auto; max-height: 100%;';
                pre.textContent = text;
                body.innerHTML = '';
                body.appendChild(pre);
            })
            .catch(() => {
                body.innerHTML = '<div class="preview-placeholder"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4v16h16V4H4z"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="12" y1="4" x2="12" y2="20"/></svg><p>Failed to load text file</p></div>';
            });
    }
    // For other files
    else {
        body.innerHTML = `<div class="preview-placeholder">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/>
                <polyline points="13 2 13 9 20 9"/>
            </svg>
            <p>Preview not available for this file type</p>
            <p style="font-size: 11px; margin-top: 8px;">Click download to view the file</p>
        </div>`;
    }
    
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closePreviewModal() {
    const modal = document.getElementById('preview-modal');
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

/* ─────────────────────────────────────────
   CUSTOM DROPDOWN FUNCTIONS
───────────────────────────────────────── */
function toggleTaskDropdown() {
    const menu = document.getElementById('task-dropdown-menu');
    const trigger = document.querySelector('#task-dropdown .dropdown-trigger');
    
    if (activeDropdown && activeDropdown !== menu) {
        document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.remove('open'));
        document.querySelectorAll('.dropdown-trigger').forEach(t => t.classList.remove('open'));
    }
    
    menu.classList.toggle('open');
    trigger.classList.toggle('open');
    
    if (menu.classList.contains('open')) {
        activeDropdown = menu;
    } else {
        activeDropdown = null;
    }
}

function selectTask(taskId, taskTitle) {
    document.getElementById('selected-task-id').value = taskId;
    document.getElementById('selected-task').textContent = taskTitle;
    
    document.querySelectorAll('#task-dropdown-menu .dropdown-item').forEach(item => {
        item.classList.remove('active');
        if (item.dataset.taskId == taskId) {
            item.classList.add('active');
        }
    });
    
    closeTaskDropdown();
}

function closeTaskDropdown() {
    const menu = document.getElementById('task-dropdown-menu');
    const trigger = document.querySelector('#task-dropdown .dropdown-trigger');
    menu.classList.remove('open');
    trigger.classList.remove('open');
    activeDropdown = null;
}

document.addEventListener('click', function(e) {
    if (!e.target.closest('#task-dropdown')) {
        closeTaskDropdown();
    }
});

/* ─────────────────────────────────────────
   ADD ATTACHMENT
───────────────────────────────────────── */
function showAddAttachmentRow() {
    if (isAddingAttachment) return;
    isAddingAttachment = true;
    
    const addRow = document.getElementById('add-attachment-row');
    addRow.style.display = 'block';
    addRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function cancelAddAttachment() {
    const addRow = document.getElementById('add-attachment-row');
    addRow.style.display = 'none';
    
    document.getElementById('new-attachment-file').value = '';
    document.getElementById('selected-task-id').value = '';
    document.getElementById('selected-task').textContent = 'Select task...';
    document.getElementById('file-preview').style.display = 'none';
    document.getElementById('file-preview').innerHTML = '';
    selectedFile = null;
    
    document.querySelectorAll('#task-dropdown-menu .dropdown-item').forEach(item => {
        item.classList.remove('active');
    });
    
    isAddingAttachment = false;
}

document.getElementById('new-attachment-file').addEventListener('change', function(e) {
    if (this.files.length > 0) {
        selectedFile = this.files[0];
        
        if (selectedFile.size > 10 * 1024 * 1024) {
            showNotification('error', 'File too large. Maximum size is 10MB.');
            this.value = '';
            selectedFile = null;
            document.getElementById('file-preview').style.display = 'none';
            return;
        }
        
        const preview = document.getElementById('file-preview');
        preview.innerHTML = `📎 ${selectedFile.name} (${(selectedFile.size / 1024).toFixed(2)} KB)`;
        preview.style.display = 'inline-flex';
        
        showNotification('success', `File selected: ${selectedFile.name}`);
    } else {
        selectedFile = null;
        document.getElementById('file-preview').style.display = 'none';
    }
});

function uploadNewAttachment() {
    if (!selectedFile) {
        showNotification('error', 'Please select a file to upload');
        return;
    }
    
    const taskId = document.getElementById('selected-task-id').value;
    if (!taskId) {
        showNotification('error', 'Please select a task to attach the file to');
        return;
    }
    
    const uploadBtn = document.querySelector('.add-attachment-btn');
    const originalText = uploadBtn.innerHTML;
    uploadBtn.innerHTML = '<span class="loading-spinner-sm"></span> Uploading...';
    uploadBtn.disabled = true;
    
    const formData = new FormData();
    formData.append('file', selectedFile);
    formData.append('task_id', taskId);
    
    fetch('{{ route("tasks.attachments.store") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(async response => {
        const data = await response.json();
        if (!response.ok) throw new Error(data.message || 'Upload failed');
        return data;
    })
    .then(data => {
        if (data.success) {
            showNotification('success', 'File uploaded successfully');
            setTimeout(() => window.location.reload(), 500);
        } else {
            throw new Error(data.message || 'Upload failed');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', error.message);
        uploadBtn.innerHTML = originalText;
        uploadBtn.disabled = false;
    });
}

/* ─────────────────────────────────────────
   DELETE ATTACHMENT
───────────────────────────────────────── */
function showDeleteModal(attachmentId, filename) {
    deleteAttachmentId = attachmentId;
    document.getElementById('delete-filename').textContent = filename;
    document.getElementById('delete-modal').style.display = 'flex';
}

function closeDeleteModal() {
    document.getElementById('delete-modal').style.display = 'none';
    deleteAttachmentId = null;
}

document.getElementById('confirm-delete-btn').addEventListener('click', function() {
    if (deleteAttachmentId) {
        confirmDeleteAttachment(deleteAttachmentId);
    }
});

function confirmDeleteAttachment(attachmentId) {
    const confirmBtn = document.getElementById('confirm-delete-btn');
    const originalText = confirmBtn.innerHTML;
    confirmBtn.innerHTML = '<span class="loading-spinner-sm"></span> Deleting...';
    confirmBtn.disabled = true;
    
    fetch(`{{ url('tasks/attachments') }}/${attachmentId}`, {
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
            showNotification('success', 'Attachment deleted successfully');
            const row = document.querySelector(`.attachment-row[data-attachment-id="${attachmentId}"]`);
            if (row) {
                row.style.transition = 'opacity 0.2s, transform 0.2s';
                row.style.opacity = '0';
                row.style.transform = 'translateX(8px)';
                setTimeout(() => row.remove(), 200);
            }
            const countSpan = document.querySelector('.task-list-count');
            if (countSpan) {
                const remaining = document.querySelectorAll('.attachment-row:not([style*="display: none"])').length;
                countSpan.textContent = `${remaining} attachment${remaining !== 1 ? 's' : ''}`;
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

/* ─────────────────────────────────────────
   NOTIFICATION
───────────────────────────────────────── */
function showNotification(type, message) {
    const existing = document.querySelector('.task-notification');
    if (existing) existing.remove();
    
    const notification = document.createElement('div');
    notification.className = `task-notification ${type === 'success' ? 'ntf-success' : 'ntf-error'}`;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 12px;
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

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    if (isAddingAttachment && (e.metaKey || e.ctrlKey) && e.key === 'Enter') {
        e.preventDefault();
        uploadNewAttachment();
    }
    if (isAddingAttachment && e.key === 'Escape') {
        e.preventDefault();
        cancelAddAttachment();
    }
    if (e.key === 'Escape' && document.getElementById('delete-modal').style.display === 'flex') {
        closeDeleteModal();
    }
    if (e.key === 'Escape' && document.getElementById('preview-modal').style.display === 'flex') {
        closePreviewModal();
    }
});

// Add styles for animations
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
    .loading-spinner-sm {
        display: inline-block;
        width: 10px;
        height: 10px;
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