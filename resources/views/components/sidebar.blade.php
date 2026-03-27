<aside class="sidebar">

    {{-- Logo --}}
    <div class="sb-logo">
        <div class="sb-logo-icon">
            <img src="{{ asset('img/logo.png') }}" alt="{{ config('app.name', 'StackUp') }}" style="{{"width: 48px; height: 48px; object-fit: contain; border-radius: 11px;" }}">
        </div>
        {{ config('app.name', 'StackUp') }}
    </div>

    <nav class="sb-nav">

        {{-- Dashboard (collapsible) --}}
        <a class="sb-link {{ request()->routeIs('dashboard.*') ? 'active' : '' }}"
           href="#"
           onclick="toggleAcc('sb-dashboard'); return false;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="7" height="7" rx="1"/>
                <rect x="14" y="3" width="7" height="7" rx="1"/>
                <rect x="3" y="14" width="7" height="7" rx="1"/>
                <rect x="14" y="14" width="7" height="7" rx="1"/>
            </svg>
            Dashboard
            <svg class="sb-chevron {{ request()->routeIs('dashboard.*') ? 'open' : '' }}"
                 id="chv-sb-dashboard"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M6 9l6 6 6-6"/>
            </svg>
        </a>
        <div class="sb-sub"
             id="sb-dashboard"
             style="display:{{ request()->routeIs('dashboard.*') ? 'block' : 'none' }}">
            <a href="{{ route('dashboard.overview') }}"
               class="sb-link {{ request()->routeIs('dashboard.overview') ? 'active' : '' }}">
                Overview
            </a>
            <a href="{{ route('dashboard.report') }}"
               class="sb-link {{ request()->routeIs('dashboard.report') ? 'active' : '' }}">
                Report
            </a>
        </div>

        {{-- Projects --}}
        <a href="{{ route('projects.index') }}"
           class="sb-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 19a2 2 0 01-2 2H4a2 2 0 01-2-2V5a2 2 0 012-2h5l2 3h9a2 2 0 012 2z"/>
            </svg>
            Projects
        </a>

        {{-- Tasks (collapsible + shortcuts) --}}
        <a class="sb-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}"
           href="#"
           onclick="toggleAcc('sb-tasks'); return false;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M9 11l3 3L22 4"/>
                <path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/>
            </svg>
            Tasks
            <svg class="sb-chevron {{ request()->routeIs('tasks.*') ? 'open' : '' }}"
                 id="chv-sb-tasks"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M6 9l6 6 6-6"/>
            </svg>
        </a>
        <div class="sb-sub"
             id="sb-tasks"
             style="display:{{ request()->routeIs('tasks.*') ? 'block' : 'none' }}">

            {{-- Shortcut list (dirender dari DB) --}}
            <div id="sb-shortcut-list">
                @php
                    $shortcuts = \App\Models\TaskShortcut::where('user_id', auth()->id())
                        ->with('project')
                        ->orderBy('order')
                        ->get();
                @endphp
                @foreach($shortcuts as $sc)
                    <div class="sb-shortcut-item" id="sc-{{ $sc->project_id }}">
                        <a href="{{ route('tasks.overview') }}?project_id={{ $sc->project_id }}"
                           class="sb-link {{ request()->routeIs('tasks.*') && request('project_id') == $sc->project_id ? 'active' : '' }}">
                            <span class="sb-sc-dot sc-{{ $sc->project->color ?? 'blue' }}"></span>
                            {{ Str::limit($sc->project->name, 22) }}
                        </a>
                        <button class="sb-sc-remove"
                                onclick="removeShortcut({{ $sc->project_id }})"
                                title="Hapus shortcut">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <path d="M18 6L6 18M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                @endforeach
            </div>

            {{-- Tombol Add Shortcut --}}
            <button class="sb-link sb-add-shortcut" onclick="openShortcutModal(); return false;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 8v8M8 12h8"/>
                </svg>
                Add shortcut
            </button>
        </div>

        {{-- Calendar --}}
        <a href="{{ route('calendar.index') }}"
           class="sb-link {{ request()->routeIs('calendar.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2"/>
                <path d="M16 2v4M8 2v4M3 10h18"/>
            </svg>
            Calendar
        </a>

        {{-- Workload --}}
        <a href="{{ route('workload.index') }}"
           class="sb-link {{ request()->routeIs('workload.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M18 20V10M12 20V4M6 20v-6"/>
            </svg>
            Workload
        </a>

    </nav>

    {{-- Spacer --}}
    <div style="flex: 1;"></div>

    <div class="sb-divider"></div>

    {{-- Settings (collapsible) --}}
    <a class="sb-link {{ request()->routeIs('settings.*') ? 'active' : '' }}"
       href="{{ route('settings.profile') }}"
       onclick="toggleAcc('sb-settings'); return false;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="3"/>
            <path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/>
        </svg>
        Settings
        <svg class="sb-chevron {{ request()->routeIs('settings.*') ? 'open' : '' }}"
             id="chv-sb-settings"
             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <path d="M6 9l6 6 6-6"/>
        </svg>
    </a>
    <div class="sb-sub" id="sb-settings"
         style="display:{{ request()->routeIs('settings.*') ? 'block' : 'none' }}">
        <a href="{{ route('settings.profile') }}"
           class="sb-link {{ request()->routeIs('settings.profile') ? 'active' : '' }}">
            Profile
        </a>
        <a href="{{ route('settings.workspace') }}"
           class="sb-link {{ request()->routeIs('settings.workspace') ? 'active' : '' }}">
            Workspace
        </a>
    </div>

    {{-- Help & Support --}}
    <a href="{{ route('help.documentation') }}"
       class="sb-link {{ request()->routeIs('help.*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/>
            <path d="M9.09 9a3 3 0 015.83 1c0 2-3 3-3 3M12 17h.01"/>
        </svg>
        Help &amp; Support
    </a>

    {{-- User --}}
    <div class="sb-footer">

        {{-- Profile Popup Menu --}}
        <div class="sb-profile-popup" id="sb-profile-popup">
            <div class="sb-popup-header">
                <div class="sb-popup-user">
                    <div class="sb-popup-avatar">
                        @php
                            $user = auth()->user();
                            $avatarUrl = $user->avatar ? asset('storage/' . $user->avatar) : null;
                            $hasAvatar = $user->avatar && file_exists(storage_path('app/public/' . $user->avatar));
                        @endphp

                        @if($hasAvatar)
                            <img src="{{ $avatarUrl }}?t={{ time() }}"
                                 alt="avatar"
                                 onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($user->name ?? 'User') }}&background=4F9CF9&color=fff&size=32&rounded=true';">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name ?? 'User') }}&background=4F9CF9&color=fff&size=32&rounded=true"
                                 alt="avatar">
                        @endif
                    </div>
                    <div class="sb-popup-user-info">
                        <div class="sb-popup-name">{{ auth()->user()->name ?? 'User' }}</div>
                        <div class="sb-popup-email">{{ auth()->user()->email ?? '' }}</div>
                    </div>
                </div>
            </div>

            <div class="sb-popup-divider"></div>

            {{-- Logout Button with Custom Modal --}}
            <button type="button" class="sb-popup-item sb-popup-logout" onclick="showLogoutModal()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                <span>Logout</span>
            </button>
        </div>

        <div class="sb-user" onclick="toggleProfilePopup()" style="cursor:pointer;">
            <div class="sb-avatar">
                @php
                    $user = auth()->user();
                    $avatarUrl = $user->avatar ? asset('storage/' . $user->avatar) : null;
                    $hasAvatar = $user->avatar && file_exists(storage_path('app/public/' . $user->avatar));
                @endphp

                @if($hasAvatar)
                    <img src="{{ $avatarUrl }}?t={{ time() }}"
                         alt="avatar"
                         onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($user->name ?? 'User') }}&background=2DD4BF&color=fff&size=40&rounded=true';">
                @else
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name ?? 'User') }}&background=2DD4BF&color=fff&size=40&rounded=true"
                         alt="avatar">
                @endif
            </div>
            <div>
                <div class="sb-uname">{{ auth()->user()->name ?? 'User' }}</div>
                <div class="sb-uemail">{{ auth()->user()->email ?? '' }}</div>
            </div>
            <svg class="sb-user-chevron" id="chv-profile" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M6 9l6 6 6-6"/>
            </svg>
        </div>
    </div>

