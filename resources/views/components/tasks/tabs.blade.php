{{--
    resources/views/components/tasks/tabs.blade.php
    Usage: @include('components.tasks.tabs', ['active' => 'overview'])
    Nilai active: 'overview' | 'table' | 'kanban' | 'recurring' | 'archive'
--}}
@php
    $tabs = [
        ['key' => 'overview',  'label' => 'Overview',  'route' => 'tasks.overview'],
        ['key' => 'table',     'label' => 'Table',     'route' => 'tasks.table'],
        ['key' => 'kanban',    'label' => 'Kanban',    'route' => 'tasks.kanban'],
        ['key' => 'timeline',  'label' => 'Timeline',  'route' => 'tasks.timeline'],
        ['key' => 'recurring', 'label' => 'Recurring', 'route' => 'tasks.recurring'],
        ['key' => 'attachments',   'label' => 'Attachments',   'route' => 'tasks.attachments'],
    ];
@endphp

<div class="task-tabs-bar">
    <div class="task-tabs">
        @foreach ($tabs as $tab)
            @if ($tab['route'])
                <a href="{{ route($tab['route']) }}"
                   class="task-tab {{ ($active ?? '') === $tab['key'] ? 'active' : '' }}">
                    {{ $tab['label'] }}
                </a>
            @else
                <span class="task-tab disabled">{{ $tab['label'] }}</span>
            @endif
        @endforeach
    </div>
</div>