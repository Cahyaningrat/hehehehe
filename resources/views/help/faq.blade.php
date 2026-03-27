@extends('layouts.app')
@section('title', 'FAQ')

@section('content')

    <div class="pg-header">
        <div>
            <h1 class="pg-title">Help &amp; Support</h1>
            <p class="pg-subtitle">Documentation, FAQ, and support</p>
        </div>
    </div>

    <div class="pg-body">
        <div style="background:var(--card-bg); border:1px solid var(--border); border-radius:var(--r); overflow:hidden;">

            <x-help.tabs active="faq" />

            <div style="padding:24px 28px;">

                @php
                    $faqs = [
                        [
                            'q' => 'How do I invite team members?',
                            'a' => 'Go to Settings → Workspace, then click "Invite Members". Enter their email address and assign a role. They will receive an invitation email to join your workspace.',
                        ],
                        [
                            'q' => 'Can I archive completed projects?',
                            'a' => 'Yes. Open the project, click the three-dot menu (⋯) in the top right, and select "Archive". Archived projects are hidden from the main list but can be restored anytime from the Archive section.',
                        ],
                        [
                            'q' => 'How does workload balancing work?',
                            'a' => 'The Workload page shows each team member\'s task load per day or week. Tasks are displayed as blocks scaled by estimated hours. You can drag tasks between members to rebalance work.',
                        ],
                        [
                            'q' => 'Can I export task data?',
                            'a' => 'Yes. In the Tasks table view, click the Export button in the toolbar to download tasks as a CSV or Excel file. You can filter by project, status, or date range before exporting.',
                        ],
                        [
                            'q' => 'What are recurring tasks?',
                            'a' => 'Recurring tasks automatically create a new copy of themselves after they are completed, based on the repeat interval you set (daily, weekly, monthly, or custom). Find them under Tasks → Recurring.',
                        ],
                    ];
                @endphp

                <div style="border:1px solid var(--border); border-radius:10px; overflow:hidden;">
                    @foreach($faqs as $i => $faq)
                        <div style="{{ !$loop->last ? 'border-bottom:1px solid var(--border);' : '' }}">

                            {{-- Question row --}}
                            <button onclick="toggleFaq({{ $i }})"
                                    style="width:100%; display:flex; align-items:center; justify-content:space-between;
                                           gap:12px; padding:15px 20px; background:none; border:none;
                                           font-family:'DM Sans',sans-serif; font-size:13.5px; font-weight:500;
                                           color:var(--text-1); text-align:left; cursor:pointer; transition:background .12s;">
                                {{ $faq['q'] }}
                                <div style="width:22px; height:22px; border-radius:50%; background:#F3F4F6;
                                            display:flex; align-items:center; justify-content:center; flex-shrink:0;
                                            transition:background .15s;" id="faq-dot-{{ $i }}">
                                    <svg style="width:10px;height:10px;transition:transform .2s;" id="faq-chv-{{ $i }}"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </div>
                            </button>

                            {{-- Answer --}}
                            <div id="faq-ans-{{ $i }}"
                                 style="display:none; padding:0 20px 15px; font-size:13px;
                                        color:var(--text-2); line-height:1.65;">
                                {{ $faq['a'] }}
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
function toggleFaq(i) {
    const ans  = document.getElementById('faq-ans-' + i);
    const chv  = document.getElementById('faq-chv-' + i);
    const dot  = document.getElementById('faq-dot-' + i);
    const open = ans.style.display === 'block';

    // Close all
    document.querySelectorAll('[id^="faq-ans-"]').forEach(el => el.style.display = 'none');
    document.querySelectorAll('[id^="faq-chv-"]').forEach(el => el.style.transform = '');
    document.querySelectorAll('[id^="faq-dot-"]').forEach(el => { el.style.background = '#F3F4F6'; });

    if (!open) {
        ans.style.display = 'block';
        chv.style.transform = 'rotate(180deg)';
        dot.style.background = '#DBEAFE';
    }
}
</script>
@endpush