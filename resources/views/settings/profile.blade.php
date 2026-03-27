@extends('layouts.app')
@section('title', 'Profile Settings')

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
            <x-settings.tabs active="profile" />

            {{-- Content --}}
            <div style="padding:24px 28px;">
                <form method="POST" action="{{ route('settings.profile.update') }}" enctype="multipart/form-data" id="profile-form">
                    @csrf
                    @method('PUT')

                    {{-- Avatar --}}
                    <div style="display:flex; align-items:center; gap:16px; padding-bottom:20px; margin-bottom:20px; border-bottom:1px solid var(--border);">
                        <div style="position: relative;">
                            <div style="width:64px; height:64px; border-radius:50%; overflow:hidden; background:#F3F4F6; border:2px solid var(--border); display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                @if(auth()->user()->avatar)
                                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
                                         id="avatar-preview" style="width:100%;height:100%;object-fit:cover;" alt="avatar">
                                @else
                                    <svg id="avatar-placeholder" style="width:32px;height:32px;color:#D1D5DB;" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 12a5 5 0 100-10 5 5 0 000 10zm0 2c-5.33 0-8 2.67-8 4v1h16v-1c0-1.33-2.67-4-8-4z"/>
                                    </svg>
                                    <img id="avatar-preview" style="width:100%;height:100%;object-fit:cover;display:none;" alt="preview">
                                @endif
                            </div>
                            <button type="button" 
                                    onclick="document.getElementById('avatar-input').click()"
                                    style="position: absolute; bottom: -5px; right: -5px; width: 28px; height: 28px; 
                                           background: #6366F1; border: 2px solid white; border-radius: 50%; 
                                           display: flex; align-items: center; justify-content: center;
                                           cursor: pointer; transition: all 0.15s;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                                    <path d="M20 14.66V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h5.34"></path>
                                    <polygon points="18 2 22 6 12 16 8 16 8 12 18 2"></polygon>
                                </svg>
                            </button>
                        </div>
                        <div>
                            <label for="avatar-input"
                                   style="display:inline-flex; align-items:center; gap:7px; padding:7px 14px;
                                          border:1px solid var(--border); border-radius:8px; font-size:13px;
                                          color:var(--text-2); background:var(--card-bg); cursor:pointer;
                                          transition:background .12s;">
                                <svg style="width:14px;height:14px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                                    <polyline points="17 8 12 3 7 8"/>
                                    <line x1="12" y1="3" x2="12" y2="15"/>
                                </svg>
                                Upload Avatar
                            </label>
                            <input type="file" id="avatar-input" name="avatar" accept="image/*" style="display:none;">
                            <p style="font-size:11px; color:var(--text-3); margin-top:5px;">JPG, PNG or GIF · Max 2MB</p>
                        </div>
                    </div>

                    {{-- Fields --}}
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px 24px;">

                        <div>
                            <label style="display:block; font-size:13px; font-weight:500; color:var(--text-1); margin-bottom:6px;">Full Name</label>
                            <input type="text" name="name"
                                   value="{{ old('name', auth()->user()->name) }}"
                                   placeholder="Your full name"
                                   class="form-input @error('name') is-invalid @enderror"
                                   style="width:100%; padding:9px 13px; border:1px solid var(--border); border-radius:8px;
                                          font-family:'DM Sans',sans-serif; font-size:13px; color:var(--text-1);
                                          background:#F9FAFB; outline:none; transition:border-color .15s;">
                            @error('name') 
                                <p style="margin-top:4px;font-size:11.5px;color:#EF4444; display:flex; align-items:center; gap:4px;">
                                    <svg style="width:12px;height:12px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"/>
                                        <line x1="12" y1="8" x2="12" y2="12"/>
                                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    {{ $message }}
                                </p> 
                            @enderror
                        </div>

                        <div>
                            <label style="display:block; font-size:13px; font-weight:500; color:var(--text-1); margin-bottom:6px;">Email</label>
                            <input type="email" name="email"
                                   value="{{ old('email', auth()->user()->email) }}"
                                   placeholder="your@email.com"
                                   class="form-input @error('email') is-invalid @enderror"
                                   style="width:100%; padding:9px 13px; border:1px solid var(--border); border-radius:8px;
                                          font-family:'DM Sans',sans-serif; font-size:13px; color:var(--text-1);
                                          background:#F9FAFB; outline:none; transition:border-color .15s;">
                            @error('email') 
                                <p style="margin-top:4px;font-size:11.5px;color:#EF4444; display:flex; align-items:center; gap:4px;">
                                    <svg style="width:12px;height:12px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"/>
                                        <line x1="12" y1="8" x2="12" y2="12"/>
                                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    {{ $message }}
                                </p> 
                            @enderror
                        </div>

                    </div>

                    {{-- Success Message --}}
                    @if(session('success'))
                        <div style="margin-top:16px; display:flex; align-items:center; gap:8px; font-size:13px;
                                    color:#065F46; background:#D1FAE5; border:1px solid #6EE7B7; padding:10px 14px; border-radius:8px;">
                            <svg style="width:15px;height:15px;flex-shrink:0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Error Message --}}
                    @if(session('error'))
                        <div style="margin-top:16px; display:flex; align-items:center; gap:8px; font-size:13px;
                                    color:#991B1B; background:#FEE2E2; border:1px solid #FCA5A5; padding:10px 14px; border-radius:8px;">
                            <svg style="width:15px;height:15px;flex-shrink:0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="12" y1="8" x2="12" y2="12"/>
                                <line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                            {{ session('error') }}
                        </div>
                    @endif

                    <div style="margin-top:20px; padding-top:18px; border-top:1px solid var(--border); display:flex; gap:12px; align-items:center;">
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
                        
                        @if(auth()->user()->avatar)
                            <button type="button" 
                                    onclick="removeAvatar()"
                                    style="display:inline-flex; align-items:center; gap:6px; padding:9px 18px;
                                           background:transparent; color:#EF4444; border:1px solid #FEE2E2; border-radius:8px;
                                           font-family:'DM Sans',sans-serif; font-size:13.5px; font-weight:500;
                                           cursor:pointer; transition:all .15s;">
                                <svg style="width:14px;height:14px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="3 6 5 6 21 6"></polyline>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                </svg>
                                Remove Avatar
                            </button>
                        @endif
                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- Crop Modal --}}
    <div id="crop-modal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.8); z-index:10000; align-items:center; justify-content:center;">
        <div style="background:white; border-radius:16px; max-width:600px; width:90%; max-height:90vh; overflow:auto;">
            <div style="padding:20px 24px; border-bottom:1px solid #E5E7EB; display:flex; justify-content:space-between; align-items:center;">
                <h3 style="font-size:18px; font-weight:600;">Crop Avatar</h3>
                <button onclick="closeCropModal()" style="background:none; border:none; cursor:pointer; padding:4px;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 6L6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div style="padding:24px;">
                <div style="text-align:center; margin-bottom:20px;">
                    <img id="crop-image" style="max-width:100%; max-height:400px; margin:0 auto;">
                </div>
                <div style="display:flex; gap:12px; justify-content:flex-end; margin-top:20px;">
                    <button onclick="closeCropModal()" style="padding:8px 16px; border:1px solid #E5E7EB; border-radius:6px; background:white; cursor:pointer;">Cancel</button>
                    <button onclick="applyCrop()" style="padding:8px 20px; background:#6366F1; color:white; border:none; border-radius:6px; cursor:pointer;">Apply</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Custom Modal for Confirmation --}}
    <div id="confirm-modal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
        <div style="background:white; border-radius:12px; padding:24px; max-width:400px; width:90%;">
            <h3 style="font-size:18px; font-weight:600; margin-bottom:12px;">Confirm Action</h3>
            <p style="color:#6B7280; margin-bottom:24px;">Are you sure you want to remove your avatar?</p>
            <div style="display:flex; gap:12px; justify-content:flex-end;">
                <button onclick="closeModal()" style="padding:8px 16px; border:1px solid #E5E7EB; border-radius:6px; background:white; cursor:pointer;">Cancel</button>
                <button onclick="confirmRemoveAvatar()" style="padding:8px 16px; background:#EF4444; color:white; border:none; border-radius:6px; cursor:pointer;">Remove</button>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css">

