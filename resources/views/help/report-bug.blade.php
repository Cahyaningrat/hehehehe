@extends('layouts.app')
@section('title', 'Report Bug')

@section('content')

    <div class="pg-header">
        <div>
            <h1 class="pg-title">Help &amp; Support</h1>
            <p class="pg-subtitle">Documentation, FAQ, and support</p>
        </div>
    </div>

    <div class="pg-body">
        <div style="background:var(--card-bg); border:1px solid var(--border); border-radius:var(--r); overflow:hidden;">

            <x-help.tabs active="report-bug" />

            <div style="padding:24px 28px;">
                <form method="POST" action="{{ route('help.report-bug.send') }}">
                    @csrf

                    <div style="border:1px solid var(--border); border-radius:10px; padding:24px; display:flex; flex-direction:column; gap:16px;">

                        {{-- Bug Title --}}
                        <div>
                            <label style="display:block; font-size:13px; font-weight:500; color:var(--text-1); margin-bottom:6px;">Bug Title</label>
                            <input type="text" name="title"
                                   value="{{ old('title') }}"
                                   placeholder="Brief description of the bug"
                                   style="width:100%; padding:9px 13px; border:1px solid var(--border); border-radius:8px;
                                          font-family:'DM Sans',sans-serif; font-size:13px; color:var(--text-1);
                                          background:#F9FAFB; outline:none; transition:border-color .15s;">
                            @error('title') <p style="margin-top:4px;font-size:11.5px;color:#EF4444;">{{ $message }}</p> @enderror
                        </div>

                        {{-- Steps to Reproduce --}}
                        <div>
                            <label style="display:block; font-size:13px; font-weight:500; color:var(--text-1); margin-bottom:6px;">Steps to Reproduce</label>
                            <textarea name="steps" rows="4"
                                      placeholder="1. Go to...&#10;2. Click on...&#10;3. See error"
                                      style="width:100%; padding:9px 13px; border:1px solid var(--border); border-radius:8px;
                                             font-family:'DM Sans',sans-serif; font-size:13px; color:var(--text-1);
                                             background:#F9FAFB; outline:none; resize:vertical; transition:border-color .15s; line-height:1.7;">{{ old('steps') }}</textarea>
                            @error('steps') <p style="margin-top:4px;font-size:11.5px;color:#EF4444;">{{ $message }}</p> @enderror
                        </div>

                        {{-- Expected + Actual --}}
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                            <div>
                                <label style="display:block; font-size:13px; font-weight:500; color:var(--text-1); margin-bottom:6px;">Expected Behaviour</label>
                                <textarea name="expected" rows="3"
                                          placeholder="What should happen?"
                                          style="width:100%; padding:9px 13px; border:1px solid var(--border); border-radius:8px;
                                                 font-family:'DM Sans',sans-serif; font-size:13px; color:var(--text-1);
                                                 background:#F9FAFB; outline:none; resize:vertical; transition:border-color .15s;">{{ old('expected') }}</textarea>
                                @error('expected') <p style="margin-top:4px;font-size:11.5px;color:#EF4444;">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label style="display:block; font-size:13px; font-weight:500; color:var(--text-1); margin-bottom:6px;">Actual Behavior</label>
                                <textarea name="actual" rows="3"
                                          placeholder="What actually happens?"
                                          style="width:100%; padding:9px 13px; border:1px solid var(--border); border-radius:8px;
                                                 font-family:'DM Sans',sans-serif; font-size:13px; color:var(--text-1);
                                                 background:#F9FAFB; outline:none; resize:vertical; transition:border-color .15s;">{{ old('actual') }}</textarea>
                                @error('actual') <p style="margin-top:4px;font-size:11.5px;color:#EF4444;">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Severity --}}
                        <div>
                            <label style="display:block; font-size:13px; font-weight:500; color:var(--text-1); margin-bottom:6px;">Severity</label>
                            <div style="display:flex; gap:8px;">
                                @foreach(['Low' => '#10B981', 'Medium' => '#F59E0B', 'High' => '#EF4444', 'Critical' => '#7C3AED'] as $level => $color)
                                    <label style="cursor:pointer;">
                                        <input type="radio" name="severity" value="{{ strtolower($level) }}"
                                               {{ old('severity', 'medium') === strtolower($level) ? 'checked' : '' }}
                                               style="display:none;" onchange="updateSeverity(this)">
                                        <span id="sev-{{ strtolower($level) }}"
                                              style="display:inline-flex; align-items:center; gap:5px; padding:6px 13px;
                                                     border-radius:20px; font-size:12.5px; font-weight:500; cursor:pointer;
                                                     border:1.5px solid {{ old('severity','medium') === strtolower($level) ? $color : 'var(--border)' }};
                                                     color:{{ old('severity','medium') === strtolower($level) ? $color : 'var(--text-2)' }};
                                                     background:{{ old('severity','medium') === strtolower($level) ? $color.'15' : 'var(--card-bg)' }};
                                                     transition:all .15s;"
                                              data-color="{{ $color }}">
                                            <span style="width:6px;height:6px;border-radius:50%;background:{{ $color }};display:inline-block;"></span>
                                            {{ $level }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- Screenshot --}}
                        <div>
                            <label style="display:block; font-size:13px; font-weight:500; color:var(--text-1); margin-bottom:6px;">
                                Screenshot
                                <span style="font-weight:400; color:var(--text-3); font-size:12px;">(optional)</span>
                            </label>
                            <label for="screenshot-input"
                                   style="display:flex; align-items:center; justify-content:center; gap:8px;
                                          padding:20px; border:1.5px dashed var(--border); border-radius:8px;
                                          background:#F9FAFB; cursor:pointer; transition:border-color .15s; font-size:13px; color:var(--text-3);">
                                <svg style="width:16px;height:16px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                                    <polyline points="17 8 12 3 7 8"/>
                                    <line x1="12" y1="3" x2="12" y2="15"/>
                                </svg>
                                <span id="screenshot-label">Click to upload or drag and drop</span>
                            </label>
                            <input type="file" id="screenshot-input" name="screenshot" accept="image/*" style="display:none;">
                        </div>

                        @if(session('bug_success'))
                            <div style="display:flex; align-items:center; gap:8px; font-size:13px;
                                        color:#065F46; background:#D1FAE5; border:1px solid #6EE7B7; padding:10px 14px; border-radius:8px;">
                                <svg style="width:15px;height:15px;flex-shrink:0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ session('bug_success') }}
                            </div>
                        @endif

                        <div>
                            <button type="submit"
                                    style="display:inline-flex; align-items:center; gap:6px; padding:9px 18px;
                                           background:var(--accent); color:#fff; border:none; border-radius:8px;
                                           font-family:'DM Sans',sans-serif; font-size:13.5px; font-weight:500;
                                           cursor:pointer; transition:background .15s;">
                                <svg style="width:14px;height:14px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 5v14M5 12h14"/>
                                </svg>
                                Submit Bug Report
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
const severityColors = {
    low:      '#10B981',
    medium:   '#F59E0B',
    high:     '#EF4444',
    critical: '#7C3AED',
};

function updateSeverity(radio) {
    Object.keys(severityColors).forEach(key => {
        const span = document.getElementById('sev-' + key);
        if (!span) return;
        const color = severityColors[key];
        if (key === radio.value) {
            span.style.border       = '1.5px solid ' + color;
            span.style.color        = color;
            span.style.background   = color + '15';
        } else {
            span.style.border       = '1.5px solid var(--border)';
            span.style.color        = 'var(--text-2)';
            span.style.background   = 'var(--card-bg)';
        }
    });
}

document.getElementById('screenshot-input')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    const label = document.getElementById('screenshot-label');
    if (file && label) label.textContent = file.name;
});
</script>
@endpush