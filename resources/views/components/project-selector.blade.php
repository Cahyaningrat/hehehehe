<div class="project-selector" style="display: flex; align-items: center; gap: 12px;">
    <label style="font-size: 13px; color: #6B7280;">Project:</label>
    <select id="global-project-filter" style="padding: 6px 12px; border: 1px solid #E5E7EB; border-radius: 8px; font-size: 13px; background: white; cursor: pointer; min-width: 200px;">
        <option value="">All Projects</option>
        @foreach($globalProjects as $project)
            <option value="{{ $project->id }}" {{ session('selected_project_id') == $project->id ? 'selected' : '' }}>
                {{ $project->name }}
            </option>
        @endforeach
    </select>
    @if(session('selected_project_id'))
        <button id="clear-project-filter" style="padding: 6px 12px; background: #F3F4F6; border: 1px solid #E5E7EB; border-radius: 8px; font-size: 12px; cursor: pointer;">
            Clear Filter
        </button>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const projectSelect = document.getElementById('global-project-filter');
    const clearBtn = document.getElementById('clear-project-filter');
    
    if (projectSelect) {
        projectSelect.addEventListener('change', function() {
            const projectId = this.value;
            let url = new URL(window.location.href);
            
            if (projectId) {
                url.searchParams.set('project_id', projectId);
            } else {
                url.searchParams.delete('project_id');
            }
            
            window.location.href = url.toString();
        });
    }
    
    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            window.location.href = window.location.pathname + '?clear_project=1';
        });
    }
});
</script>