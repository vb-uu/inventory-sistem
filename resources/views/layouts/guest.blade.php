<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,900&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body {
                font-family: 'Figtree', sans-serif;
            }
            .hero-gradient {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }
            .auth-container {
                max-width: 500px;
                margin: 0 auto;
            }
            .auth-header {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <!-- Navigation -->
        <nav class="fixed top-0 w-full bg-white z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg flex items-center justify-center text-white font-bold text-lg">
                        📦
                    </div>
                    <h1 class="text-xl font-bold text-gray-800">Inventory</h1>
                </div>
                <div>
                    <a href="/" class="px-6 py-2 text-gray-700 font-semibold hover:text-gray-900">Kembali</a>
                </div>
            </div>
        </nav>

        <div class="hero-gradient min-h-screen pt-24 pb-12 px-4 sm:px-6 lg:px-8 flex items-center">
            <div class="auth-container w-full">
                <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                    <!-- Header -->
                    <div class="auth-header px-6 sm:px-8 py-8 text-center">
                        <h2 class="text-3xl font-black text-white mb-2">{{ request()->routeIs('login') ? 'Login' : 'Daftar' }}</h2>
                        <p class="text-blue-100">{{ request()->routeIs('login') ? 'Masuk ke akun Anda' : 'Buat akun baru' }}</p>
                    </div>

                    <!-- Form Content -->
                    <div class="px-6 sm:px-8 py-8">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
