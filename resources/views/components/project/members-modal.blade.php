{{--
    Project Members Modal Component
    Usage: @include('components.project.members-modal')
--}}

<div id="membersModal" class="members-modal" style="display: none;">
    <div class="members-modal-overlay"></div>
    <div class="members-modal-container">
        <div class="members-modal-content">
            <div class="members-modal-header">
                <div>
                    <h3>Project Members</h3>
                    <p class="members-modal-subtitle" id="modalProjectName"></p>
                </div>
                <button class="members-modal-close" onclick="closeMembersModal()">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 6L6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="members-modal-body">
                {{-- Add Member Section --}}
                <div class="members-add-section">
                    <div class="members-add-header">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                        </svg>
                        <span>Add New Member</span>
                    </div>
                    <div class="members-add-form">
                        <div class="members-input-group">
                            <input type="email" 
                                   id="memberEmailInput" 
                                   class="members-email-input" 
                                   placeholder="Enter email address..."
                                   autocomplete="off">
                            <button id="addMemberBtn" class="btn-add-member-submit" onclick="addMemberByEmail()">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 5v14M5 12h14"/>
                                </svg>
                                Add Member
                            </button>
                        </div>
                        <div id="addMemberMessage" class="add-member-message" style="display: none;"></div>
                    </div>
                </div>

                {{-- Current Members List --}}
                <div class="members-list-section">
                    <div class="members-list-header">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 00-3-3.87"/>
                            <path d="M16 3.13a4 4 0 010 7.75"/>
                        </svg>
                        <span>Current Members</span>
                        <span id="membersCount" class="members-count-badge">0</span>
                        <button id="refreshMembersBtn" class="btn-refresh-members" onclick="loadMembers(currentProjectId)" title="Refresh">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M23 4v6h-6M1 20v-6h6"/>
                                <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>
                            </svg>
                        </button>
                    </div>
                    <div id="membersList" class="members-list">
                        <div class="members-loading">Loading members...</div>
                    </div>
                </div>
            </div>

            <div class="members-modal-footer">
                <button class="members-modal-btn secondary" onclick="closeMembersModal()">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
/* Members Modal Styles */
.members-modal {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 10000;
    display: flex;
    align-items: center;
    justify-content: center;
}

.members-modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
}

.members-modal-container {
    position: relative;
    z-index: 10001;
    width: 90%;
    max-width: 550px;
    max-height: 85vh;
    animation: membersModalSlideIn 0.2s ease-out;
}

.members-modal-content {
    background: #fff;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    display: flex;
    flex-direction: column;
    max-height: 85vh;
}

.members-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 20px 24px;
    border-bottom: 1px solid #e9eef3;
}

.members-modal-header h3 {
    font-size: 18px;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 4px 0;
}

.members-modal-subtitle {
    font-size: 13px;
    color: #64748b;
    margin: 0;
}

.members-modal-close {
    background: none;
    border: none;
    cursor: pointer;
    color: #94a3b8;
    padding: 6px;
    border-radius: 8px;
    line-height: 0;
    transition: all 0.15s;
}

.members-modal-close:hover {
    background: #f1f5f9;
    color: #475569;
}

.members-modal-body {
    flex: 1;
    overflow-y: auto;
    padding: 20px 24px;
}

/* Add Member Section */
.members-add-section {
    margin-bottom: 28px;
    background: #f8fafc;
    border-radius: 16px;
    padding: 16px;
}

.members-add-header {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 12px;
}

.members-add-header svg {
    width: 18px;
    height: 18px;
    color: #3b82f6;
}

