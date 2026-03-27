{{--
    resources/views/components/tasks/header.blade.php
    Props:
      $btnLabel  - teks tombol (default: 'New Project')
      $btnRoute  - nama route untuk link (opsional)
      $btnModal  - id modal yang dibuka onclick (opsional)
      $showBtn   - tampilkan tombol CTA (default: false untuk tasks, true untuk projects)
--}}
<div class="task-pg-header">
    <div>
        <h1 class="task-pg-title">Tasks</h1>
        <p class="task-pg-subtitle">Manage and track all tasks</p>
    </div>

    @if (!empty($showBtn) && $showBtn === true)
    <div class="task-toolbar">
        @if (!empty($btnModal))
            <button type="button" onclick="openModal('{{ $btnModal }}')" class="task-btn-new">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                {{ $btnLabel ?? 'New Project' }}
            </button>
        @elseif (!empty($btnRoute))
            <a href="{{ route($btnRoute) }}" class="task-btn-new">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                {{ $btnLabel ?? 'New Project' }}
            </a>
        @else
            <button type="button" class="task-btn-new">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                {{ $btnLabel ?? 'New Project' }}
            </button>
        @endif
    </div>
    @endif
</div>