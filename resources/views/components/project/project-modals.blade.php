{{--
    Komponen modal untuk Create & Edit Project
    Diinclude di my-projects.blade.php dan team-projects.blade.php
--}}

{{-- ═══════════════════════════════════════════
     NEW PROJECT MODAL
═══════════════════════════════════════════ --}}
<div id="new-proj-overlay"
     style="position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:700;
            display:none;align-items:center;justify-content:center;padding:20px;">
    <div style="background:#fff;border-radius:16px;width:100%;max-width:560px;
                max-height:90vh;display:flex;flex-direction:column;
                box-shadow:0 24px 64px rgba(0,0,0,.18);animation:projModalIn .18s ease;">

        {{-- Header --}}
        <div style="display:flex;align-items:center;justify-content:space-between;
                    padding:20px 24px 16px;border-bottom:1px solid #e5e7eb;flex-shrink:0;">
            <div>
                <div style="font-size:16px;font-weight:700;color:#0f172a;letter-spacing:-.3px;">New Project</div>
                <div style="font-size:12px;color:#94a3b8;margin-top:2px;">Create a new project for your workspace</div>
            </div>
            <button onclick="closeNewProj()"
                    style="background:none;border:none;cursor:pointer;color:#94a3b8;
                           padding:6px;border-radius:8px;line-height:0;transition:background .12s;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6L6 18M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Body --}}
        <div style="flex:1;overflow-y:auto;padding:24px;">
            <form id="new-proj-form">
                @csrf

                {{-- Project Name --}}
                <div style="margin-bottom:18px;">
                    <label style="display:block;font-size:13px;font-weight:600;color:#0f172a;margin-bottom:7px;">
                        Project Name <span style="color:#ef4444;">*</span>
                    </label>
                    <input type="text" name="name" id="np-name" required
                           placeholder="e.g. Website Redesign"
                           style="width:100%;padding:10px 13px;border:1.5px solid #e2e8f0;border-radius:10px;
                                  font-size:14px;color:#0f172a;font-family:inherit;outline:none;
                                  background:#f8fafc;transition:border-color .2s,box-shadow .2s;">
                </div>

                {{-- Type (My Project / Team Project) --}}
                <div style="margin-bottom:18px;">
                    <label style="display:block;font-size:13px;font-weight:600;color:#0f172a;margin-bottom:7px;">
                        Project Type <span style="color:#ef4444;">*</span>
                    </label>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <label id="np-type-personal-wrap"
                               style="display:flex;align-items:center;gap:10px;padding:11px 14px;
                                      border:1.5px solid #3b82f6;border-radius:10px;cursor:pointer;
                                      background:#eff6ff;transition:all .15s;">
                            <input type="radio" name="type" value="personal" checked
                                   onchange="updateTypeStyle()"
                                   style="accent-color:#3b82f6;width:15px;height:15px;">
                            <div>
                                <div style="font-size:13px;font-weight:600;color:#0f172a;">My Project</div>
                                <div style="font-size:11px;color:#64748b;">Only you</div>
                            </div>
                        </label>
                        <label id="np-type-team-wrap"
                               style="display:flex;align-items:center;gap:10px;padding:11px 14px;
                                      border:1.5px solid #e2e8f0;border-radius:10px;cursor:pointer;
                                      background:#f8fafc;transition:all .15s;">
                            <input type="radio" name="type" value="team"
                                   onchange="updateTypeStyle()"
                                   style="accent-color:#3b82f6;width:15px;height:15px;">
                            <div>
                                <div style="font-size:13px;font-weight:600;color:#0f172a;">Team Project</div>
                                <div style="font-size:11px;color:#64748b;">Collaborate with team</div>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Color --}}
                <div style="margin-bottom:18px;">
                    <label style="display:block;font-size:13px;font-weight:600;color:#0f172a;margin-bottom:7px;">Color</label>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        @php
                            $colorOpts = [
                                'blue'   => '#3b82f6',
                                'teal'   => '#2DD4BF',
                                'yellow' => '#f59e0b',
                                'purple' => '#8b5cf6',
                                'pink'   => '#ec4899',
                                'green'  => '#10b981',
                            ];
                        @endphp
                        @foreach($colorOpts as $cKey => $cHex)
                            <label style="cursor:pointer;">
                                <input type="radio" name="color" value="{{ $cKey }}"
                                       {{ $cKey === 'blue' ? 'checked' : '' }}
                                       class="np-color-radio" style="display:none;"
                                       onchange="updateColorStyle()">
                                <span class="np-color-dot" data-color="{{ $cKey }}"
                                      style="display:inline-block;width:26px;height:26px;border-radius:50%;
                                             background:{{ $cHex }};border:3px solid {{ $cKey === 'blue' ? '#fff' : '#fff' }};
                                             box-shadow:{{ $cKey === 'blue' ? '0 0 0 2px #3b82f6' : 'none' }};
                                             transition:box-shadow .15s,transform .15s;cursor:pointer;">
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Description --}}
                <div style="margin-bottom:18px;">
                    <label style="display:block;font-size:13px;font-weight:600;color:#0f172a;margin-bottom:7px;">
                        Description
                    </label>
                    <textarea name="description" rows="3" id="np-desc"
                              placeholder="Brief description of this project..."
                              style="width:100%;padding:10px 13px;border:1.5px solid #e2e8f0;border-radius:10px;
                                     font-size:14px;color:#0f172a;font-family:inherit;outline:none;
                                     background:#f8fafc;resize:vertical;line-height:1.6;
                                     transition:border-color .2s,box-shadow .2s;"></textarea>
                </div>

                {{-- Access Key --}}
                <div style="margin-bottom:18px;">
                    <label style="display:block;font-size:13px;font-weight:600;color:#0f172a;margin-bottom:4px;">
                        Access Key
                        <span style="font-weight:400;color:#94a3b8;font-size:12px;">(optional)</span>
                    </label>
                    <div style="font-size:12px;color:#94a3b8;margin-bottom:7px;">
                        Protect this project with a key — only people with the key can join.
                    </div>
                    <input type="text" name="access_key" id="np-key"
                           placeholder="Leave blank for open access"
                           style="width:100%;padding:10px 13px;border:1.5px solid #e2e8f0;border-radius:10px;
                                  font-size:14px;color:#0f172a;font-family:inherit;outline:none;
                                  background:#f8fafc;transition:border-color .2s,box-shadow .2s;">
                </div>

                {{-- Due Date --}}
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:18px;">
                    <div>
                        <label style="display:block;font-size:13px;font-weight:600;color:#0f172a;margin-bottom:7px;">Start Date</label>
                        <input type="date" name="start_date"
                               style="width:100%;padding:10px 13px;border:1.5px solid #e2e8f0;border-radius:10px;
                                      font-size:14px;color:#0f172a;font-family:inherit;outline:none;
                                      background:#f8fafc;transition:border-color .2s;">
                    </div>
                    <div>
                        <label style="display:block;font-size:13px;font-weight:600;color:#0f172a;margin-bottom:7px;">Due Date</label>
                        <input type="date" name="due_date"
                               style="width:100%;padding:10px 13px;border:1.5px solid #e2e8f0;border-radius:10px;
                                      font-size:14px;color:#0f172a;font-family:inherit;outline:none;
                                      background:#f8fafc;transition:border-color .2s;">
                    </div>
                </div>

                {{-- Invite People --}}
                <div style="margin-bottom:6px;">
                    <label style="display:block;font-size:13px;font-weight:600;color:#0f172a;margin-bottom:4px;">
                        Invite People
                        <span style="font-weight:400;color:#94a3b8;font-size:12px;">(optional)</span>
                    </label>
                    <div style="font-size:12px;color:#94a3b8;margin-bottom:8px;">
                        Add members and assign their role in this project.
                    </div>

                    <div id="np-invite-list" style="display:flex;flex-direction:column;gap:8px;margin-bottom:10px;"></div>

                    <button type="button" onclick="addInviteRow()"
                            style="display:inline-flex;align-items:center;gap:6px;padding:7px 13px;
                                   border:1.5px dashed #cbd5e1;border-radius:9px;background:none;
                                   font-size:13px;color:#64748b;cursor:pointer;font-family:inherit;
                                   transition:border-color .15s,color .15s;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>
                        Add member
                    </button>
                </div>

            </form>
        </div>

        {{-- Footer --}}
        <div style="padding:16px 24px;border-top:1px solid #e5e7eb;display:flex;
                    align-items:center;justify-content:flex-end;gap:10px;flex-shrink:0;">
            <button onclick="closeNewProj()"
                    style="padding:9px 18px;border:1.5px solid #e2e8f0;border-radius:9px;
                           background:#fff;font-size:13.5px;font-weight:500;color:#64748b;
                           cursor:pointer;font-family:inherit;transition:all .15s;">
                Cancel
            </button>
            <button onclick="submitNewProj()"
                    style="padding:9px 20px;border:none;border-radius:9px;
                           background:#3b82f6;font-size:13.5px;font-weight:700;color:#fff;
                           cursor:pointer;font-family:inherit;transition:background .15s;
                           display:flex;align-items:center;gap:6px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Create Project
            </button>
        </div>

    </div>