<script>
let cropper = null;
let currentFile = null;

// Avatar preview with crop
document.getElementById('avatar-input')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;
    
    // Validate file size (max 2MB)
    if (file.size > 2 * 1024 * 1024) {
        showNotification('error', 'File too large. Maximum size is 2MB.');
        this.value = '';
        return;
    }
    
    // Validate file type
    if (!file.type.match('image.*')) {
        showNotification('error', 'Please select an image file (JPG, PNG, or GIF)');
        this.value = '';
        return;
    }
    
    currentFile = file;
    
    // Read file and show crop modal
    const reader = new FileReader();
    reader.onload = function(ev) {
        const cropImage = document.getElementById('crop-image');
        cropImage.src = ev.target.result;
        
        // Show crop modal
        document.getElementById('crop-modal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        // Initialize cropper
        setTimeout(() => {
            if (cropper) cropper.destroy();
            cropper = new Cropper(cropImage, {
                aspectRatio: 1,
                viewMode: 2,
                dragMode: 'move',
                cropBoxMovable: true,
                cropBoxResizable: true,
                background: true,
                autoCropArea: 1,
                responsive: true,
                center: true,
                highlight: true,
                modal: true,
                guides: true
            });
        }, 100);
    };
    reader.readAsDataURL(file);
});

