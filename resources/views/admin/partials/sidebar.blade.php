@php
    $adminMenu = [
        ['label' => 'Beranda', 'route' => 'admin.dashboard', 'icon' => 'grid', 'active' => request()->routeIs('admin.dashboard')],
        ['label' => 'Kelola Produk', 'route' => 'admin.products.index', 'icon' => 'coffee', 'active' => request()->routeIs('admin.products.*')],
        ['label' => 'Inventaris / Stok', 'route' => 'admin.inventory', 'icon' => 'box', 'active' => request()->routeIs('admin.inventory')],
        ['label' => 'Kelola Pesanan', 'route' => 'admin.orders.index', 'icon' => 'receipt', 'active' => request()->routeIs('admin.orders.*')],
        ['label' => 'Data Pelanggan', 'route' => 'admin.customers', 'icon' => 'users', 'active' => request()->routeIs('admin.customers')],
        ['label' => 'Laporan Penjualan', 'route' => 'admin.reports', 'icon' => 'chart', 'active' => request()->routeIs('admin.reports')],
        ['label' => 'Pengaturan', 'route' => 'admin.settings', 'icon' => 'settings', 'active' => request()->routeIs('admin.settings')],
    ];
@endphp

<aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="admin-brand-link" aria-label="Dashboard Admin">
            <span class="admin-brand-mark">
                <svg viewBox="0 0 64 64" aria-hidden="true"><path d="M24 16c-9 2-15 9-15 18 0 11 8 19 20 19 9 0 17-5 20-14 4-12-3-25-25-23zm-1 8c7-1 12 3 14 9-5-1-9 0-12 3-5 4-8 10-9 17-8-2-11-9-9-15 1-7 7-12 16-14zm25 10c-1 7-6 13-14 17 2-8 1-17-5-23 8-1 17 1 19 6z" fill="currentColor"/><path d="M25 24c-2 6 1 11 8 14" fill="none" stroke="#f8f1e7" stroke-width="3" stroke-linecap="round"/></svg>
            </span>
            <span class="admin-brand-text">Kopi Nusantara</span>
        </a>
        <button type="button" class="admin-collapse-button" id="adminSidebarCollapse" aria-label="Ceciutkan sidebar">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 18l-6-6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
    </div>

    <nav class="admin-sidebar-nav" aria-label="Navigasi Admin">
        @foreach ($adminMenu as $item)
            <a href="{{ route($item['route']) }}" class="admin-menu-link {{ $item['active'] ? 'is-active' : '' }}" title="{{ $item['label'] }}">
                <span class="admin-menu-icon">
                    @switch($item['icon'])
                        @case('grid')
                            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                            @break
                        @case('coffee')
                            <svg viewBox="0 0 24 24"><path d="M4 5h13v8a6 6 0 0 1-6 6H10a6 6 0 0 1-6-6V5z"/><path d="M17 8h1a3 3 0 0 1 0 6h-2M7 21h8"/></svg>
                            @break
                        @case('box')
                            <svg viewBox="0 0 24 24"><path d="M3 6l9-3 9 3-9 3-9-3z"/><path d="M3 6v12l9 3 9-3V6M12 9v12"/></svg>
                            @break
                        @case('receipt')
                            <svg viewBox="0 0 24 24"><path d="M6 3v18l3-2 3 2 3-2 3 2V3l-3 2-3-2-3 2-3-2z"/><path d="M9 9h6M9 13h6"/></svg>
                            @break
                        @case('users')
                            <svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            @break
                        @case('chart')
                            <svg viewBox="0 0 24 24"><path d="M3 3v18h18M7 16l4-5 3 3 5-7"/></svg>
                            @break
                        @case('settings')
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06-1.42 1.42-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V20h-2v-.58a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06-1.42-1.42.06-.06A1.65 1.65 0 0 0 9.6 15a1.65 1.65 0 0 0-1.51-1H7.5v-2h.59a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06L10.63 7.7l.06.06A1.65 1.65 0 0 0 12.5 8.1a1.65 1.65 0 0 0 1-1.51V6h2v.59a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06 1.42 1.42-.06.06A1.65 1.65 0 0 0 19.4 11a1.65 1.65 0 0 0 1.51 1h.59v2h-.59A1.65 1.65 0 0 0 19.4 15z"/></svg>
                            @break
                    @endswitch
                </span>
                <span class="admin-menu-label">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="admin-sidebar-account">
        <div class="admin-account-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
        <div class="admin-account-copy">
            <strong>{{ Auth::user()->name }}</strong>
            <span>Administrator</span>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="admin-logout-button" title="Logout" aria-label="Logout">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/></svg>
            </button>
        </form>
    </div>
</aside>