</div>

{{-- ═══════════════════════════════════════════
     EDIT PROJECT MODAL
═══════════════════════════════════════════ --}}
<div id="edit-proj-overlay"
     style="position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:700;
            display:none;align-items:center;justify-content:center;padding:20px;">
    <div style="background:#fff;border-radius:16px;width:100%;max-width:520px;
                max-height:90vh;display:flex;flex-direction:column;
                box-shadow:0 24px 64px rgba(0,0,0,.18);animation:projModalIn .18s ease;">

        {{-- Header --}}
        <div style="display:flex;align-items:center;justify-content:space-between;
                    padding:20px 24px 16px;border-bottom:1px solid #e5e7eb;flex-shrink:0;">
            <div>
                <div style="font-size:16px;font-weight:700;color:#0f172a;letter-spacing:-.3px;">Edit Project</div>
                <div style="font-size:12px;color:#94a3b8;margin-top:2px;" id="edit-proj-subheader">Update project details</div>
            </div>
            <button onclick="closeEditProj()"
                    style="background:none;border:none;cursor:pointer;color:#94a3b8;
                           padding:6px;border-radius:8px;line-height:0;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6L6 18M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Body --}}
        <div style="flex:1;overflow-y:auto;padding:24px;">
            <form id="edit-proj-form">
                @csrf
                <input type="hidden" name="_method" value="PUT">

                {{-- Name --}}
                <div style="margin-bottom:18px;">
                    <label style="display:block;font-size:13px;font-weight:600;color:#0f172a;margin-bottom:7px;">
                        Project Name <span style="color:#ef4444;">*</span>
                    </label>
                    <input type="text" name="name" id="ep-name" required
                           style="width:100%;padding:10px 13px;border:1.5px solid #e2e8f0;border-radius:10px;
                                  font-size:14px;color:#0f172a;font-family:inherit;outline:none;
                                  background:#f8fafc;transition:border-color .2s,box-shadow .2s;">
                </div>

                {{-- Color --}}
                <div style="margin-bottom:18px;">
                    <label style="display:block;font-size:13px;font-weight:600;color:#0f172a;margin-bottom:7px;">Color</label>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;" id="ep-colors">
                        @foreach($colorOpts as $cKey => $cHex)
                            <label style="cursor:pointer;">
                                <input type="radio" name="color" value="{{ $cKey }}"
                                       class="ep-color-radio" style="display:none;"
                                       onchange="updateEpColorStyle()">
                                <span class="ep-color-dot" data-color="{{ $cKey }}"
                                      style="display:inline-block;width:26px;height:26px;border-radius:50%;
                                             background:{{ $cHex }};border:3px solid #fff;
                                             box-shadow:none;transition:box-shadow .15s;cursor:pointer;">
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Description --}}
                <div style="margin-bottom:18px;">
                    <label style="display:block;font-size:13px;font-weight:600;color:#0f172a;margin-bottom:7px;">Description</label>
                    <textarea name="description" id="ep-desc" rows="3"
                              style="width:100%;padding:10px 13px;border:1.5px solid #e2e8f0;border-radius:10px;
                                     font-size:14px;color:#0f172a;font-family:inherit;outline:none;
                                     background:#f8fafc;resize:vertical;line-height:1.6;
                                     transition:border-color .2s;"></textarea>
                </div>

                {{-- Status --}}
                <div style="margin-bottom:18px;">
                    <label style="display:block;font-size:13px;font-weight:600;color:#0f172a;margin-bottom:7px;">Status</label>
                    <select name="status" id="ep-status"
                            style="width:100%;padding:10px 13px;border:1.5px solid #e2e8f0;border-radius:10px;
                                   font-size:14px;color:#0f172a;font-family:inherit;outline:none;
                                   background:#f8fafc;appearance:none;
                                   background-image:url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%239ca3af' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E\");
                                   background-repeat:no-repeat;background-position:right 12px center;background-size:16px;">
                        <option value="active">Active</option>
                        <option value="on_hold">On Hold</option>
                        <option value="completed">Completed</option>
                        <option value="archived">Archived</option>
                    </select>
                </div>

                {{-- Due Date --}}
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div>
                        <label style="display:block;font-size:13px;font-weight:600;color:#0f172a;margin-bottom:7px;">Start Date</label>
                        <input type="date" name="start_date" id="ep-start"
                               style="width:100%;padding:10px 13px;border:1.5px solid #e2e8f0;border-radius:10px;
                                      font-size:14px;color:#0f172a;font-family:inherit;outline:none;
                                      background:#f8fafc;">
                    </div>
                    <div>
                        <label style="display:block;font-size:13px;font-weight:600;color:#0f172a;margin-bottom:7px;">Due Date</label>
                        <input type="date" name="due_date" id="ep-due"
                               style="width:100%;padding:10px 13px;border:1.5px solid #e2e8f0;border-radius:10px;
                                      font-size:14px;color:#0f172a;font-family:inherit;outline:none;
                                      background:#f8fafc;">
                    </div>
                </div>

            </form>
        </div>

        {{-- Footer --}}
        <div style="padding:16px 24px;border-top:1px solid #e5e7eb;display:flex;
                    align-items:center;justify-content:flex-end;gap:10px;flex-shrink:0;">
            <button onclick="closeEditProj()"
                    style="padding:9px 18px;border:1.5px solid #e2e8f0;border-radius:9px;
                           background:#fff;font-size:13.5px;font-weight:500;color:#64748b;
                           cursor:pointer;font-family:inherit;transition:all .15s;">
                Cancel
            </button>
            <button onclick="submitEditProj()"
                    style="padding:9px 20px;border:none;border-radius:9px;
                           background:#3b82f6;font-size:13.5px;font-weight:700;color:#fff;
                           cursor:pointer;font-family:inherit;transition:background .15s;
                           display:flex;align-items:center;gap:6px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 13l4 4L19 7"/>
                </svg>
                Save Changes
            </button>
        </div>

    </div>
