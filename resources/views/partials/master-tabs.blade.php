@php
    $masterTabs = [
        ['Pengguna', 'admin.pengguna.index', 'admin.pengguna.*'],
        ['Role', 'admin.role.index', 'admin.role.*'],
        ['Metode Pembayaran', 'admin.metode.index', 'admin.metode.*'],
        ['Genre', 'admin.genre.index', 'admin.genre.*'],
        ['Kota', 'admin.kota.index', 'admin.kota.*'],
    ];
@endphp
<nav class="tab-bar" aria-label="Data master">
    @foreach ($masterTabs as [$label, $routeName, $pattern])
        <a href="{{ route($routeName) }}" class="tab-link {{ request()->routeIs($pattern) ? 'tab-link-active' : '' }}">{{ $label }}</a>
    @endforeach
</nav>
