<!DOCTYPE html>
<html lang="en-ZA" data-bs-theme="{{ $bs_theme }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="api-token" content="{{ auth('admin')->user()->api_token ?? null }}">
        <meta name="theme-color" content="#f9322c"/>
        <meta property="csp-nonce" content="{{ csp_nonce() }}">
        @stack('meta')
        <title>@yield('page_title', config('app.name'))</title>
        <link rel="preconnect" href="https://s.gravatar.com">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com">
        @vite(['resources/js/admin.js'])
        <meta name="apple-mobile-web-app-title" content="{{ config('app.name') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
        <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('favicon-96x96.png') }}">
        <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('favicon-48x48.png') }}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
        <link rel="manifest" href="{{ url('manifest.json') }}">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,600,700,900">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer">
        <script type="application/javascript" src="{{ asset('js/theme.js') }}" nonce="{{ csp_nonce() }}" integrity="sha384-bgx2k50Vnxz+cBmbhGKnVKJCv1wS20n9tG6q9IeB3VFSnCOAnZC5pM3Vf71RGZfn" crossorigin="anonymous"></script>
        @stack('head')
    </head>
    <body class="nav-fixed">
        <div id="app">
            @include('partials.admin.topbar')
            <div id="layoutSidenav">
                @include('partials.admin.sidebar')
                <div id="layoutSidenav_content">
                    <main>
                        @yield('content')
                    </main>
                    @include('partials.admin.footer')
                </div>
            </div>
            <x-sweet-alert/>
        </div>
        @stack('scripts')
    </body>
</html>
