
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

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

</head>

<body class="app-body">

    <div class="app">

        {{-- SIDEBAR DARI PR ZAHIRA --}}
        @include('partials.sidebar')

        {{-- AREA UTAMA --}}
        <main class="app-main">

            {{-- HEADER HALAMAN --}}
            <header class="page-head">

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
                    @endif

                    @hasSection('subjudul')
                        <p class="page-sub">@yield('subjudul')</p>
                    @endif
                </div>

                <div class="page-head-actions">

                    <div
                        class="avatar avatar-sm"
                        title="{{ auth()->user()?->name ?? 'Pengguna' }}"
                    >
                        @if (auth()->user()?->foto)
                            <img
                                src="{{ asset('storage/' . auth()->user()->foto) }}"
                                alt="Foto {{ auth()->user()->name }}"
                            >
                        @else
                            {{ auth()->user()?->initials() ?? 'U' }}
                        @endif
                    </div>

                    @yield('page-actions')

                </div>

            </header>

            {{-- ISI HALAMAN --}}
            <section class="page-content">

                @yield('content')

            </section>

        </main>

    </div>

    {{-- JAVASCRIPT KHUSUS HALAMAN --}}
    @stack('scripts')

</body>
</html>