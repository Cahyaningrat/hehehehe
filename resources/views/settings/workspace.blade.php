@extends('layouts.app')
@section('title', 'Workspace Settings')

@section('content')

    {{-- Page Header --}}
    <div class="pg-header">
        <div>
            <h1 class="pg-title">Settings</h1>
            <p class="pg-subtitle">Manage your account and workspace</p>
        </div>
    </div>

    {{-- Settings Card --}}
    <div class="pg-body">
        <div style="background:var(--card-bg); border:1px solid var(--border); border-radius:var(--r); overflow:hidden;">

            {{-- Tabs --}}
            <x-settings.tabs active="workspace" />

            {{-- Content --}}
            <div style="padding:24px 28px;">
                <form method="POST" action="{{ route('settings.workspace.update') }}" enctype="multipart/form-data" id="workspace-form">
                    @csrf
                    @method('PUT')

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px 24px;">

                        {{-- Workspace Name --}}
                        <div>
                            <label style="display:block; font-size:13px; font-weight:500; color:var(--text-1); margin-bottom:6px;">Workspace Name</label>
                            <input type="text" name="workspace_name"
                                   value="{{ old('workspace_name', $workspace->name ?? '') }}"
                                   placeholder="Your workspace name"
                                   class="form-input @error('workspace_name') is-invalid @enderror"
                                   style="width:100%; padding:9px 13px; border:1px solid var(--border); border-radius:8px;
                                          font-family:'DM Sans',sans-serif; font-size:13px; color:var(--text-1);
                                          background:#F9FAFB; outline:none; transition:border-color .15s;">
                            @error('workspace_name') 
                                <p style="margin-top:4px;font-size:11.5px;color:#EF4444;">{{ $message }}</p> 
                            @enderror
                        </div>

                        {{-- Timezone --}}
                        <div>
                            <label style="display:block; font-size:13px; font-weight:500; color:var(--text-1); margin-bottom:6px;">Timezone</label>
                            @php
                                $timezones = [
                                    'Asia/Jakarta'        => 'Asia/Jakarta (GMT+7)',
                                    'Asia/Makassar'       => 'Asia/Makassar (GMT+8)',
                                    'Asia/Jayapura'       => 'Asia/Jayapura (GMT+9)',
                                    'Asia/Singapore'      => 'Asia/Singapore (GMT+8)',
                                    'Asia/Tokyo'          => 'Asia/Tokyo (GMT+9)',
                                    'America/New_York'    => 'America/New_York (GMT-5)',
                                    'America/Chicago'     => 'America/Chicago (GMT-6)',
                                    'America/Los_Angeles' => 'America/Los_Angeles (GMT-8)',
                                    'Europe/London'       => 'Europe/London (GMT+0)',
                                    'Europe/Paris'        => 'Europe/Paris (GMT+1)',
                                    'UTC'                 => 'UTC (GMT+0)',
                                ];
                                $currentTz = old('timezone', $workspace->timezone ?? 'Asia/Jakarta');
                            @endphp
                            <select name="timezone" id="timezone"
                                    style="width:100%; padding:9px 13px; border:1px solid var(--border); border-radius:8px;
                                           font-family:'DM Sans',sans-serif; font-size:13px; color:var(--text-1);
                                           background:#F9FAFB; outline:none; appearance:none;
                                           background-image:url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%239CA3AF' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E\");
                                           background-repeat:no-repeat; background-position:right 12px center; background-size:16px;">
                                @foreach($timezones as $value => $label)
                                    <option value="{{ $value }}" {{ $currentTz === $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('timezone') <p style="margin-top:4px;font-size:11.5px;color:#EF4444;">{{ $message }}</p> @enderror
                        </div>

                        {{-- Default Work Days --}}
                        <div>
                            <label style="display:block; font-size:13px; font-weight:500; color:var(--text-1); margin-bottom:6px;">Default Work Days</label>
                            @php
                                $days = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
                                
                                // Handle work_days yang mungkin dalam bentuk array atau string JSON
                                $workDays = $workspace->work_days ?? ['Mon','Tue','Wed','Thu','Fri'];
                                
                                // Jika masih string, decode, jika sudah array, gunakan langsung
                                if (is_string($workDays)) {
                                    $selectedDays = old('work_days', json_decode($workDays, true) ?? ['Mon','Tue','Wed','Thu','Fri']);
                                } else {
                                    $selectedDays = old('work_days', $workDays ?? ['Mon','Tue','Wed','Thu','Fri']);
                                }
                                
                                // Ensure it's an array
                                if (!is_array($selectedDays)) {
                                    $selectedDays = ['Mon','Tue','Wed','Thu','Fri'];
                                }
                            @endphp
                            <div style="display:flex; flex-wrap:wrap; gap:6px;" id="work-days">
                                @foreach($days as $day)
                                    <label style="cursor:pointer;">
                                        <input type="checkbox" name="work_days[]" value="{{ $day }}"
                                            {{ in_array($day, $selectedDays) ? 'checked' : '' }}
                                            style="display:none;"
                                            onchange="toggleDay(this)">
                                        <span class="day-btn {{ in_array($day, $selectedDays) ? 'day-active' : '' }}"
                                            style="display:inline-flex; align-items:center; justify-content:center;
                                                    width:44px; height:34px; border-radius:8px; font-size:12px; font-weight:500;
                                                    border:1px solid var(--border); cursor:pointer; user-select:none; transition:all .15s;
                                                    background:{{ in_array($day, $selectedDays) ? '#2563EB' : '#F9FAFB' }};
                                                    color:{{ in_array($day, $selectedDays) ? '#fff' : 'var(--text-2)' }};">
                                            {{ $day }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            @error('work_days') <p style="margin-top:4px;font-size:11.5px;color:#EF4444;">{{ $message }}</p> @enderror
                        </div>

                        {{-- Work Hours --}}
                        <div style="grid-column:span 2;">
                            <label style="display:block; font-size:13px; font-weight:500; color:var(--text-1); margin-bottom:6px;">Work Hours</label>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div style="display:flex; align-items:center; padding:9px 13px; border:1px solid var(--border); border-radius:8px; background:#F9FAFB;">
                                    <input type="time" name="work_start" id="work_start"
                                           value="{{ old('work_start', $workspace->work_start ?? '09:00') }}"
                                           style="font-family:'DM Sans',sans-serif; font-size:13px; color:var(--text-1);
                                                  background:transparent; border:none; outline:none; width:90px;">
                                </div>
                                <span style="font-size:13px; color:var(--text-3);">to</span>
                                <div style="display:flex; align-items:center; padding:9px 13px; border:1px solid var(--border); border-radius:8px; background:#F9FAFB;">
                                    <input type="time" name="work_end" id="work_end"
                                           value="{{ old('work_end', $workspace->work_end ?? '17:00') }}"
                                           style="font-family:'DM Sans',sans-serif; font-size:13px; color:var(--text-1);
                                                  background:transparent; border:none; outline:none; width:90px;">
                                </div>
                            </div>
                            @error('work_start') <p style="margin-top:4px;font-size:11.5px;color:#EF4444;">{{ $message }}</p> @enderror
                            @error('work_end') <p style="margin-top:4px;font-size:11.5px;color:#EF4444;">{{ $message }}</p> @enderror
                        </div>

                    </div>

                    @if(session('workspace_success'))
                        <div style="margin-top:16px; display:flex; align-items:center; gap:8px; font-size:13px;
                                    color:#065F46; background:#D1FAE5; border:1px solid #6EE7B7; padding:10px 14px; border-radius:8px;">
                            <svg style="width:15px;height:15px;flex-shrink:0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ session('workspace_success') }}
                        </div>
                    @endif

                    @if(session('workspace_error'))
                        <div style="margin-top:16px; display:flex; align-items:center; gap:8px; font-size:13px;
                                    color:#991B1B; background:#FEE2E2; border:1px solid #FCA5A5; padding:10px 14px; border-radius:8px;">
                            <svg style="width:15px;height:15px;flex-shrink:0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="12" y1="8" x2="12" y2="12"/>
                                <line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                            {{ session('workspace_error') }}
                        </div>
                    @endif

                    <div style="margin-top:20px; padding-top:18px; border-top:1px solid var(--border);">
                        <button type="submit"
                                style="display:inline-flex; align-items:center; gap:6px; padding:9px 18px;
                                       background:var(--accent); color:#fff; border:none; border-radius:8px;
                                       font-family:'DM Sans',sans-serif; font-size:13.5px; font-weight:500;
                                       cursor:pointer; transition:background .15s;"
                                id="submit-btn">
                            <svg style="width:14px;height:14px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 14.66V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h5.34"></path>
                                <polygon points="18 2 22 6 12 16 8 16 8 12 18 2"></polygon>
                            </svg>
                            Save Changes
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
// Toggle day button style
function toggleDay(checkbox) {
    const span = checkbox.nextElementSibling;
    if (checkbox.checked) {
        span.style.background = '#2563EB';
        span.style.color = '#fff';
        span.style.borderColor = '#2563EB';
    } else {
        span.style.background = '#F9FAFB';
        span.style.color = 'var(--text-2)';
        span.style.borderColor = 'var(--border)';
    }
}

// Form submission loading state
document.getElementById('workspace-form')?.addEventListener('submit', function(e) {
    const btn = document.getElementById('submit-btn');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<span class="spinner" style="width:14px;height:14px;border:2px solid rgba(255,255,255,0.3);border-top-color:white;border-radius:50%;animation:spin 0.8s linear infinite;margin-right:6px;"></span> Saving...';
    btn.disabled = true;
    
    // Reset button after 5 seconds (in case of error)
    setTimeout(() => {
        if (btn.disabled) {
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    }, 5000);
});

// Add spinner animation
const style = document.createElement('style');
style.textContent = `
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
`;
document.head.appendChild(style);
</script>
@endpush