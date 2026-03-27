@props(['active' => 'profile'])

<div style="border-bottom: 1.5px solid var(--border); padding: 0 28px;">
    <nav style="display:flex; margin-bottom:-1.5px;">

        <a href="{{ route('settings.profile') }}"
           style="padding:10px 16px 12px; font-size:13.5px; font-weight:{{ $active==='profile' ? '600' : '400' }};
                  color:{{ $active==='profile' ? 'var(--text-1)' : 'var(--text-2)' }};
                  border-bottom:2px solid {{ $active==='profile' ? 'var(--text-1)' : 'transparent' }};
                  text-decoration:none; transition:color .12s;">
            Profile
        </a>

        <a href="{{ route('settings.workspace') }}"
           style="padding:10px 16px 12px; font-size:13.5px; font-weight:{{ $active==='workspace' ? '600' : '400' }};
                  color:{{ $active==='workspace' ? 'var(--text-1)' : 'var(--text-2)' }};
                  border-bottom:2px solid {{ $active==='workspace' ? 'var(--text-1)' : 'transparent' }};
                  text-decoration:none; transition:color .12s;">
            Workspace
        </a>

    </nav>
</div>