</aside>

{{-- Custom Logout Modal --}}
<div id="logoutModal" class="logout-modal" style="display: none;">
    <div class="logout-modal-overlay"></div>
    <div class="logout-modal-container">
        <div class="logout-modal-content">
            <div class="logout-modal-header">
                <div class="logout-modal-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                </div>
                <h3>Logout</h3>
            </div>
            <div class="logout-modal-body">
                <p>Apakah Anda yakin ingin keluar dari <strong>{{ config('app.name', 'StackUp') }}</strong>?</p>
                <p class="logout-modal-warning">Anda perlu login kembali untuk mengakses akun Anda.</p>
            </div>
            <div class="logout-modal-footer">
                <button type="button" class="logout-modal-btn cancel" onclick="closeLogoutModal()">Batal</button>
                <button type="button" class="logout-modal-btn confirm" onclick="confirmLogout()">Logout</button>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════
     SHORTCUT MODAL
═══════════════════════════════════════════ --}}
<div id="shortcut-modal-overlay"
     style="position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:600;
            display:none;align-items:center;justify-content:center;padding:20px;">
    <div style="background:#fff;border-radius:14px;width:100%;max-width:460px;
                max-height:78vh;display:flex;flex-direction:column;
                box-shadow:0 20px 60px rgba(0,0,0,.2);animation:scModalIn .18s ease;">

        {{-- Header --}}
        <div style="display:flex;align-items:center;justify-content:space-between;
                    padding:18px 20px 14px;border-bottom:1px solid #e5e7eb;flex-shrink:0;">
            <div>
                <div style="font-size:15px;font-weight:600;color:#0f172a;">Add Task Shortcut</div>
                <div style="font-size:12px;color:#94a3b8;margin-top:2px;">Pilih project untuk ditambahkan ke sidebar Tasks</div>
            </div>
            <button onclick="closeShortcutModal()"
                    style="background:none;border:none;cursor:pointer;color:#94a3b8;
                           padding:4px;border-radius:6px;line-height:0;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6L6 18M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Search --}}
        <div style="padding:12px 16px;border-bottom:1px solid #f1f5f9;flex-shrink:0;">
            <div style="display:flex;align-items:center;gap:8px;background:#f8fafc;
                        border:1.5px solid #e2e8f0;border-radius:9px;padding:8px 12px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                </svg>
                <input id="sc-search" type="text" placeholder="Cari project..."
                       oninput="filterScProjects(this.value)"
                       style="border:none;outline:none;background:transparent;
                              font-size:13px;color:#0f172a;width:100%;font-family:inherit;">
            </div>
        </div>

        {{-- Project list --}}
        <div id="sc-project-list" style="flex:1;overflow-y:auto;padding:8px 12px;">
            <div style="text-align:center;padding:24px;color:#94a3b8;font-size:13px;">
                Memuat project...
            </div>
        </div>

    </div>
