<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Data Alumni') | FT UNDIP</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Alexandria:wght@700;800&family=Inter:wght@400;500;600;700;800&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        :root {
            --navy: #102f59;
            --navy-dark: #092142;
            --navy-hover: #071933;
            --gold: #eab308;
            --text: #1e3554;
            --muted: #8a95a5;
            --border: #e5eaf1;
            --background: #f7f9fc;
        }

        body {
            background: var(--background);
            color: var(--text);
        }

        .app-container {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 225px;
            min-width: 225px;
            background: linear-gradient(180deg, #0b2447 0%, #154074 100%);
            color: white;
            padding: 26px 14px 16px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            text-align: center;
            padding: 4px 0 26px;
        }

        .brand-emblem {
            width: 72px;
            height: 72px;
            margin: 0 auto 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-emblem img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-emblem-fallback {
            width: 68px;
            height: 68px;
            border: 2px solid var(--gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.06);
            color: var(--gold);
            font-weight: 800;
            font-size: 13px;
            letter-spacing: 0.5px;
        }

        .brand h2 {
            font-size: 13px;
            line-height: 1.45;
            font-weight: 700;
            letter-spacing: 0.6px;
            color: #ffffff;
        }

        .menu-label {
            font-size: 9px;
            font-weight: 700;
            color: #7897be;
            letter-spacing: 1.2px;
            margin: 16px 10px 7px;
            text-transform: uppercase;
        }

        .nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 12px;
            margin-bottom: 3px;
            border-radius: 8px;
            text-decoration: none;
            color: #b8cae0;
            font-size: 11.5px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .nav-link-left {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .nav-icon {
            width: 16px;
            height: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9cb3cf;
            transition: color 0.2s ease;
        }

        /* Active state */
        .nav-link.active {
            background: #081e3d;
            color: #e2b949;
            font-weight: 600;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.06);
        }

        .nav-link.active .nav-icon {
            color: #ffffff;
        }

        .nav-link:hover,
        .nav-link:active,
        .nav-link:focus-visible {
            background: #081e3d;
            color: #e2b949;
        }

        .nav-link:hover .nav-icon,
        .nav-link:active .nav-icon,
        .nav-link:focus-visible .nav-icon {
            color: #ffffff;
        }

        .nav-badge-count {
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 50%;
            background: #ffffff;
            color: #d4a135;
            font-size: 9.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 20px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 11px;
            background: #ffffff;
            color: var(--navy);
            border-radius: 9px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.14);
        }

        .admin-avatar {
            width: 32px;
            height: 32px;
            min-width: 32px;
            border-radius: 50%;
            background: #113468;
            color: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 11px;
            font-weight: 700;
        }

        .admin-info strong {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            color: #132c4e;
            line-height: 1.3;
        }

        .admin-info small {
            display: block;
            font-size: 9px;
            color: var(--muted);
            margin-top: 1px;
        }

        .sidebar-copyright {
            text-align: center;
            font-size: 8px;
            color: #6b89b0;
            margin-top: 10px;
            letter-spacing: 0.5px;
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 24px 36px 36px;
            background:
                radial-gradient(
                    circle at 98% 0%,
                    rgba(234, 179, 8, 0.38),
                    transparent 480px
                ),
                #f7f9fc;
        }

        .content-inner {
            max-width: 1220px;
            margin: 0 auto;
        }

        /* TOP UTILITY BAR (LONCENG & PROFIL SOULVERSEEZ DI POJOK KANAN ATAS) */
        .topbar-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 14px;
            margin-bottom: 8px;
        }

        .topbar-bell {
            position: relative;
            background: transparent;
            border: none;
            color: #113468;
            cursor: pointer;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.15s ease;
        }

        .topbar-bell:hover {
            background: rgba(17, 52, 104, 0.08);
        }

        .topbar-bell-dot {
            position: absolute;
            top: 7px;
            right: 8px;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #eab308;
            border: 1.5px solid #ffffff;
        }

        .topbar-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #113468;
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            box-shadow: 0 3px 10px rgba(17, 52, 104, 0.22);
            transition: transform 0.15s ease, background 0.15s ease;
        }

        .topbar-avatar:hover {
            background: #0a2347;
            transform: translateY(-1px);
        }

        @media(max-width: 900px) {
            .sidebar {
                width: 185px;
                min-width: 185px;
            }
            .main-content {
                padding: 20px 20px 28px;
            }
        }

        @media(max-width: 640px) {
            .sidebar {
                width: 68px;
                min-width: 68px;
                padding: 18px 8px;
            }
            .brand h2,
            .menu-label,
            .nav-text,
            .admin-info,
            .sidebar-copyright {
                display: none;
            }
            .brand-emblem {
                width: 42px;
                height: 42px;
            }
            .nav-link {
                justify-content: center;
                padding: 11px 6px;
            }
            .admin-profile {
                justify-content: center;
                padding: 8px;
            }
            .main-content {
                padding: 18px 14px 24px;
            }
        }

        @yield('page-css')
    </style>
