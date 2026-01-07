<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <style>
        :root {
    --primary-dark: #1b1a17;
    --secondary-dark: #2a241e;
    --wood: #5c3a21;
    --gold: #c9a24d;
    --olive: #3f4a3c;
  }

  .auth-bg {
    background-color: var(--primary-dark);
    color: var(--text-light);
    scroll-behavior: smooth;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
  }

    /* Background halaman auth
    .auth-bg {
background-color: #010101;
    } */

    /* Card login/register */
    .auth-card {
        background-color: #FFF8ED;
        border-radius: 18px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.18);
    }

    /* Logo */
    .auth-logo {
        background: white;
        padding: 10px;
        border-radius: 50%;
        box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }
</style>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 auth-bg">
            <div>
                <a href="/">
                    <x-application-logo class="w-20 h-20 auth-logo" />

                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-6 auth-card">

                {{ $slot }}
            </div>
        </div>
    </body>
</html>
