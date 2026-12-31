<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SIGMA Alumni | Fakultas Teknik UNDIP')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Alexandria:wght@800&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">

    {{-- CSS khusus halaman --}}
    @stack('styles')

    <style>
        @yield('page-css')
    </style>

</head>

<body class="app-body">

    <div class="app">

        {{-- SIDEBAR DARI PR ZAHIRA --}}
        @include('partials.sidebar')
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        {{-- AREA UTAMA --}}
        <main class="app-main">

            {{-- HEADER HALAMAN --}}
            <header class="page-head">

            <button
                type="button"
                class="mobile-menu-toggle"
                id="mobileMenuToggle"
                aria-label="Buka menu"
                aria-controls="mainSidebar"
                aria-expanded="false"
            >
                <span></span>
                <span></span>
                <span></span>
            </button>

                <div>
                    <nav class="breadcrumb" aria-label="Breadcrumb">
                        Fakultas Teknik
                        <span class="sep">›</span>
                        <strong>@yield('breadcrumb', 'Dashboard')</strong>
                    </nav>

                    @hasSection('judul')
                        <h1 class="page-title" data-text="@yield('judul')">
                            @yield('judul')
                        </h1>

                        @hasSection('judul-badge')
                            @yield('judul-badge')
                        @endif
                    @endif

                    @hasSection('subjudul')
                        <p class="page-sub">@yield('subjudul')</p>
                    @endif
                </div>

                <div class="page-head-right">

                    {{-- BARIS PERTAMA: NOTIFIKASI DAN PROFIL --}}
                    <div class="page-head-top-actions">
                        <div class="notification-wrapper">
                            <button
                                type="button"
                                class="header-notification"
                                id="notificationToggle"
                                title="Notifikasi"
                                aria-label="Buka notifikasi"
                                aria-expanded="false"
                            >
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 22a2.25 2.25 0 002.25-2.25h-4.5A2.25 2.25 0 0012 22zm6-6.75V11a6 6 0 00-4.5-5.81V4.5a1.5 1.5 0 00-3 0v.69A6 6 0 006 11v4.25l-1.5 2.25v.75h15v-.75L18 15.25z"/>
                                </svg>

                                @if (auth()->user()?->unreadNotifications()->exists())
                                    <span class="notification-dot" id="notificationDot"></span>
                                @endif
                            </button>

                            <div class="notification-dropdown" id="notificationDropdown" hidden>
                                <div class="notification-dropdown-header">
                                    <strong>Notifikasi</strong>
                                </div>

                                <div class="notification-list" id="notificationList">
                                    <p class="notification-loading">Memuat notifikasi...</p>
                                </div>
                            </div>
                        </div>

                        <div class="avatar avatar-sm"
                            title="{{ auth()->user()?->name ?? 'Pengguna' }}">
                            @if (auth()->user()?->foto)
                                <img src="{{ asset('storage/' . auth()->user()->foto) }}"
                                    alt="Foto {{ auth()->user()->name }}">
                            @else
                                {{ auth()->user()?->initials() ?? 'U' }}
                            @endif
                        </div>
                    </div>

                    {{-- BARIS KEDUA: TOMBOL AKSI --}}
                    <div class="page-head-actions">
                        @yield('page-actions')
                    </div>

                </div>

            </header>

            {{-- ISI HALAMAN --}}
            <section class="page-content">

                @yield('content')

            </section>

        </main>

    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.getElementById('notificationToggle');
        const dropdown = document.getElementById('notificationDropdown');
        const list = document.getElementById('notificationList');

        if (!toggle || !dropdown || !list) return;

        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        toggle.addEventListener('click', function () {
            const isOpen = !dropdown.hidden;

            dropdown.hidden = isOpen;
            toggle.setAttribute('aria-expanded', String(!isOpen));

            if (!isOpen) {
                loadNotifications();
            }
        });

        async function loadNotifications() {
            list.innerHTML = '<p class="notification-loading">Memuat notifikasi...</p>';

            try {
                const response = await fetch('{{ route("notifications.index") }}');

                if (!response.ok) throw new Error('Gagal mengambil notifikasi.');

                const result = await response.json();

                updateNotificationDot(result.unread_count);

                list.innerHTML = '';

                if (result.notifications.length === 0) {
                    list.innerHTML = '<p class="notification-empty">Belum ada notifikasi.</p>';
                    return;
                }

                result.notifications.forEach(function (notification) {
                    const item = document.createElement('button');
                    item.type = 'button';
                    item.className = 'notification-item';

                    if (!notification.read_at) {
                        item.classList.add('unread');
                    }

                    const title = document.createElement('strong');
                    title.textContent = notification.data.judul || 'Notifikasi';

                    const message = document.createElement('span');
                    message.textContent = notification.data.pesan || '';

                    const time = document.createElement('small');
                    time.textContent = notification.created_at || '';

                    item.append(title, message, time);

                    item.addEventListener('click', function () {
                        markAsRead(notification);
                    });

                    list.appendChild(item);
                });

            } catch (error) {
                list.innerHTML = '<p class="notification-empty">Gagal memuat notifikasi.</p>';
                console.error(error);
            }
        }

        function updateNotificationDot(count) {
            let dot = document.getElementById('notificationDot');

            if (count > 0 && !dot) {
                dot = document.createElement('span');
                dot.id = 'notificationDot';
                dot.className = 'notification-dot';
                toggle.appendChild(dot);
            }

            if (count === 0 && dot) {
                dot.remove();
            }
        }

        async function markAsRead(notification) {
            try {
                const response = await fetch(
                    '{{ url("/notifications") }}/' +
                    encodeURIComponent(notification.id) + '/read',
                    {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) throw new Error('Gagal menandai notifikasi.');

                window.location.href = notification.data.url || '{{ route("dashboard") }}';

            } catch (error) {
                console.error(error);
                alert('Notifikasi gagal dibuka. Silakan coba lagi.');
            }
        }

        document.addEventListener('click', function (event) {
            if (!event.target.closest('.notification-wrapper')) {
                dropdown.hidden = true;
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    });
    </script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.getElementById('mobileNotificationToggle');
        const dropdown = document.getElementById('mobileNotificationDropdown');
        const list = document.getElementById('mobileNotificationList');

        if (!toggle || !dropdown || !list) return;

        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        toggle.addEventListener('click', function () {
            dropdown.hidden = !dropdown.hidden;
            toggle.setAttribute('aria-expanded', String(!dropdown.hidden));

            if (!dropdown.hidden) {
                loadNotifications();
            }
        });

        async function loadNotifications() {
            list.innerHTML = '<p class="notification-loading">Memuat notifikasi...</p>';

            try {
                const response = await fetch('{{ route("notifications.index") }}');

                if (!response.ok) throw new Error('Gagal mengambil notifikasi.');

                const result = await response.json();

                list.innerHTML = '';

                if (result.notifications.length === 0) {
                    list.innerHTML = '<p class="notification-empty">Belum ada notifikasi.</p>';
                    updateDot(0);
                    return;
                }

                updateDot(result.unread_count);

                result.notifications.forEach(function (notification) {
                    const item = document.createElement('button');
                    item.type = 'button';
                    item.className = 'notification-item';

                    if (!notification.read_at) {
                        item.classList.add('unread');
                    }

                    const title = document.createElement('strong');
                    title.textContent = notification.data.judul || 'Notifikasi';

                    const message = document.createElement('span');
                    message.textContent = notification.data.pesan || '';

                    const time = document.createElement('small');
                    time.textContent = notification.created_at || '';

                    item.append(title, message, time);

                    item.addEventListener('click', function () {
                        markAsRead(notification);
                    });

                    list.appendChild(item);
                });

            } catch (error) {
                list.innerHTML = '<p class="notification-empty">Gagal memuat notifikasi.</p>';
                console.error(error);
            }
        }

        function updateDot(count) {
            let dot = toggle.querySelector('.notification-dot');

            if (count > 0 && !dot) {
                dot = document.createElement('span');
                dot.className = 'notification-dot';
                toggle.appendChild(dot);
            }

            if (count === 0 && dot) {
                dot.remove();
            }
        }

        async function markAsRead(notification) {
            try {
                const response = await fetch(
                    '{{ url("/notifications") }}/' +
                    encodeURIComponent(notification.id) + '/read',
                    {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) throw new Error('Gagal menandai notifikasi.');

                window.location.href = notification.data.url || '{{ route("dashboard") }}';

            } catch (error) {
                console.error(error);
                alert('Notifikasi gagal dibuka. Silakan coba lagi.');
            }
        }

        document.addEventListener('click', function (event) {
            if (!event.target.closest('.mobile-sidebar-notification')) {
                dropdown.hidden = true;
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    });
    </script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const app = document.querySelector('.app');
        const menuToggle = document.getElementById('mobileMenuToggle');
        const overlay = document.getElementById('sidebarOverlay');
        const sidebar = document.getElementById('mainSidebar');

        if (!app || !menuToggle || !overlay || !sidebar) return;

        function openSidebar() {
            app.classList.add('sidebar-open');
            menuToggle.setAttribute('aria-expanded', 'true');
            menuToggle.setAttribute('aria-label', 'Tutup menu');
        }

        function closeSidebar() {
            app.classList.remove('sidebar-open');
            menuToggle.setAttribute('aria-expanded', 'false');
            menuToggle.setAttribute('aria-label', 'Buka menu');
        }

        menuToggle.addEventListener('click', function () {
            app.classList.contains('sidebar-open')
                ? closeSidebar()
                : openSidebar();
        });

        overlay.addEventListener('click', closeSidebar);

        sidebar.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeSidebar);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') closeSidebar();
        });
    });
    </script>

    {{-- JAVASCRIPT KHUSUS HALAMAN --}}
    @yield('scripts')
    @stack('scripts')

</body>
</html>