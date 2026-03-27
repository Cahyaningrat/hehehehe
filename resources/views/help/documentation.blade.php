@extends('layouts.app')
@section('title', 'Documentation')

@section('content')

    <div class="pg-header">
        <div>
            <h1 class="pg-title">Help &amp; Support</h1>
            <p class="pg-subtitle">Documentation, FAQ, and support</p>
        </div>
    </div>

    <div class="pg-body">
        <div style="background:var(--card-bg); border:1px solid var(--border); border-radius:var(--r); overflow:hidden;">

            <x-help.tabs active="documentation" />

            <div style="padding:24px 28px;">

                @php
                    $docs = [
                        [
                            'title' => 'Getting Started',
                            'body'  => 'Create your first project by clicking "New Project" in the Projects page. Add team members, set deadlines, and start adding tasks.',
                        ],
                        [
                            'title' => 'Managing Projects',
                            'body'  => 'Projects can be organized by status, priority, and due date. Use the board view for a Kanban-style workflow or table view for a spreadsheet-like experience.',
                        ],
                        [
                            'title' => 'Task Management',
                            'body'  => 'Tasks support subtasks, attachments, comments, and time tracking. Assign tasks to team members and set due dates to keep work on track.',
                        ],
                        [
                            'title' => 'Workload & Scheduling',
                            'body'  => 'The Workload view shows each team member\'s assigned tasks over time. Use it to balance work and avoid bottlenecks across your team.',
                        ],
                        [
                            'title' => 'Calendar Integration',
                            'body'  => 'The Calendar page gives you a timeline view of all tasks with due dates. Drag and drop tasks to reschedule them directly from the calendar.',
                        ],
                        [
                            'title' => 'Recurring Tasks',
                            'body'  => 'Set tasks to repeat daily, weekly, monthly, or on custom intervals. Recurring tasks automatically regenerate when marked as complete.',
                        ],
                    ];
                @endphp

                <div style="display:flex; flex-direction:column; gap:1px; border:1px solid var(--border); border-radius:10px; overflow:hidden;">
                    @foreach($docs as $i => $doc)
                        <div style="padding:16px 20px; background:{{ $i % 2 === 0 ? 'var(--card-bg)' : '#F9FAFB' }};
                                    {{ !$loop->last ? 'border-bottom:1px solid var(--border);' : '' }}
                                    cursor:pointer; transition:background .12s;"
                             onclick="toggleDoc({{ $i }})">
                            <div style="display:flex; align-items:center; justify-content:space-between; gap:12px;">
                                <div>
                                    <div style="font-size:13.5px; font-weight:600; color:var(--text-1); margin-bottom:4px;">
                                        {{ $doc['title'] }}
                                    </div>
                                    <div style="font-size:13px; color:var(--text-2); line-height:1.6;">
                                        {{ $doc['body'] }}
                                    </div>
                                </div>
                                <svg style="width:16px;height:16px;flex-shrink:0;color:var(--text-3);transition:transform .2s;"
                                     id="doc-chv-{{ $i }}"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M9 18l6-6-6-6"/>
                                </svg>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
function toggleDoc(i) {
    const chv = document.getElementById('doc-chv-' + i);
    if (chv) {
        const isRotated = chv.style.transform === 'rotate(90deg)';
        chv.style.transform = isRotated ? '' : 'rotate(90deg)';
    }
}
</script>
@endpush