function closeCropModal() {
    if (cropper) {
        cropper.destroy();
        cropper = null;
    }
    document.getElementById('crop-modal').style.display = 'none';
    document.body.style.overflow = '';
    document.getElementById('avatar-input').value = '';
}

function applyCrop() {
    if (!cropper || !currentFile) return;
    
    // Get cropped image as blob
    cropper.getCroppedCanvas().toBlob((blob) => {
        // Create form data with cropped image
        const formData = new FormData();
        formData.append('avatar', blob, currentFile.name);
        
        // Show loading state
        const btn = document.querySelector('#crop-modal button[onclick="applyCrop()"]');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<span class="spinner" style="width:14px;height:14px;border:2px solid rgba(255,255,255,0.3);border-top-color:white;border-radius:50%;animation:spin 0.8s linear infinite;margin-right:6px;"></span> Uploading...';
        btn.disabled = true;
        
        // Upload cropped image to avatar upload endpoint
        fetch('{{ route("profile.avatar.upload") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => { throw err; });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                showNotification('success', data.message || 'Avatar updated successfully');
                
                // Update preview
                const preview = document.getElementById('avatar-preview');
                const placeholder = document.getElementById('avatar-placeholder');
                
                if (preview) {
                    preview.src = URL.createObjectURL(blob);
                    preview.style.display = 'block';
                }
                if (placeholder) placeholder.style.display = 'none';
                
                // Close modal and reload after a moment
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                showNotification('error', data.message || 'Failed to update avatar');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('error', error.message || 'An error occurred while uploading avatar');
        })
        .finally(() => {
            btn.innerHTML = originalText;
            btn.disabled = false;
            closeCropModal();
        });
    }, currentFile.type);
}

// Modal functions
function openModal() {
    document.getElementById('confirm-modal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('confirm-modal').style.display = 'none';
}

// Remove avatar function
function removeAvatar() {
    openModal();
}

function confirmRemoveAvatar() {
    closeModal();
    
    // Show loading state
    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<span class="spinner" style="width:14px;height:14px;border:2px solid rgba(255,255,255,0.3);border-top-color:white;border-radius:50%;animation:spin 0.8s linear infinite;margin-right:6px;"></span> Removing...';
    btn.disabled = true;
    
    fetch('{{ route("profile.avatar.remove") }}', {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(err => { throw err; });
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showNotification('success', data.message || 'Avatar removed successfully');
            
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            showNotification('error', data.message || 'Failed to remove avatar');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', error.message || 'An error occurred while removing avatar');
    })
    .finally(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
}

// Form submission loading state
document.getElementById('profile-form').addEventListener('submit', function(e) {
    const btn = document.getElementById('submit-btn');
    btn.innerHTML = '<span class="spinner" style="width:14px;height:14px;border:2px solid rgba(255,255,255,0.3);border-top-color:white;border-radius:50%;animation:spin 0.8s linear infinite;margin-right:6px;"></span> Saving...';
    btn.disabled = true;
});

// Notification function
function showNotification(type, message) {
    const oldNotification = document.querySelector('.notification');
    if (oldNotification) oldNotification.remove();
    
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 12px 20px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        z-index: 9999;
        animation: slideIn 0.3s ease;
        ${type === 'success' 
            ? 'background: #D1FAE5; color: #065F46; border: 1px solid #6EE7B7;' 
            : 'background: #FEE2E2; color: #991B1B; border: 1px solid #FCA5A5;'}
    `;
    
    notification.innerHTML = `
        <div style="display: flex; align-items: center; gap: 8px;">
            <svg style="width: 18px; height: 18px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                ${type === 'success' 
                    ? '<path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'
                    : '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>'}
            </svg>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Add CSS animations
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
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
`;
document.head.appendChild(style);
</script>
@endpush