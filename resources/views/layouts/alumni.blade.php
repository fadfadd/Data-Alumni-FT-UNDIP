<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Data Alumni') | FT UNDIP</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('css/layout.css')))
        <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    @endif

    <style>
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Alexandria', sans-serif;
        }

        :root {
            --navy: #0B2852;
            --navy-dark: #092142;
            --navy-hover: #071933;
            --gold: #DFB848;
            --text: #0B2852;
            --muted: #989898;
            --border: #e5eaf1;
            --background: #ffffff;
            --sidebar-w: 220px;
        }

        html, body {
            max-width: 100%;
            overflow-x: clip;
            background: var(--background);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
        }

        .app,
        .app-container {
            display: flex;
            min-height: 100vh;
            width: 100%;
            max-width: 100vw;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-w);
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 40;
        }

        .sb-nav {
            flex: 1 1 auto;
        }

        .sb-user,
        .sb-foot {
            flex-shrink: 0;
        }

        .app-main,
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-w);
            min-width: 0;
            max-width: 100%;
            padding: 24px 36px 36px;
            background:
                radial-gradient(
                    ellipse 420px 150px at 96% 0%,
                    rgba(23, 71, 127, 0.16) 0%,
                    rgba(246, 206, 98, 0.18) 45%,
                    rgba(255, 255, 255, 0) 78%
                ),
                #ffffff;
        }

        .content-inner {
            width: 100%;
            max-width: none;
            margin: 0;
            padding-top: 0;
            min-width: 0;
        }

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
            color: #0B2852;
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
            background: rgba(11, 40, 82, 0.08);
        }

        .topbar-bell-dot {
            position: absolute;
            top: 7px;
            right: 8px;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #DFB848;
            border: 1.5px solid #ffffff;
        }

        .topbar-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(180deg, #09244B 0%, #16457C 100%);
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            box-shadow: 0 3px 10px rgba(11, 40, 82, 0.2);
            transition: transform 0.15s ease, opacity 0.15s ease;
        }

        .topbar-avatar:hover {
            opacity: 0.92;
            transform: translateY(-1px);
        }

        @media(max-width: 900px) {
            :root {
                --sidebar-w: 200px;
            }
            .app-main,
            .main-content {
                padding: 24px 20px 28px;
            }
        }

        @media(max-width: 640px) {
            :root {
                --sidebar-w: 68px;
            }
            .app-main,
            .main-content {
                padding: 22px 14px 24px;
            }
        }

        @yield('page-css')
    </style>
</head>

<body class="app-body">
    <div class="app">
        @include('partials.sidebar')

        <main class="app-main">
            <div class="content-inner">
                @yield('content')
            </div>
        </main>
    </div>

    @yield('scripts')
</body>
</html>