.members-add-form {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.members-input-group {
    display: flex;
    gap: 10px;
}

.members-email-input {
    flex: 1;
    padding: 12px 16px;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    font-size: 14px;
    outline: none;
    transition: all 0.2s;
    background: white;
}

.members-email-input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.btn-add-member-submit {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 0 20px;
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    white-space: nowrap;
}

.btn-add-member-submit:hover {
    background: #2563eb;
    transform: translateY(-1px);
}

.btn-add-member-submit:active {
    transform: translateY(0);
}

.add-member-message {
    padding: 8px 12px;
    border-radius: 8px;
    font-size: 12px;
    animation: fadeIn 0.3s ease;
}

.add-member-message.success {
    background: #d1fae5;
    color: #065f46;
    border-left: 3px solid #10b981;
}

.add-member-message.error {
    background: #fee2e2;
    color: #991b1b;
    border-left: 3px solid #ef4444;
}

.add-member-message.info {
    background: #dbeafe;
    color: #1e40af;
    border-left: 3px solid #3b82f6;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-5px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Members List Section */
.members-list-section {
    margin-top: 8px;
}

.members-list-header {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 16px;
    padding-bottom: 12px;
    border-bottom: 2px solid #e9eef3;
}

.members-list-header svg {
    width: 18px;
    height: 18px;
    color: #64748b;
}

.members-count-badge {
    background: #e2e8f0;
    padding: 2px 8px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    color: #475569;
}

.btn-refresh-members {
    background: none;
    border: none;
    cursor: pointer;
    padding: 4px;
    border-radius: 6px;
    color: #94a3b8;
    transition: all 0.15s;
    line-height: 0;
    margin-left: auto;
}

.btn-refresh-members:hover {
    background: #f1f5f9;
    color: #3b82f6;
}

.members-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.member-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 16px;
    background: #f8fafc;
    border-radius: 12px;
    transition: all 0.15s;
}

.member-item:hover {
    background: #f1f5f9;
}

.member-info {
    flex: 1;
    min-width: 0;
}

.member-name {
    font-size: 14px;
    font-weight: 600;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.member-role-badge {
    font-size: 10px;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 20px;
    background: #e2e8f0;
    color: #475569;
}

.member-role-badge.admin {
    background: #fef3c7;
    color: #d97706;
}

.member-role-badge.owner {
    background: #fee2e2;
    color: #dc2626;
}

.member-email {
    font-size: 11px;
    color: #64748b;
    margin-top: 4px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.member-role-select {
    padding: 4px 8px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 11px;
    background: white;
    cursor: pointer;
}

.member-actions {
    display: flex;
    gap: 4px;
}

.btn-remove-member {
    background: none;
    border: none;
    cursor: pointer;
    padding: 6px;
    border-radius: 6px;
    color: #94a3b8;
    transition: all 0.15s;
    line-height: 0;
}

.btn-remove-member:hover {
    background: #fee2e2;
    color: #ef4444;
}

.members-loading, .members-empty {
    text-align: center;
    padding: 40px;
    color: #94a3b8;
    font-size: 13px;
}

.members-modal-footer {
    padding: 16px 24px;
    border-top: 1px solid #e9eef3;
    display: flex;
    justify-content: flex-end;
}

.members-modal-btn {
    padding: 8px 20px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s;
    border: none;
    font-family: inherit;
}

.members-modal-btn.secondary {
    background: #f1f5f9;
    color: #475569;
}

.members-modal-btn.secondary:hover {
    background: #e2e8f0;
}

@keyframes membersModalSlideIn {
    from {
        opacity: 0;
        transform: scale(0.95) translateY(-10px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}
</style>

<script>
let currentProjectId = null;
let currentProjectName = null;

function openMembersModal(projectId, projectName) {
    console.log('Opening members modal for project:', projectId, projectName);
    currentProjectId = projectId;
    currentProjectName = projectName;
    document.getElementById('modalProjectName').innerText = projectName;
    document.getElementById('memberEmailInput').value = '';
    document.getElementById('addMemberMessage').style.display = 'none';
    
    const modal = document.getElementById('membersModal');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
    
    loadMembers(projectId);
}

function closeMembersModal() {
    const modal = document.getElementById('membersModal');
    modal.style.display = 'none';
    document.body.style.overflow = '';
    currentProjectId = null;
    currentProjectName = null;
}

function loadMembers(projectId) {
    const membersList = document.getElementById('membersList');
    membersList.innerHTML = '<div class="members-loading">Loading members...</div>';
    
    fetch(`/tasks/projects/${projectId}/members`, {
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
            'Content-Type': 'application/json'
        },
        credentials: 'same-origin'
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Members data:', data);
        if (data.success) {
            if (data.data && data.data.members) {
                renderMembers(data.data.members);
                document.getElementById('membersCount').innerText = data.data.total || data.data.members.length;
            } else if (Array.isArray(data.data)) {
                renderMembers(data.data);
                document.getElementById('membersCount').innerText = data.data.length;
            } else {
                renderMembers([]);
                document.getElementById('membersCount').innerText = '0';
            }
        } else {
            membersList.innerHTML = `<div class="members-empty">Failed to load members: ${data.message || 'Unknown error'}</div>`;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        membersList.innerHTML = `<div class="members-empty">Error loading members: ${error.message}</div>`;
        showMessage('Failed to load members: ' + error.message, 'error');
    });
}

function renderMembers(members) {
    const membersList = document.getElementById('membersList');
    console.log('Rendering members:', members);
    
    if (!members || members.length === 0) {
        membersList.innerHTML = '<div class="members-empty">No members yet. Add your first member!</div>';
        return;
    }
    
    membersList.innerHTML = members.map(member => {
        const isOwner = member.is_owner === true;
        const currentUserId = {{ auth()->id() }};
        const canManage = !isOwner && member.id !== currentUserId;
        
        return `
            <div class="member-item" data-member-id="${member.id}">
                <div class="member-info">
                    <div class="member-name">
                        ${escHtml(member.name)}
                        <span class="member-role-badge ${isOwner ? 'owner' : (member.role || 'member')}">
                            ${isOwner ? 'Owner' : (member.role || 'Member')}
                        </span>
                    </div>
                    <div class="member-email">${escHtml(member.email)}</div>
                </div>
                ${canManage ? `
                    <select class="member-role-select" onchange="updateMemberRole(${member.id}, this.value)">
                        <option value="admin" ${member.role === 'admin' ? 'selected' : ''}>Admin</option>
                        <option value="member" ${member.role === 'member' ? 'selected' : ''}>Member</option>
                        <option value="viewer" ${member.role === 'viewer' ? 'selected' : ''}>Viewer</option>
                    </select>
                    <div class="member-actions">
                        <button class="btn-remove-member" onclick="removeMember(${member.id}, '${escHtml(member.name)}')" title="Remove member">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M18 6L6 18M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                ` : ''}
            </div>
        `;
    }).join('');
}

function addMemberByEmail() {
    const emailInput = document.getElementById('memberEmailInput');
    const email = emailInput.value.trim();
    const messageDiv = document.getElementById('addMemberMessage');
    
    // Clear previous message
    messageDiv.style.display = 'none';
    messageDiv.className = 'add-member-message';
    
    // Validate email
    if (!email) {
        showMessage('Please enter an email address', 'error');
        emailInput.focus();
        return;
    }
    
    if (!isValidEmail(email)) {
        showMessage('Please enter a valid email address', 'error');
        emailInput.focus();
        return;
    }
    
    // Disable button while processing
    const addBtn = document.getElementById('addMemberBtn');
    addBtn.disabled = true;
    addBtn.textContent = 'Adding...';
    showMessage('Checking user...', 'info');
    
    // First, check if user exists
    fetch(`/tasks/members/check?email=${encodeURIComponent(email)}`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
            'Content-Type': 'application/json'
        },
        credentials: 'same-origin'
    })
    .then(response => response.json())
    .then(data => {
        if (!data.exists) {
            showMessage(`User with email "${email}" not found. Please make sure the user is registered.`, 'error');
            addBtn.disabled = false;
            addBtn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg> Add Member';
            return;
        }
        
        // User exists, add to project
        addMemberToProject(data.user_id, data.user_name, email);
    })
    .catch(error => {
        console.error('Error checking user:', error);
        showMessage('Error checking user: ' + error.message, 'error');
        addBtn.disabled = false;
        addBtn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg> Add Member';
    });
}

function addMemberToProject(userId, userName, email) {
    fetch('/tasks/members/add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            project_id: currentProjectId,
            user_id: userId,
            role: 'member'
        })
    })
    .then(response => response.json())
    .then(data => {
        const addBtn = document.getElementById('addMemberBtn');
        addBtn.disabled = false;
        addBtn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg> Add Member';
        
        if (data.success) {
            showMessage(`${userName} (${email}) added to project successfully!`, 'success');
            document.getElementById('memberEmailInput').value = '';
            loadMembers(currentProjectId);
            
            // Auto hide success message after 3 seconds
            setTimeout(() => {
                const msgDiv = document.getElementById('addMemberMessage');
                if (msgDiv && msgDiv.style.display !== 'none') {
                    msgDiv.style.display = 'none';
                }
            }, 3000);
        } else {
            showMessage(data.message || 'Failed to add member', 'error');
        }
    })
    .catch(error => {
        console.error('Error adding member:', error);
        const addBtn = document.getElementById('addMemberBtn');
        addBtn.disabled = false;
        addBtn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg> Add Member';
        showMessage('Error adding member: ' + error.message, 'error');
    });
}

