@props(['active' => 'my'])

<div class="tabs-bar">
    <div class="tabs">
        <a href="{{ route('projects.index') }}"
           class="tab {{ $active === 'my' ? 'active' : '' }}">
            My Projects
        </a>
        <a href="{{ route('projects.team') }}"
           class="tab {{ $active === 'team' ? 'active' : '' }}">
            Team Projects
        </a>
        <a href="{{ route('projects.templates') }}"
           class="tab {{ $active === 'templates' ? 'active' : '' }}">
            Templates
        </a>
    </div>
</div>