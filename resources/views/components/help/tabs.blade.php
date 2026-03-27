@props(['active' => 'documentation'])

<div style="border-bottom: 1.5px solid var(--border); padding: 0 28px;">
    <nav style="display:flex; margin-bottom:-1.5px;">

        @php
            $tabs = [
                'documentation' => ['label' => 'Documentation', 'route' => 'help.documentation'],
                'faq'           => ['label' => 'FAQ',           'route' => 'help.faq'],
                'contact'       => ['label' => 'Contact',       'route' => 'help.contact'],
                'report-bug'    => ['label' => 'Report Bug',    'route' => 'help.report-bug'],
            ];
        @endphp

        @foreach($tabs as $key => $tab)
            <a href="{{ route($tab['route']) }}"
               style="padding:10px 16px 12px; font-size:13.5px;
                      font-weight:{{ $active === $key ? '600' : '400' }};
                      color:{{ $active === $key ? '#2563EB' : 'var(--text-2)' }};
                      border-bottom:2px solid {{ $active === $key ? '#2563EB' : 'transparent' }};
                      text-decoration:none; transition:color .12s; white-space:nowrap;">
                {{ $tab['label'] }}
            </a>
        @endforeach

    </nav>
</div>