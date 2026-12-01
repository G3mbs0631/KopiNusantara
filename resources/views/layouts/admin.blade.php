<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin - Kopi Nusantara')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-shell-page">
    @include('admin.partials.sidebar')

    <main class="admin-main">
        <header class="admin-mobile-header">
            <button type="button" class="admin-sidebar-toggle" id="adminSidebarToggle" aria-label="Buka navigasi Admin" aria-expanded="false">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </button>
            <strong>Kopi Nusantara</strong>
        </header>

        @if (session('success'))
            <div class="admin-alert admin-alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="admin-alert admin-alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <script>
        const sidebar = document.getElementById('adminSidebar');
        const sidebarToggle = document.getElementById('adminSidebarToggle');
        const collapseToggle = document.getElementById('adminSidebarCollapse');

        sidebarToggle?.addEventListener('click', () => {
            const isOpen = sidebar.classList.toggle('is-open');
            sidebarToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        collapseToggle?.addEventListener('click', () => {
            document.body.classList.toggle('admin-sidebar-collapsed');
        });

        document.querySelectorAll('.admin-sidebar a').forEach((link) => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 900) sidebar?.classList.remove('is-open');
            });
        });
    </script>
</body>
</html>