</head>
<body>

<div class="app-container">

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-emblem">
                @if(file_exists(public_path('images/logo-undip.png')))
                    <img src="{{ asset('images/logo-undip.png') }}" alt="Logo UNDIP">
                @else
                    <div class="brand-emblem-fallback">UNDIP</div>
                @endif
            </div>
            <h2>
                UNIVERSITAS<br>
                DIPONEGORO
            </h2>
        </div>

        <div class="menu-label">RINGKASAN</div>
        <a href="#" class="nav-link">
            <span class="nav-link-left">
                <span class="nav-icon">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M11.47 3.84a.75.75 0 011.06 0l8.69 8.69a.75.75 0 101.06-1.06l-8.689-8.69a2.25 2.25 0 00-3.182 0l-8.69 8.69a.75.75 0 001.061 1.06l8.69-8.69z"/><path d="M12 5.432l8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 01-.75-.75v-4.5a.75.75 0 00-.75-.75h-3a.75.75 0 00-.75.75V21a.75.75 0 01-.75.75H5.625a1.875 1.875 0 01-1.875-1.875v-6.198a2.29 2.29 0 00.091-.086L12 5.43z"/></svg>
                </span>
                <span class="nav-text">Dashboard</span>
            </span>
        </a>

        <div class="menu-label">DATA ALUMNI</div>
        <a href="{{ route('alumni.index') }}" class="nav-link {{ request()->routeIs('alumni.*') ? 'active' : '' }}">
            <span class="nav-link-left">
                <span class="nav-icon">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M4.5 6.375a4.125 4.125 0 118.25 0 4.125 4.125 0 01-8.25 0zM14.25 8.625a3.375 3.375 0 116.75 0 3.375 3.375 0 01-6.75 0zM1.5 19.125a7.125 7.125 0 0114.25 0v.003l-.001.119a.75.75 0 01-.363.63 13.067 13.067 0 01-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 01-.364-.63l-.001-.122zM17.25 19.128l-.001.144a2.25 2.25 0 01-.233.96 10.088 10.088 0 005.06-1.01.75.75 0 00.42-.643 4.875 4.875 0 00-6.957-4.611 8.586 8.586 0 011.71 5.157v.003z"/></svg>
                </span>
                <span class="nav-text">Data Alumni</span>
            </span>
        </a>

        <a href="#" class="nav-link">
            <span class="nav-link-left">
                <span class="nav-icon">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M3 2.25a.75.75 0 000 1.5v16.5h-.75a.75.75 0 000 1.5H15v-18a.75.75 0 000-1.5H3zM6.75 19.5v-2.25a.75.75 0 01.75-.75h3a.75.75 0 01.75.75v2.25a.75.75 0 01-.75.75h-3a.75.75 0 01-.75-.75zM6 6.75A.75.75 0 016.75 6h.75a.75.75 0 010 1.5h-.75A.75.75 0 016 6.75zM6.75 9a.75.75 0 000 1.5h.75a.75.75 0 000-1.5h-.75zM6 12.75a.75.75 0 01.75-.75h.75a.75.75 0 010 1.5h-.75a.75.75 0 01-.75-.75zM10.5 6a.75.75 0 000 1.5h.75a.75.75 0 000-1.5H-.75zm-.75 3.75A.75.75 0 0110.5 9h.75a.75.75 0 010 1.5h-.75a.75.75 0 01-.75-.75zM10.5 12a.75.75 0 000 1.5h.75a.75.75 0 000-1.5h-.75zM16.5 6.75v15h5.25a.75.75 0 000-1.5H21v-12a.75.75 0 000-1.5h-4.5zm1.5 4.5a.75.75 0 01.75-.75h.008a.75.75 0 01.75.75v.008a.75.75 0 01-.75.75h-.008a.75.75 0 01-.75-.75v-.008zm.75 2.25a.75.75 0 00-.75.75v.008c0 .414.336.75.75.75h.008a.75.75 0 00.75-.75v-.008a.75.75 0 00-.75-.75h-.008zM18 17.25a.75.75 0 01.75-.75h.008a.75.75 0 01.75.75v.008a.75.75 0 01-.75.75h-.008a.75.75 0 01-.75-.75v-.008z" clip-rule="evenodd"/></svg>
                </span>
                <span class="nav-text">Program Studi</span>
            </span>
        </a>

        <div class="menu-label">OPERASIONAL</div>
        <a href="#" class="nav-link">
            <span class="nav-link-left">
                <span class="nav-icon">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M5.25 9a6.75 6.75 0 0113.5 0v.75c0 2.123.8 4.057 2.118 5.52a.75.75 0 01-.297 1.206c-1.544.57-3.16.99-4.831 1.243a3.75 3.75 0 11-7.48 0 24.585 24.585 0 01-4.831-1.244.75.75 0 01-.298-1.205A8.217 8.217 0 005.25 9.75V9zm4.502 8.9a2.25 2.25 0 104.496 0 25.057 25.057 0 01-4.496 0z" clip-rule="evenodd"/></svg>
                </span>
                <span class="nav-text">Notifikasi</span>
            </span>
            <span class="nav-badge-count">4</span>
        </a>

        <a href="{{ route('verifikasi.index') }}" class="nav-link {{ request()->routeIs('verifikasi.*') ? 'active' : '' }}">
            <span class="nav-link-left">
                <span class="nav-icon">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0016.5 9h-1.875a1.875 1.875 0 01-1.875-1.875V5.25A3.75 3.75 0 009 1.5H5.625zM7.5 15a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5A.75.75 0 017.5 15zm.75 2.25a.75.75 0 000 1.5H12a.75.75 0 000-1.5H8.25z" clip-rule="evenodd"/><path d="M12.971 1.816A5.23 5.23 0 0114.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 013.434 1.279 9.768 9.768 0 00-6.963-6.963z"/></svg>
                </span>
                <span class="nav-text">Verifikasi Data</span>
            </span>
            <span class="nav-badge-count">{{ \App\Models\VerifikasiAlumni::where('status', 'menunggu')->count() ?: 5 }}</span>
        </a>

        <a href="#" class="nav-link">
            <span class="nav-link-left">
                <span class="nav-icon">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M18.375 2.25c-1.035 0-1.875.84-1.875 1.875v15.75c0 1.035.84 1.875 1.875 1.875h.75c1.035 0 1.875-.84 1.875-1.875V4.125c0-1.036-.84-1.875-1.875-1.875h-.75zM9.75 8.625c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-.75a1.875 1.875 0 01-1.875-1.875V8.625zM3 13.125c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v6.75c0 1.035-.84 1.875-1.875 1.875h-.75A1.875 1.875 0 013 19.875v-6.75z"/></svg>
                </span>
                <span class="nav-text">Laporan dan Grafik</span>
            </span>
        </a>

        <a href="#" class="nav-link">
            <span class="nav-link-left">
                <span class="nav-icon">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zM12.75 6a.75.75 0 00-1.5 0v6c0 .414.336.75.75.75h4.5a.75.75 0 000-1.5h-3.75V6z" clip-rule="evenodd"/></svg>
                </span>
                <span class="nav-text">Riwayat Aktivitas</span>
            </span>
        </a>

        <a href="#" class="nav-link">
            <span class="nav-link-left">
                <span class="nav-icon">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 013.878.512.75.75 0 11-.256 1.478l-.209-.035-1.005 13.07a3 3 0 01-2.991 2.77H8.084a3 3 0 01-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 01-.256-1.478A48.567 48.567 0 017.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 013.369 0c1.603.051 2.815 1.387 2.815 2.951zm-6.136-1.452a51.196 51.196 0 013.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 00-6 0v-.113c0-.794.609-1.428 1.364-1.452zm-.355 5.945a.75.75 0 10-1.5.058l.347 9a.75.75 0 101.499-.058l-.346-9zm5.48.058a.75.75 0 10-1.498-.058l-.347 9a.75.75 0 001.5.058l.345-9z" clip-rule="evenodd"/></svg>
                </span>
                <span class="nav-text">Sampah</span>
            </span>
        </a>

        <div class="menu-label">ADMINISTRASI</div>
        <a href="#" class="nav-link">
            <span class="nav-link-left">
                <span class="nav-icon">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M11.078 2.25c-.917 0-1.699.663-1.85 1.567L9.05 4.889c-.02.12-.115.26-.297.348a7.493 7.493 0 00-.986.57c-.166.115-.334.126-.45.083L6.3 5.508a1.875 1.875 0 00-2.282.819l-.922 1.597a1.875 1.875 0 00.432 2.385l.84.692c.095.078.17.229.154.43a7.598 7.598 0 000 1.139c.015.2-.059.352-.153.43l-.841.692a1.875 1.875 0 00-.432 2.385l.922 1.597a1.875 1.875 0 002.282.818l1.019-.382c.115-.043.283-.031.45.082.312.214.641.405.985.57.182.088.277.228.297.35l.178 1.071c.151.904.933 1.567 1.85 1.567h1.844c.916 0 1.699-.663 1.85-1.567l.178-1.072c.02-.12.114-.26.297-.349.344-.165.673-.356.985-.57.167-.114.335-.125.45-.082l1.02.382a1.875 1.875 0 002.28-.819l.923-1.597a1.875 1.875 0 00-.432-2.385l-.84-.692c-.095-.078-.17-.229-.154-.43a7.614 7.614 0 000-1.139c-.016-.2.059-.352.153-.43l.84-.692c.708-.582.891-1.59.433-2.385l-.922-1.597a1.875 1.875 0 00-2.282-.818l-1.02.382c-.114.043-.282.031-.449-.083a7.49 7.49 0 00-.985-.57c-.183-.087-.277-.227-.297-.348l-.179-1.072a1.875 1.875 0 00-1.85-1.567h-1.843zM12 15.75a3.75 3.75 0 100-7.5 3.75 3.75 0 000 7.5z" clip-rule="evenodd"/></svg>
                </span>
                <span class="nav-text">Kelola Admin</span>
            </span>
        </a>

        <a href="#" class="nav-link">
            <span class="nav-link-left">
                <span class="nav-icon">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd"/></svg>
                </span>
                <span class="nav-text">Profil</span>
            </span>
        </a>

        <div class="sidebar-bottom">
            <div class="admin-profile">
                <div class="admin-avatar">SO</div>
                <div class="admin-info">
                    <strong>Soulverseez</strong>
                    <small>Super Admin</small>
                </div>
            </div>
            <div class="sidebar-copyright">SIGMA 2026</div>
        </div>

    </aside>

    <main class="main-content">
        <div class="content-inner">

            {{-- TOP-RIGHT SUPER ADMIN NOTIFICATION BELL & PROFILE --}}
            <div class="topbar-actions">
                <button type="button" class="topbar-bell" title="Notifikasi">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.25 9a6.75 6.75 0 0113.5 0v.75c0 2.123.8 4.057 2.118 5.52a.75.75 0 01-.297 1.206c-1.544.57-3.16.99-4.831 1.243a3.75 3.75 0 11-7.48 0 24.585 24.585 0 01-4.831-1.244.75.75 0 01-.298-1.205A8.217 8.217 0 005.25 9.75V9zm4.502 8.9a2.25 2.25 0 104.496 0 25.057 25.057 0 01-4.496 0z" clip-rule="evenodd"/>
                    </svg>
                    <span class="topbar-bell-dot"></span>
                </button>

                <a href="#" class="topbar-avatar" title="Soulverseez (Super Admin)">
                    SO
                </a>
            </div>

            @yield('content')
        </div>
    </main>

</div>

@yield('scripts')
</body>
</html>