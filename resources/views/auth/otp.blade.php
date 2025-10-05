<!DOCTYPE html>
<html lang="en-ZA" data-bs-theme="auto">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="theme-color" content="#f9322c"/>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta property="csp-nonce" content="{{ csp_nonce() }}">
        <title>OTP</title>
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
                display: -ms-flexbox;
                display: flex;
                -ms-flex-align: center;
                align-items: center;
                padding-top: 40px;
                padding-bottom: 40px;
            }
            .form-otp {
                width: 100%;
                max-width: 360px;
                padding: 15px;
                margin: auto;
            }
            .form-otp .checkbox {
                font-weight: 400;
            }
            .form-otp img {
                max-height: 180px;
                max-width: 100%;
            }
            .form-otp .form-control:focus {
                z-index: 2;
            }
        </style>
    </head>
    <body class="text-center">
        <form id="resend-otp" method="POST" action="{{ route('otp.resend') }}" class="d-none" hidden>
            @csrf
        </form>
        <form class="form-otp" method="POST">
            @csrf
            <a href="/">
                <img src="{{ asset('images/logo.png') }}" alt="Logo">
            </a>
            <h1 class="h3 my-4">
                2 Factor Authentication
            </h1>
            <div class="my-3 text-muted small">
                A one-time-pin has been emailed and/or SMSed to you, please check.
            </div>
            <div class="form-floating">
                <input type="text" id="otp" name="otp" class="form-control @error('otp') is-invalid @enderror shadow" placeholder="OTP Number (eg. 123456)" value="{{ old('otp') }}"
                       inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]*" minlength="6" maxlength="6" autofocus required>
                <label for="otp">OTP Number (eg. 123456)</label>
                @error('otp')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
            <button class="btn btn-lg btn-primary btn-block w-100 mt-4" type="submit">
                Continue
            </button>
            <button id="resend-otp-btn" class="btn btn-sm btn-link btn-block mt-4" type="button">
                Did not get OTP? Resend now
            </button>
            <div class="mt-5 mb-3 text-muted small">
                {{ config('app.name') }} &copy; {{ date('Y') }}. All rights reserved.
            </div>
        </form>
        <x-sweet-alert/>
    </body>
</html>
