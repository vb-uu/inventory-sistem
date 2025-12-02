<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }} - Sistem Inventory Modern</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,900&display=swap" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body {
                font-family: 'Figtree', sans-serif;
                margin: 0;
                padding: 0;
            }
            .hero-gradient {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }
            .feature-card {
                transition: all 0.3s ease;
            }
            .feature-card:hover {
                transform: translateY(-8px);
            }
            nav {
                box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            }
            .btn-primary, .btn-submit {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 0.75rem 1.5rem;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                border-radius: 0.5rem;
                font-weight: 600;
                text-decoration: none;
                border: none;
                cursor: pointer;
                transition: all 0.3s ease;
            }
            .btn-primary:hover, .btn-submit:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 16px rgba(102, 126, 234, 0.4);
            }
            .btn-cancel {
                display: inline-block;
                padding: 0.75rem 1.5rem;
                background: transparent;
                color: white;
                border: 2px solid white;
                border-radius: 0.5rem;
                font-weight: 600;
                text-decoration: none;
                cursor: pointer;
                transition: all 0.3s ease;
            }
            .btn-cancel:hover {
                background: rgba(255,255,255,0.1);
                transform: translateY(-2px);
            }
        </style>
    </head>
    <body class="bg-gray-50">
        <!-- Navigation -->
        @if (Route::has('login'))
            <nav class="fixed top-0 w-full bg-white z-50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg flex items-center justify-center text-white font-bold text-lg">
                            📦
                        </div>
                        <h1 class="text-xl font-bold text-gray-800">Inventory</h1>
                    </div>
                    <div class="flex gap-4 items-center justify-center flex-1">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn-primary">Dashboard</a>
                        @endauth
                    </div>
                </div>
            </nav>
        @endif

        <!-- Hero Section -->
        <div class="hero-gradient min-h-screen pt-32 pb-12 px-4 sm:px-6 lg:px-8 flex items-center">
            <div class="max-w-6xl mx-auto w-full">
                <div class="grid md:grid-cols-2 gap-12 items-center">
                    <!-- Left Content -->
                    <div class="text-white">
                        <h2 class="text-5xl md:text-6xl font-black mb-6 leading-tight">
                            Kelola Inventory dengan Mudah
                        </h2>
                        <p class="text-lg text-gray-100 mb-8 leading-relaxed">
                            Platform inventory modern yang membantu Anda mengelola produk, stok, dan laporan secara real-time dengan antarmuka yang intuitif.
                        </p>
                        <div class="flex gap-4 flex-wrap">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="btn-submit" style="background: white; color: #667eea;">Buka Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="btn-submit" style="background: white; color: #667eea;">Login</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn-cancel">Daftar</a>
                                @endif
                            @endauth
                        </div>
                    </div>

                    <!-- Right Illustration -->
                    <div class="hidden md:flex justify-center items-center">
                        <div class="w-full h-96 bg-white bg-opacity-10 backdrop-blur-lg rounded-2xl p-8 border border-white border-opacity-20 flex flex-col items-center justify-center">
                            <div class="text-7xl mb-4">📊</div>
                            <p class="text-white text-center font-semibold">Manajemen Inventory Terpadu</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <section class="py-20 px-4 sm:px-6 lg:px-8 bg-white">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    <h3 class="text-4xl font-black text-gray-900 mb-4">Fitur Unggulan</h3>
                    <p class="text-lg text-gray-600">Kelola inventory Anda dengan lebih efisien</p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div class="feature-card bg-blue-50 rounded-lg p-8 border border-blue-200">
                        <div class="text-5xl mb-4">📦</div>
                        <h4 class="text-xl font-bold text-gray-900 mb-3">Manajemen Produk</h4>
                        <p class="text-gray-700 text-sm">Tambah, edit, dan kelola produk dengan mudah</p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="feature-card bg-green-50 rounded-lg p-8 border border-green-200">
                        <div class="text-5xl mb-4">📈</div>
                        <h4 class="text-xl font-bold text-gray-900 mb-3">Tracking Stok</h4>
                        <p class="text-gray-700 text-sm">Pantau pergerakan stok masuk dan keluar real-time</p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="feature-card bg-purple-50 rounded-lg p-8 border border-purple-200">
                        <div class="text-5xl mb-4">📋</div>
                        <h4 class="text-xl font-bold text-gray-900 mb-3">Laporan Detail</h4>
                        <p class="text-gray-700 text-sm">Buat laporan lengkap tentang inventory Anda</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="hero-gradient py-16 px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto text-center text-white">
                <h3 class="text-4xl font-black mb-4">Siap Memulai?</h3>
                <p class="text-lg mb-8 text-gray-100">Kelola inventory Anda sekarang juga</p>
                <div class="flex gap-4 justify-center flex-wrap">
                    @guest
                        <a href="{{ route('login') }}" class="btn-submit" style="background: white; color: #667eea;">Login</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-cancel">Daftar</a>
                        @endif
                    @else
                        <a href="{{ url('/dashboard') }}" class="btn-submit" style="background: white; color: #667eea;">Buka Dashboard</a>
                    @endguest
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-900 text-gray-400 py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="grid md:grid-cols-4 gap-8 mb-8">
                    <div>
                        <h5 class="font-bold text-white mb-4">Tentang</h5>
                        <p class="text-sm">Sistem inventory terpercaya untuk bisnis modern Anda.</p>
                    </div>
                    <div>
                        <h5 class="font-bold text-white mb-4">Produk</h5>
                        <ul class="space-y-2 text-sm">
                            <li><a href="#" class="hover:text-white">Fitur</a></li>
                            <li><a href="#" class="hover:text-white">Harga</a></li>
                            <li><a href="#" class="hover:text-white">FAQ</a></li>
                        </ul>
                    </div>
                    <div>
                        <h5 class="font-bold text-white mb-4">Dukungan</h5>
                        <ul class="space-y-2 text-sm">
                            <li><a href="#" class="hover:text-white">Bantuan</a></li>
                            <li><a href="#" class="hover:text-white">Kontak</a></li>
                            <li><a href="#" class="hover:text-white">Dokumentasi</a></li>
                        </ul>
                    </div>
                    <div>
                        <h5 class="font-bold text-white mb-4">Legal</h5>
                        <ul class="space-y-2 text-sm">
                            <li><a href="#" class="hover:text-white">Privacy</a></li>
                            <li><a href="#" class="hover:text-white">Terms</a></li>
                            <li><a href="#" class="hover:text-white">Cookies</a></li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-gray-800 pt-8 text-center text-sm">
                    <p>&copy; {{ date('Y') }} Inventory System. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </body>
</html>