function showMessage(message, type) {
    const messageDiv = document.getElementById('addMemberMessage');
    messageDiv.textContent = message;
    messageDiv.className = `add-member-message ${type}`;
    messageDiv.style.display = 'block';
    
    // Auto hide error/info after 5 seconds, success after 3 seconds
    const duration = type === 'success' ? 3000 : 5000;
    setTimeout(() => {
        if (messageDiv.style.display !== 'none') {
            messageDiv.style.display = 'none';
        }
    }, duration);
}

function isValidEmail(email) {
    const re = /^[^\s@]+@([^\s@]+\.)+[^\s@]+$/;
    return re.test(email);
}

function removeMember(userId, userName) {
    if (!confirm(`Are you sure you want to remove ${userName} from this project?`)) return;
    
    fetch('/tasks/members/remove', {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            project_id: currentProjectId,
            user_id: userId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage(`${userName} removed from project`, 'success');
            loadMembers(currentProjectId);
        } else {
            showMessage(data.message || 'Failed to remove member', 'error');
        }
    })
    .catch(error => {
        console.error('Error removing member:', error);
        showMessage('Error removing member: ' + error.message, 'error');
    });
}

function updateMemberRole(userId, role) {
    fetch('/tasks/members/role', {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            project_id: currentProjectId,
            user_id: userId,
            role: role
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('Role updated successfully', 'success');
            loadMembers(currentProjectId);
        } else {
            showMessage(data.message || 'Failed to update role', 'error');
        }
    })
    .catch(error => {
        console.error('Error updating role:', error);
        showMessage('Error updating role: ' + error.message, 'error');
    });
}

function escHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

// Close modal when clicking overlay
document.addEventListener('click', function(e) {
    const modal = document.getElementById('membersModal');
    if (modal && modal.style.display === 'flex') {
        if (e.target.classList.contains('members-modal-overlay')) {
            closeMembersModal();
        }
    }
});

// Enter key to submit
document.getElementById('memberEmailInput')?.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        addMemberByEmail();
    }
});

// Escape key to close modal
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('membersModal');
        if (modal && modal.style.display === 'flex') {
            closeMembersModal();
        }
    }
});
</script>