</div>

<style>
/* ── Custom Logout Modal Styles ── */
.logout-modal {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    z-index: 10000;
    display: flex;
    align-items: center;
    justify-content: center;
}
.logout-modal-overlay {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
}
.logout-modal-container {
    position: relative;
    z-index: 10001;
    width: 90%;
    max-width: 420px;
    animation: logoutModalSlideIn 0.2s ease-out;
}
.logout-modal-content {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.2);
}
.logout-modal-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 20px 24px 12px 24px;
    border-bottom: 1px solid #f0f2f5;
}
.logout-modal-icon {
    width: 44px; height: 44px;
    background: #fee2e2;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.logout-modal-icon svg { width: 22px; height: 22px; color: #ef4444; }
.logout-modal-header h3 { font-size: 18px; font-weight: 700; color: #0f172a; margin: 0; }
.logout-modal-body { padding: 20px 24px; }
.logout-modal-body p { margin: 0 0 8px 0; font-size: 14px; color: #334155; line-height: 1.5; }
.logout-modal-body strong { color: #0f172a; font-weight: 600; }
.logout-modal-warning {
    font-size: 12px !important;
    color: #94a3b8 !important;
    margin-top: 12px !important;
    padding-top: 8px;
    border-top: 1px solid #f1f5f9;
}
.logout-modal-footer {
    display: flex; gap: 12px;
    padding: 16px 24px 24px 24px;
    background: #fafbfc;
}
.logout-modal-btn {
    flex: 1; padding: 10px 16px;
    border-radius: 40px;
    font-size: 14px; font-weight: 600;
    cursor: pointer; transition: all 0.2s ease;
    border: none; font-family: inherit;
}
.logout-modal-btn.cancel { background: #f1f5f9; color: #475569; }
.logout-modal-btn.cancel:hover { background: #e2e8f0; }
.logout-modal-btn.confirm { background: #ef4444; color: white; }
.logout-modal-btn.confirm:hover { background: #dc2626; transform: scale(0.98); }

@keyframes logoutModalSlideIn {
    from { opacity: 0; transform: scale(0.95) translateY(-10px); }
    to   { opacity: 1; transform: scale(1) translateY(0); }
}

/* ── Shortcut modal animation ── */
@keyframes scModalIn {
    from { opacity:0; transform:scale(.96) translateY(8px); }
    to   { opacity:1; transform:scale(1) translateY(0); }
}

/* ── Shortcut items di sidebar ── */
.sb-shortcut-item {
    display: flex; align-items: center; position: relative;
}
.sb-shortcut-item .sb-link { flex: 1; min-width: 0; padding-right: 26px; }
.sb-sc-remove {
    position: absolute; right: 8px;
    background: none; border: none; cursor: pointer;
    color: transparent; padding: 2px; border-radius: 4px;
    line-height: 0; transition: color .15s;
}
.sb-shortcut-item:hover .sb-sc-remove { color: #9ca3af; }
.sb-sc-remove:hover { color: #ef4444 !important; }
.sb-sc-remove svg { width: 10px; height: 10px; }

/* ── Color dots ── */
.sb-sc-dot {
    width: 7px; height: 7px;
    border-radius: 50%; flex-shrink: 0;
    display: inline-block; margin-right: 6px;
}
.sc-blue   { background: #3b82f6; }
.sc-teal   { background: #2DD4BF; }
.sc-yellow { background: #f59e0b; }
.sc-purple { background: #8b5cf6; }
.sc-pink   { background: #ec4899; }
.sc-green  { background: #10b981; }

/* ── Add shortcut button ── */
.sb-add-shortcut {
    color: #94a3b8 !important;
    font-size: 12.5px !important;
    width: 100%; background: none; border: none;
    cursor: pointer; font-family: inherit; text-align: left;
}
.sb-add-shortcut:hover { color: #374151 !important; }
.sb-add-shortcut svg { width: 14px; height: 14px; opacity: .7; }

/* ── Modal project items ── */
.sc-proj-item {
    display: flex; align-items: center; justify-content: space-between;
    gap: 10px; padding: 10px 12px; border-radius: 9px;
    margin-bottom: 2px; transition: background .12s;
}
.sc-proj-item:hover { background: #f8fafc; }
.sc-proj-left { display: flex; align-items: center; gap: 10px; min-width: 0; }
.sc-proj-icon {
    width: 32px; height: 32px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; font-weight: 700; flex-shrink: 0;
}
.sc-proj-name { font-size: 13.5px; font-weight: 500; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.sc-proj-desc { font-size: 12px; color: #94a3b8; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.sc-proj-btn {
    flex-shrink: 0; padding: 5px 12px; border-radius: 7px;
    font-size: 12px; font-weight: 600; cursor: pointer;
    border: 1.5px solid; font-family: inherit;
    transition: all .15s; white-space: nowrap;
}
.sc-proj-btn.add   { background: #eff6ff; border-color: #bfdbfe; color: #3b82f6; }
.sc-proj-btn.add:hover { background: #3b82f6; color: #fff; border-color: #3b82f6; }
.sc-proj-btn.added { background: #f0fdf4; border-color: #bbf7d0; color: #16a34a; cursor: default; }

/* ── Fix sidebar layout ── */
.sidebar {
    display: flex; flex-direction: column;
    height: 100vh; overflow: hidden;
}
.sb-nav { flex-shrink: 0; }
.sidebar > nav.sb-nav { overflow-y: auto; flex: 1 1 auto; min-height: 0; }
.sidebar > div[style*="flex: 1"] { flex-shrink: 0 !important; flex-grow: 0 !important; min-height: 8px; }

/* ── Sidebar footer ── */
.sb-footer { position: relative; margin-top: 0; }

.sb-user {
    display: flex; align-items: center; gap: 8px;
    padding: 8px 10px; border-radius: 6px;
    transition: background 0.15s ease; position: relative;
}
.sb-user:hover { background: rgba(0,0,0,0.03); }

.sb-user-chevron {
    width: 12px; height: 12px;
    margin-left: auto; opacity: 0.5; flex-shrink: 0;
    transition: transform 0.2s ease;
}
.sb-user-chevron.open { transform: rotate(180deg); }

.sb-profile-popup {
    position: absolute; bottom: calc(100% + 6px); left: 0; right: 0;
    background: #ffffff; border: 1px solid rgba(0,0,0,0.06); border-radius: 8px;
    padding: 4px; box-shadow: 0 -4px 15px rgba(0,0,0,.1), 0 2px 8px rgba(0,0,0,.05);
    display: none; z-index: 100; animation: popupFadeIn 0.15s ease; color: #1e293b;
}
@keyframes popupFadeIn {
    from { opacity: 0; transform: translateY(5px); }
    to   { opacity: 1; transform: translateY(0); }
}
.sb-popup-header { padding: 4px 2px 2px 2px; }
.sb-popup-user {
    display: flex; align-items: center; gap: 8px;
    padding: 6px 8px; border-radius: 6px; background: #f8fafc;
}
.sb-popup-avatar { width: 28px; height: 28px; border-radius: 50%; overflow: hidden; flex-shrink: 0; border: 1px solid rgba(0,0,0,0.05); }
.sb-popup-avatar img { width: 100%; height: 100%; object-fit: cover; }
.sb-popup-user-info { flex: 1; }
.sb-popup-name  { font-weight: 600; font-size: 0.8rem; color: #0f172a; margin-bottom: 1px; line-height: 1.2; }
.sb-popup-email { font-size: 0.65rem; color: #64748b; line-height: 1.2; }
.sb-popup-item {
    display: flex; align-items: center; gap: 8px; padding: 6px 10px;
    border-radius: 6px; font-size: 0.75rem; color: #334155;
    text-decoration: none; width: 100%; background: none; border: none;
    cursor: pointer; font-family: inherit; transition: all 0.15s ease;
    text-align: left; margin: 1px 0;
}
.sb-popup-item svg { width: 14px; height: 14px; flex-shrink: 0; opacity: 0.7; stroke: #475569; }
.sb-popup-item:hover { background: #f1f5f9; color: #0f172a; }
.sb-popup-item:hover svg { opacity: 1; stroke: #2563eb; }
.sb-popup-logout { color: #b91c1c; }
.sb-popup-logout svg { stroke: #b91c1c; }
.sb-popup-logout:hover { background: #fee2e2; color: #991b1b; }
.sb-popup-logout:hover svg { stroke: #991b1b; }
.sb-popup-divider { height: 1px; background: #e2e8f0; margin: 4px 0; }

.sb-avatar {
    width: 32px; height: 32px; border-radius: 50%;
    overflow: hidden; flex-shrink: 0;
    border: 1px solid rgba(0,0,0,0.08);
}
.sb-avatar img { width: 100%; height: 100%; object-fit: cover; }
</style>

<script>
/* ═══════════════════════════════════════════
   CUSTOM LOGOUT FUNCTIONS
═══════════════════════════════════════════ */
let logoutFormAction = '{{ route('logout') }}';

function showLogoutModal() {
    const modal = document.getElementById('logoutModal');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeLogoutModal() {
    const modal = document.getElementById('logoutModal');
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

function confirmLogout() {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = logoutFormAction;
    form.innerHTML = '@csrf';
    document.body.appendChild(form);
    form.submit();
}

document.addEventListener('click', function(e) {
    const modal = document.getElementById('logoutModal');
    if (modal && modal.style.display === 'flex') {
        if (e.target.classList.contains('logout-modal-overlay')) closeLogoutModal();
    }
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('logoutModal');
        if (modal && modal.style.display === 'flex') closeLogoutModal();
    }
});

/* ═══════════════════════════════════════════
   SHORTCUT SYSTEM
═══════════════════════════════════════════ */
let scAllProjects = [];

const scIconStyles = {
    blue:   { bg: '#EFF6FF', text: '#3b82f6' },
    teal:   { bg: '#F0FDFA', text: '#2DD4BF' },
    yellow: { bg: '#FFFBEB', text: '#f59e0b' },
    purple: { bg: '#F5F3FF', text: '#8b5cf6' },
    pink:   { bg: '#FDF2F8', text: '#ec4899' },
    green:  { bg: '#F0FDF4', text: '#10b981' },
};

async function openShortcutModal() {
    const overlay = document.getElementById('shortcut-modal-overlay');
    overlay.style.display = 'flex';
    document.body.style.overflow = 'hidden';
    document.getElementById('sc-search').value = '';
    document.getElementById('sc-project-list').innerHTML =
        '<div style="text-align:center;padding:24px;color:#94a3b8;font-size:13px;">Memuat project...</div>';

    try {
        const response = await fetch('/shortcuts/projects', {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        });
        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        const projects = await response.json();
        if (!projects || projects.length === 0) {
            document.getElementById('sc-project-list').innerHTML =
                '<div style="text-align:center;padding:24px;color:#94a3b8;font-size:13px;">Tidak ada project ditemukan.</div>';
            return;
        }
        scAllProjects = projects;
        renderScProjects(projects);
    } catch (e) {
        console.error('Error loading projects:', e);
        document.getElementById('sc-project-list').innerHTML =
            '<div style="text-align:center;padding:24px;color:#ef4444;font-size:13px;">Gagal memuat project. Error: ' + e.message + '</div>';
    }
}

function closeShortcutModal() {
    document.getElementById('shortcut-modal-overlay').style.display = 'none';
    document.body.style.overflow = '';
}

function filterScProjects(val) {
    const q = val.toLowerCase();
    if (!scAllProjects || scAllProjects.length === 0) return;
    renderScProjects(scAllProjects.filter(p =>
        p.name.toLowerCase().includes(q) || (p.description || '').toLowerCase().includes(q)
    ));
}

function renderScProjects(projects) {
    const list = document.getElementById('sc-project-list');
    if (!projects || projects.length === 0) {
        list.innerHTML = '<div style="text-align:center;padding:24px;color:#94a3b8;font-size:13px;">Tidak ada project ditemukan.</div>';
        return;
    }
    list.innerHTML = projects.map(p => {
        if (!p || !p.id) return '';
        const ic = scIconStyles[p.color] ?? scIconStyles.blue;
        const initial = (p.name || '?')[0].toUpperCase();
        const hasShortcut = p.has_shortcut === true;
        return `
        <div class="sc-proj-item" data-project-id="${p.id}">
            <div class="sc-proj-left">
                <div class="sc-proj-icon" style="background:${ic.bg};color:${ic.text};">${initial}</div>
                <div style="min-width:0;">
                    <div class="sc-proj-name">${escHtml(p.name)}</div>
                    ${p.description ? `<div class="sc-proj-desc">${escHtml(p.description.substring(0,44))}${p.description.length > 44 ? '...' : ''}</div>` : ''}
                </div>
            </div>
            <button class="sc-proj-btn ${hasShortcut ? 'added' : 'add'}"
                    id="sc-btn-${p.id}"
                    onclick="toggleShortcut(${p.id}, '${escHtml(p.name)}', '${p.color || 'blue'}', this)"
                    ${hasShortcut ? 'disabled' : ''}>
                ${hasShortcut ? '✓ Added' : '+ Add'}
            </button>
        </div>`;
    }).join('');
}

async function toggleShortcut(projectId, projectName, color, btn) {
    btn.disabled = true;
    btn.textContent = '...';
    try {
        const res = await fetch('/shortcuts', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ project_id: projectId }),
        });
        const data = await res.json();
        if (data.success) {
            btn.textContent = '✓ Added';
            btn.className = 'sc-proj-btn added';
            btn.disabled = true;
            const proj = scAllProjects.find(p => p.id === projectId);
            if (proj) proj.has_shortcut = true;
            addShortcutToSidebar(data.shortcut);
        } else {
            btn.disabled = false;
            btn.textContent = '+ Add';
        }
    } catch (e) {
        console.error('Error adding shortcut:', e);
        btn.disabled = false;
        btn.textContent = '+ Add';
    }
}

function addShortcutToSidebar(sc) {
    if (document.getElementById(`sc-${sc.project_id}`)) return;
    const list = document.getElementById('sb-shortcut-list');
    const name = sc.project_name.length > 22 ? sc.project_name.substring(0, 22) + '...' : sc.project_name;
    const div = document.createElement('div');
    div.className = 'sb-shortcut-item';
    div.id = `sc-${sc.project_id}`;
    div.innerHTML = `
        <a href="/tasks/overview?project_id=${sc.project_id}" class="sb-link">
            <span class="sb-sc-dot sc-${sc.color}"></span>${escHtml(name)}
        </a>
        <button class="sb-sc-remove" onclick="removeShortcut(${sc.project_id})" title="Hapus shortcut">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M18 6L6 18M6 6l12 12"/>
            </svg>
        </button>`;
    list.appendChild(div);
}

async function removeShortcut(projectId) {
    try {
        await fetch(`/shortcuts/${projectId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                'Accept': 'application/json'
            },
        });
        const el = document.getElementById(`sc-${projectId}`);
        if (el) el.remove();
        const proj = scAllProjects.find(p => p.id === projectId);
        if (proj) proj.has_shortcut = false;
        const btn = document.getElementById(`sc-btn-${projectId}`);
        if (btn) { btn.textContent = '+ Add'; btn.className = 'sc-proj-btn add'; btn.disabled = false; }
    } catch (e) {
        console.error('Error removing shortcut:', e);
    }
}

document.getElementById('shortcut-modal-overlay').addEventListener('click', function (e) {
    if (e.target === this) closeShortcutModal();
});

/* ═══════════════════════════════════════════
   SIDEBAR PROFILE POPUP
═══════════════════════════════════════════ */
function toggleProfilePopup() {
    const popup = document.getElementById('sb-profile-popup');
    const chevron = document.getElementById('chv-profile');
    const isOpen = popup.style.display === 'block';
    popup.style.display = isOpen ? 'none' : 'block';
    chevron.classList.toggle('open', !isOpen);
}

document.addEventListener('click', function (e) {
    const footer = document.querySelector('.sb-footer');
    const popup = document.getElementById('sb-profile-popup');
    const chevron = document.getElementById('chv-profile');
    if (footer && !footer.contains(e.target)) {
        popup.style.display = 'none';
        chevron.classList.remove('open');
    }
});

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        closeShortcutModal();
        const logoutModal = document.getElementById('logoutModal');
        if (logoutModal && logoutModal.style.display === 'flex') closeLogoutModal();
        const popup = document.getElementById('sb-profile-popup');
        const chevron = document.getElementById('chv-profile');
        if (popup) { popup.style.display = 'none'; chevron.classList.remove('open'); }
    }
});

const popup = document.getElementById('sb-profile-popup');
if (popup) popup.addEventListener('click', function (e) { e.stopPropagation(); });

function toggleAcc(id) {
    const element = document.getElementById(id);
    const chevron = document.getElementById('chv-' + id);
    if (element) {
        if (element.style.display === 'block') {
            element.style.display = 'none';
            if (chevron) chevron.classList.remove('open');
        } else {
            element.style.display = 'block';
            if (chevron) chevron.classList.add('open');
        }
    }
}

function escHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function refreshUserAvatar() {
    const avatarElements = document.querySelectorAll('.sb-avatar img, .sb-popup-avatar img');
    const timestamp = Date.now();
    avatarElements.forEach(img => {
        const currentSrc = img.src;
        if (currentSrc.includes('/storage/avatars/') || currentSrc.includes('ui-avatars.com')) {
            img.src = currentSrc.split('?')[0] + '?t=' + timestamp;
        }
    });
}

window.refreshUserAvatar = refreshUserAvatar;
</script>