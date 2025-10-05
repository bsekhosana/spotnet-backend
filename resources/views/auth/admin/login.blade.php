<!DOCTYPE html>
<html lang="en-ZA" data-bs-theme="auto">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="theme-color" content="#f9322c"/>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta property="csp-nonce" content="{{ csp_nonce() }}">
        <title>Admin Login</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com">
        @vite(['resources/js/guest.js'])
        <meta name="apple-mobile-web-app-title" content="{{ config('app.name') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
        <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('favicon-96x96.png') }}">
        <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('favicon-48x48.png') }}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
        <link rel="manifest" href="{{ url('manifest.json') }}">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,600,700,900">
        <script type="application/javascript" src="{{ asset('js/theme.js') }}" nonce="{{ csp_nonce() }}" integrity="sha384-bgx2k50Vnxz+cBmbhGKnVKJCv1wS20n9tG6q9IeB3VFSnCOAnZC5pM3Vf71RGZfn" crossorigin="anonymous"></script>
        <style nonce="{{ csp_nonce() }}">
            html,
            body {
                height: 100%;
            }
            body {
                display: flex;
                align-items: center;
                padding-top: 40px;
                padding-bottom: 40px;
            }
            .form-signin {
                max-width: 360px;
                padding: 15px;
            }
            .form-signin .form-floating:focus-within {
                z-index: 2;
            }
            .form-signin input[type="email"] {
                margin-bottom: -1px;
                border-bottom-right-radius: 0;
                border-bottom-left-radius: 0;
            }
            .form-signin input[type="password"] {
                margin-bottom: 10px;
                border-top-left-radius: 0;
                border-top-right-radius: 0;
            }
        </style>
    </head>
    <body class="text-center">
        <main class="form-signin w-100 m-auto">
            <form method="POST" action="{{ route('admin.login') }}">
                @csrf
                <a href="/">
                    <img src="{{ asset('images/logo.png') }}" style="max-height: 180px; max-width: 100%;" alt="Logo">
                </a>
                <h1 class="h3 mb-4 mt-5 fw-normal">Admin Login</h1>
                @if(count($errors->getBag('default')))
                    @foreach($errors->getBag('default')->getMessages() as $error)
                        <div class="alert alert-danger mb-3 small p-2" role="alert">
                            {{ $error[0] }}
                        </div>
                    @endforeach
                @endif
                <div class="form-floating">
                    <input type="email" class="form-control shadow" name="email" id="email" placeholder="" value="{{ old('email') }}" required>
                    <label for="email">Email address</label>
                </div>
                <div class="form-floating">
                    <input type="password" class="form-control shadow" name="password" id="password" placeholder="" required>
                    <label for="password">Password</label>
                </div>
                <div class="form-check my-3 d-inline-flex">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">
                        &nbsp; Remember Me
                    </label>
                </div>
                <button class="w-100 btn btn-lg btn-primary" type="submit">Sign in</button>
{{--                <div class="mt-2 d-inline-flex">--}}
{{--                    <a class="btn btn-link text-decoration-none" href="{{ route('password.request') }}">--}}
{{--                        Forgot Your Password?--}}
{{--                    </a>--}}
{{--                </div>--}}
                <p class="mt-5 mb-3 text-muted small">{{ config('app.name') }} &copy; {{ date('Y') }}. All rights reserved.</p>
            </form>
        </main>
    </body>
</html>