</div>

<style>
@keyframes projModalIn {
    from { opacity:0; transform:scale(.96) translateY(10px); }
    to   { opacity:1; transform:scale(1) translateY(0); }
}
/* Input focus state */
#new-proj-form input:focus,
#new-proj-form textarea:focus,
#new-proj-form select:focus,
#edit-proj-form input:focus,
#edit-proj-form textarea:focus,
#edit-proj-form select:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59,130,246,.1);
    background: #fff;
}
.invite-row {
    display: grid;
    grid-template-columns: 1fr auto auto;
    gap: 8px;
    align-items: center;
}
.invite-row input[type="email"] {
    width:100%;padding:9px 12px;border:1.5px solid #e2e8f0;border-radius:9px;
    font-size:13.5px;color:#0f172a;font-family:inherit;outline:none;background:#f8fafc;
    transition:border-color .2s,box-shadow .2s;
}
.invite-row input[type="email"]:focus {
    border-color:#3b82f6;background:#fff;box-shadow:0 0 0 3px rgba(59,130,246,.1);
}
.invite-row-remove {
    background:none;border:none;cursor:pointer;color:#94a3b8;padding:4px;
    border-radius:6px;line-height:0;transition:color .15s;flex-shrink:0;
}
.invite-row-remove:hover { color:#ef4444; }

/* Custom role select */
.role-select-wrap {
    position: relative;
    flex-shrink: 0;
}
.role-select-btn {
    display: flex; align-items: center; gap: 6px;
    padding: 8px 12px;
    border: 1.5px solid #e2e8f0; border-radius: 9px;
    background: #f8fafc; cursor: pointer; font-family: inherit;
    font-size: 13px; font-weight: 500; color: #0f172a;
    transition: border-color .15s, background .15s;
    white-space: nowrap;
}
.role-select-btn:hover { border-color: #3b82f6; background: #fff; }
.role-select-btn.open { border-color: #3b82f6; background: #fff; box-shadow: 0 0 0 3px rgba(59,130,246,.1); }
.role-select-btn svg { color: #94a3b8; transition: transform .2s; flex-shrink:0; }
.role-select-btn.open svg { transform: rotate(180deg); }
.role-select-label { min-width: 52px; }

.role-dropdown-menu {
    position: absolute; top: calc(100% + 6px); right: 0;
    background: #fff; border: 1px solid #e2e8f0; border-radius: 10px;
    box-shadow: 0 8px 24px rgba(0,0,0,.1);
    min-width: 150px; z-index: 800; overflow: hidden;
    display: none; animation: roleDropIn .14s ease;
}
.role-dropdown-menu.open { display: block; }
@keyframes roleDropIn {
    from { opacity:0; transform:translateY(-6px); }
    to   { opacity:1; transform:translateY(0); }
}
.role-option {
    display: flex; align-items: center; gap: 10px;
    width: 100%; padding: 10px 14px;
    background: none; border: none; cursor: pointer;
    font-family: inherit; font-size: 13px; font-weight: 500; color: #374151;
    text-align: left; transition: background .1s;
}
.role-option:hover { background: #f8fafc; }
.role-option.active { color: #0f172a; background: #f0f7ff; }
.role-opt-dot {
    width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0;
}
.role-opt-check { margin-left: auto; flex-shrink: 0; }
</style>

<script>
/* ═══════════════════════════
   NEW PROJECT MODAL - AJAX SUBMIT
═══════════════════════════ */
function openNewProj() {
    document.getElementById('new-proj-overlay').style.display = 'flex';
    document.body.style.overflow = 'hidden';
    document.getElementById('np-name').focus();
}
function closeNewProj() {
    document.getElementById('new-proj-overlay').style.display = 'none';
    document.body.style.overflow = '';
    document.getElementById('new-proj-form').reset();
    document.getElementById('np-invite-list').innerHTML = '';
    updateTypeStyle();
    updateColorStyle();
}

async function submitNewProj() {
    const form = document.getElementById('new-proj-form');
    const submitBtn = document.querySelector('#new-proj-overlay button[onclick="submitNewProj()"]');
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = `
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="animation: spin 1s linear infinite;">
            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none"/>
            <path d="M12 2a10 10 0 0 1 10 10" stroke="currentColor" stroke-width="2" fill="none"/>
        </svg>
        Creating...
    `;
    
    const formData = new FormData(form);
    const data = {};
    
    formData.forEach((value, key) => {
        if (key.startsWith('invites[')) {
            const match = key.match(/invites\[(\d+)\]\[(\w+)\]/);
            if (match) {
                const idx = match[1];
                const field = match[2];
                if (!data.invites) data.invites = [];
                if (!data.invites[idx]) data.invites[idx] = {};
                data.invites[idx][field] = value;
            }
        } else if (key !== '_method' && key !== '_token') {
            data[key] = value;
        }
    });
    
    if (data.invites) {
        data.invites = data.invites.filter(inv => inv && inv.email && inv.email.trim() !== '');
    }
    
    try {
        const response = await fetch('{{ route("projects.store.ajax") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast(result.message, 'success');
            closeNewProj();
            location.reload();
        } else {
            showToast(result.message || 'Failed to create project', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('Error creating project', 'error');
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = `
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Create Project
        `;
    }
}

// Type radio styling
function updateTypeStyle() {
    const radios = document.querySelectorAll('input[name="type"]');
    radios.forEach(r => {
        const wrap = r.closest('label');
        if (!wrap) return;
        if (r.checked) {
            wrap.style.borderColor = '#3b82f6';
            wrap.style.background  = '#eff6ff';
        } else {
            wrap.style.borderColor = '#e2e8f0';
            wrap.style.background  = '#f8fafc';
        }
    });
}

// Color radio styling (new)
const colorHexMap = {
    blue:'#3b82f6',teal:'#2DD4BF',yellow:'#f59e0b',purple:'#8b5cf6',pink:'#ec4899',green:'#10b981'
};
function updateColorStyle() {
    document.querySelectorAll('.np-color-radio').forEach(r => {
        const dot = r.nextElementSibling;
        dot.style.boxShadow = r.checked ? `0 0 0 2.5px ${colorHexMap[r.value]}` : 'none';
        dot.style.transform = r.checked ? 'scale(1.15)' : 'scale(1)';
    });
}
document.querySelectorAll('.np-color-radio').forEach(r => r.addEventListener('change', updateColorStyle));
updateColorStyle();

// Invite rows
let inviteCount = 0;
function addInviteRow() {
    inviteCount++;
    const list = document.getElementById('np-invite-list');
    const row = document.createElement('div');
    row.className = 'invite-row';
    row.id = `inv-${inviteCount}`;
    row.innerHTML = `
        <input type="email" name="invites[${inviteCount}][email]" placeholder="email@example.com">
        <div class="role-select-wrap" data-index="${inviteCount}">
            <input type="hidden" name="invites[${inviteCount}][role]" value="member" class="role-hidden">
            <button type="button" class="role-select-btn" onclick="toggleRoleDropdown(this)">
                <span class="role-select-label">Member</span>
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
            </button>
            <div class="role-dropdown-menu">
                <button type="button" class="role-option active" data-value="member" onclick="selectRole(this, 'member')">
                    <span class="role-opt-dot" style="background:#3b82f6;"></span>
                    <span>Member</span>
                    <svg class="role-opt-check" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2.5"><path d="M5 13l4 4L19 7"/></svg>
                </button>
                <button type="button" class="role-option" data-value="admin" onclick="selectRole(this, 'admin')">
                    <span class="role-opt-dot" style="background:#8b5cf6;"></span>
                    <span>Admin</span>
                    <svg class="role-opt-check" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2.5" style="display:none;"><path d="M5 13l4 4L19 7"/></svg>
                </button>
                <button type="button" class="role-option" data-value="viewer" onclick="selectRole(this, 'viewer')">
                    <span class="role-opt-dot" style="background:#94a3b8;"></span>
                    <span>Viewer</span>
                    <svg class="role-opt-check" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2.5" style="display:none;"><path d="M5 13l4 4L19 7"/></svg>
                </button>
            </div>
        </div>
        <button type="button" class="invite-row-remove" onclick="removeInviteRow('inv-${inviteCount}')">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M18 6L6 18M6 6l12 12"/>
            </svg>
        </button>`;
    list.appendChild(row);
}
function removeInviteRow(id) {
    document.getElementById(id)?.remove();
}

// Close on overlay click
document.getElementById('new-proj-overlay').addEventListener('click', function(e) {
    if (e.target === this) closeNewProj();
});

/* ═══════════════════════════
   EDIT PROJECT MODAL - AJAX SUBMIT (FIXED)
═══════════════════════════ */
function openEditProj(projectId, name, desc, color, status, startDate, dueDate) {
    // SIMPAN PROJECT ID UNTUK DIGUNAKAN DI SUBMIT
    window.currentEditProjectId = projectId;
    
    document.getElementById('ep-name').value   = name   || '';
    document.getElementById('ep-desc').value   = desc   || '';
    document.getElementById('ep-status').value = status || 'active';
    document.getElementById('ep-start').value  = startDate || '';
    document.getElementById('ep-due').value    = dueDate   || '';
    document.getElementById('edit-proj-subheader').textContent = name || 'Update project details';
    
    // Set color radio
    document.querySelectorAll('.ep-color-radio').forEach(r => {
        r.checked = (r.value === color);
    });
    updateEpColorStyle();
    
    document.getElementById('edit-proj-overlay').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeEditProj() {
    document.getElementById('edit-proj-overlay').style.display = 'none';
    document.body.style.overflow = '';
}

async function submitEditProj() {
    const form = document.getElementById('edit-proj-form');
    const submitBtn = document.querySelector('#edit-proj-overlay button[onclick="submitEditProj()"]');
    
    // AMBIL PROJECT ID DARI DATA YANG DISIMPAN SAAT MODAL DIBUKA
    let projectId = window.currentEditProjectId;
    
    if (!projectId) {
        showToast('Project ID not found', 'error');
        submitBtn.disabled = false;
        submitBtn.innerHTML = `
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M5 13l4 4L19 7"/>
            </svg>
            Save Changes
        `;
        return;
    }
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = `
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="animation: spin 1s linear infinite;">
            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none"/>
            <path d="M12 2a10 10 0 0 1 10 10" stroke="currentColor" stroke-width="2" fill="none"/>
        </svg>
        Saving...
    `;
    
    const formData = new FormData(form);
    const data = {};
    formData.forEach((value, key) => {
        if (key !== '_method' && key !== '_token') {
            data[key] = value;
        }
    });
    
    try {
        const response = await fetch(`/projects/ajax/${projectId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast(result.message, 'success');
            closeEditProj();
            location.reload();
        } else {
            showToast(result.message || 'Failed to update project', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('Error updating project', 'error');
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = `
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M5 13l4 4L19 7"/>
            </svg>
            Save Changes
        `;
    }
}

function updateEpColorStyle() {
    document.querySelectorAll('.ep-color-radio').forEach(r => {
        const dot = r.nextElementSibling;
        dot.style.boxShadow = r.checked ? `0 0 0 2.5px ${colorHexMap[r.value]}` : 'none';
        dot.style.transform = r.checked ? 'scale(1.15)' : 'scale(1)';
    });
}
document.querySelectorAll('.ep-color-radio').forEach(r => r.addEventListener('change', updateEpColorStyle));

document.getElementById('edit-proj-overlay').addEventListener('click', function(e) {
    if (e.target === this) closeEditProj();
});

/* ═══════════════════════════
   DELETE PROJECT - AJAX
═══════════════════════════ */
async function deleteProject(projectId, projectName, cardElement) {
    if (!confirm(`Hapus project "${projectName}"?`)) return;
    
    try {
        const response = await fetch(`/projects/ajax/${projectId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast(result.message, 'success');
            if (cardElement) {
                cardElement.remove();
            } else {
                location.reload();
            }
        } else {
            showToast(result.message || 'Failed to delete project', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('Error deleting project', 'error');
    }
}

/* ═══════════════════════════
   TOAST NOTIFICATION
═══════════════════════════ */
function showToast(message, type = 'success') {
    const existingToast = document.querySelector('.toast-notification');
    if (existingToast) existingToast.remove();
    
    const toast = document.createElement('div');
    toast.className = `toast-notification toast-${type}`;
    toast.innerHTML = `
        <div class="toast-icon">${type === 'success' ? '✓' : '✕'}</div>
        <div class="toast-message">${message}</div>
    `;
    
    toast.style.cssText = `
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: ${type === 'success' ? '#10b981' : '#ef4444'};
        color: white;
        padding: 12px 20px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 14px;
        font-weight: 500;
        z-index: 1000;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        animation: toastSlideIn 0.3s ease;
        font-family: inherit;
    `;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'toastSlideOut 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Add toast animations if not exists
if (!document.querySelector('#toast-animations')) {
    const styleToast = document.createElement('style');
    styleToast.id = 'toast-animations';
    styleToast.textContent = `
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        @keyframes toastSlideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes toastSlideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    `;
    document.head.appendChild(styleToast);
}

/* ═══════════════════════════
   ROLE DROPDOWN
═══════════════════════════ */
function toggleRoleDropdown(btn) {
    const menu = btn.nextElementSibling;
    const isOpen = menu.classList.contains('open');
    document.querySelectorAll('.role-dropdown-menu.open').forEach(m => {
        m.classList.remove('open');
        m.previousElementSibling?.classList.remove('open');
    });
    if (!isOpen) {
        menu.classList.add('open');
        btn.classList.add('open');
    }
}

function selectRole(optBtn, value) {
    const menu = optBtn.closest('.role-dropdown-menu');
    const wrap = menu.closest('.role-select-wrap');
    const triggerBtn = wrap.querySelector('.role-select-btn');
    const label = triggerBtn.querySelector('.role-select-label');
    const hidden = wrap.querySelector('.role-hidden');

    hidden.value = value;
    label.textContent = optBtn.querySelector('span:not(.role-opt-dot)').textContent;

    menu.querySelectorAll('.role-option').forEach(o => {
        o.classList.remove('active');
        o.querySelector('.role-opt-check').style.display = 'none';
    });
    optBtn.classList.add('active');
    optBtn.querySelector('.role-opt-check').style.display = 'block';

    menu.classList.remove('open');
    triggerBtn.classList.remove('open');
}

document.addEventListener('click', function(e) {
    if (!e.target.closest('.role-select-wrap')) {
        document.querySelectorAll('.role-dropdown-menu.open').forEach(m => {
            m.classList.remove('open');
            m.previousElementSibling?.classList.remove('open');
        });
    }
});

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') { closeNewProj(); closeEditProj(); }
});
</script>