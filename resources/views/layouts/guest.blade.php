<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=cormorant-garamond:400,500,600,700|jost:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="stylesheet" href="{{ asset('assetsUser/css/vendor/bootstrap.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assetsUser/css/style.css') }}">
    </head>
<body style="margin: 0; background-color: #f8eee8; color: #352d2a; font-family: 'Jost', sans-serif;">

    <main style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 40px 20px;">

        <div style="width: 100%; max-width: 480px;">

            <!-- LOGO FLEURS DE NAYLA -->
            <div style="text-align: center; margin-bottom: 30px;">

                <a href="{{ route('user.beranda') }}"
                   style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 42px; color: #352d2a; text-decoration: none;">

                    Fleurs de Nayla<span style="color: #a34e68;">.</span>

                </a>

                <p style="font-size: 12px; letter-spacing: 4px; color: #7d8270; margin-top: 8px;">
                    FLOWER STUDIO
                </p>

            </div>

            <!-- KOTAK LOGIN DAN REGISTER -->
            <div style="background: #fffdfb; padding: 35px; border-radius: 20px; box-shadow: 0 15px 45px rgba(70, 45, 38, 0.08); border: 1px solid #f0e4de;">

                {{ $slot }}

            </div>

            <!-- KEMBALI KE BERANDA -->
            <div style="text-align: center; margin-top: 25px;">

                <a href="{{ route('user.beranda') }}"
                   style="font-size: 13px; color: #8b6b70; text-decoration: none;">

                    ← Kembali ke Beranda

                </a>

            </div>

        </div>

    </main>

</body>
</html>
