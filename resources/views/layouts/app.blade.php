<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'SMP YUSTIAPURI') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#EFF6FF',
                            500: '#60A5FA',
                            600: '#3B82F6',
                            700: '#1D4ED8'
                        }
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="font-inter bg-gray-50 text-gray-900">
    <!-- Navbar -->
    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-200/50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                   <a href="/" class="flex items-center space-x-3">
    <img src="{{ asset('images/logo.png') }}" alt="Logo SMP Yustiapuri" class="w-10 h-10 object-contain">
    <span class="font-bold text-xl text-gray-900">SMP YUSTIAPURI</span>
</a>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="#home" class="text-gray-700 hover:text-primary-600 font-medium py-2 transition-all duration-200">Beranda</a>
                    <a href="#profil" class="text-gray-700 hover:text-primary-600 font-medium py-2 transition-all duration-200">Profil</a>
                    <a href="#guru" class="text-gray-700 hover:text-primary-600 font-medium py-2 transition-all duration-200">Dewan Guru</a>
                    <a href="#ekskul" class="text-gray-700 hover:text-primary-600 font-medium py-2 transition-all duration-200">Ekstrakurikuler</a>
                    <a href="#kontak" class="text-gray-700 hover:text-primary-600 font-medium py-2 transition-all duration-200">Kontak</a>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" class="text-gray-700 hover:text-primary-600 p-1">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu -->
        <div id="mobile-menu" class="md:hidden hidden bg-white border-t border-gray-200">
            <div class="px-4 pt-2 pb-3 space-y-1">
                <a href="#home" class="block text-gray-700 hover:text-primary-600 font-medium py-2">Beranda</a>
                <a href="#profil" class="block text-gray-700 hover:text-primary-600 font-medium py-2">Profil</a>
                <a href="#guru" class="block text-gray-700 hover:text-primary-600 font-medium py-2">Dewan Guru</a>
                <a href="#ekskul" class="block text-gray-700 hover:text-primary-600 font-medium py-2">Ekstrakurikuler</a>
                <a href="#kontak" class="block text-gray-700 hover:text-primary-600 font-medium py-2">Kontak</a>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- School Info -->
                <div>
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-12 h-12 bg-primary-500 rounded-xl flex items-center justify-center">
                            <span class="text-white font-bold text-lg">SY</span>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">SMP YUSTIAPURI</h3>
                    </div>
                    <p class="text-gray-600 mb-4">Sekolah unggulan dengan pendidikan berkualitas tinggi.</p>
                    <div class="space-y-2 text-sm">
                        <p><strong>Telp:</strong> {{ $schoolData['phone'] ?? '(021) 5510287' }}</p>
                        <p><strong>Email:</strong> {{ $schoolData['email'] ?? 'smpyustiapuri17@gmail.com' }}</p>
                        <p><strong>Alamat:</strong> {{ $schoolData['address'] ?? 'Jl. Danau Batur Raya, RT.5/RW.7, Bencongan Indah, Kecamatan Kelapa Dua, Kabupaten Tangerang, Banten 15810' }}</p>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold text-gray-900 mb-6">Quick Links</h4>
                    <ul class="space-y-3">
                        <li><a href="#home" class="text-gray-600 hover:text-primary-600 transition-colors">Beranda</a></li>
                        <li><a href="#profil" class="text-gray-600 hover:text-primary-600 transition-colors">Profil Sekolah</a></li>
                        <li><a href="#guru" class="text-gray-600 hover:text-primary-600 transition-colors">Dewan Guru</a></li>
                        <li><a href="#ekskul" class="text-gray-600 hover:text-primary-600 transition-colors">Ekstrakurikuler</a></li>
                        <li><a href="#kontak" class="text-gray-600 hover:text-primary-600 transition-colors">Kontak</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="text-lg font-semibold text-gray-900 mb-6">Hubungi Kami</h4>
                    <div class="space-y-3">
                        <p class="text-gray-600">Jl. Danau Batur Raya, RT.5/RW.7, Bencongan Indah, Kecamatan Kelapa Dua, Kabupaten Tangerang, Banten 15810</p>
                        <div class="flex space-x-4">
                            <a href="tel:{{ $schoolData['phone'] ?? '(021) 5510287' }}" class="w-10 h-10 bg-primary-500 text-white rounded-xl flex items-center justify-center hover:bg-primary-600 transition-all">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                            </a>
                            <a href="mailto:{{ $schoolData['email'] ?? 'smpyustiapuri17@gmail.com' }}" class="w-10 h-10 bg-primary-500 text-white rounded-xl flex items-center justify-center hover:bg-primary-600 transition-all">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                            </a>
                            <a href="https://www.instagram.com/smpyustiapuri_tangerang/" target="_blank" class="w-10 h-10 bg-primary-500 text-white rounded-xl flex items-center justify-center hover:bg-primary-600 transition-all">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-200 mt-12 pt-8 text-center">
                <p class="text-gray-500 text-sm">&copy; 2026 SMP YUSTIAPURI. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('nav');
            if (window.scrollY > 10) {
                navbar.classList.add('shadow-lg');
            } else {
                navbar.classList.remove('shadow-lg');
            }
        });
    </script>
</body>
</html>
