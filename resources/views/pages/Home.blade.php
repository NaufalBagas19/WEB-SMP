@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section id="home" class="relative text-white overflow-hidden pt-24 pb-32 bg-gradient-to-br from-primary-500 via-primary-600 to-blue-700">
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-[url('{{ asset('images/hero.jpg') }}')] bg-cover bg-center"></div>
        <div class="absolute inset-0 bg-primary-900/70"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 animate-fade-in-up">
                Selamat Datang di<br>
                <span class="bg-gradient-to-r from-white to-blue-100 bg-clip-text text-transparent">SMP YUSTIAPURI</span>
            </h1>
            <p class="text-xl md:text-2xl text-blue-100 mb-10 max-w-2xl mx-auto leading-relaxed">
                Sekolah unggulan dengan pendidikan berkualitas tinggi, membentuk generasi muda yang berprestasi dan berakhlak mulia.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="#profil" class="group bg-white text-primary-600 px-8 py-4 rounded-2xl font-semibold text-lg shadow-2xl hover:shadow-3xl transform hover:-translate-y-1 transition-all duration-300 flex items-center space-x-2">
                    <span>Lihat Profil</span>
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
                <a href="#kontak" class="border-2 border-white/30 hover:border-white text-white px-8 py-4 rounded-2xl font-semibold text-lg hover:bg-white/10 backdrop-blur-sm transition-all duration-300">
                    Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Visi Misi Section (BONUS) -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-20">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Visi & Misi</h2>
            <div class="w-24 h-1 bg-primary-500 mx-auto rounded-full"></div>
        </div>

        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 bg-primary-500 text-white rounded-2xl flex items-center justify-center flex-shrink-0 mt-1">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Visi</h3>
                        <p class="text-gray-600 leading-relaxed">Menjadi sekolah menengah pertama yang unggul dalam prestasi akademik dan non-akademik berbasis iman, ilmu, dan amal.</p>
                    </div>
                </div>
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 bg-primary-500 text-white rounded-2xl flex items-center justify-center flex-shrink-0 mt-1">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Misi</h3>
                        <ul class="text-gray-600 space-y-1 ml-6">
                            <li class="flex items-center">• Mengembangkan potensi siswa secara optimal</li>
                            <li class="flex items-center">• Menanamkan nilai-nilai agama dan moral</li>
                            <li class="flex items-center">• Menciptakan lingkungan belajar yang kondusif</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="relative">
                <div class="bg-gradient-to-br from-primary-500 to-primary-600 rounded-3xl p-12 text-white shadow-2xl transform rotate-6 hover:rotate-0 transition-all duration-500">
                    <h3 class="text-5xl font-bold mb-6 text-center">37</h3>
                    <p class="text-xl text-center opacity-90">Siswa Aktif</p>
                    <div class="absolute -inset-2 bg-gradient-to-r from-yellow-400 via-orange-400 to-red-400 rounded-3xl blur opacity-75 animate-pulse"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Profil Section -->
<section id="profil" class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-20">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Profil Sekolah</h2>
            <div class="w-24 h-1 bg-primary-500 mx-auto rounded-full"></div>
        </div>

        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-8">
                <div class="bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Tentang SMP YUSTIAPURI</h3>
                    <p class="text-lg text-gray-600 leading-relaxed mb-8">
                        SMP YUSTIAPURI adalah sekolah menengah pertama yang berkomitmen memberikan pendidikan berkualitas
                        dengan pendekatan holistik. Kami percaya setiap anak memiliki potensi luar biasa yang perlu
                        dikembangkan melalui pembelajaran yang menyenangkan dan bermakna.
                    </p>
                    <div class="grid grid-cols-2 gap-6">
                        <div class="text-center p-6 bg-primary-500/10 rounded-2xl">
                            <div class="text-3xl font-bold text-primary-600 mb-2">{{ $schoolData['students'] }}</div>
                            <div class="text-sm text-gray-600 font-medium">Siswa Aktif</div>
                        </div>
                        <div class="text-center p-6 bg-emerald-500/10 rounded-2xl">
                            <div class="text-3xl font-bold text-emerald-600 mb-2">9</div>
                            <div class="text-sm text-gray-600 font-medium">Guru Profesional</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Google Maps -->
            <div class="relative">
                <iframe
                    src="https://maps.google.com/maps?q=-6.2180561,106.5986617&z=17&output=embed"
                    width="100%"
                    height="400"
                    style="border:0; border-radius: 20px;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    class="shadow-2xl rounded-3xl w-full">
                </iframe>
            </div>
        </div>
    </div>
</section>

<!-- Dewan Guru -->
<section id="guru" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-20">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Dewan Guru</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Tim pengajar profesional dan berpengalaman yang berdedikasi untuk kesuksesan siswa</p>
            <div class="w-24 h-1 bg-primary-500 mx-auto rounded-full mt-6"></div>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($teachers as $teacher)
            <div class="group bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl hover:-translate-y-4 transition-all duration-500 border border-gray-100 hover:border-primary-200">
                <div class="relative mb-6">
                    <img src="{{ asset('images/' . $teacher['image']) }}" alt="{{ $teacher['name'] }}"
                         class="w-32 h-32 rounded-3xl object-cover mx-auto shadow-2xl group-hover:scale-110 transition-transform duration-300">
                    <div class="absolute -bottom-2 -right-4 w-16 h-16 bg-primary-500 rounded-3xl flex items-center justify-center text-white font-bold text-xl shadow-lg">
                        {{ substr($teacher['name'], 0, 1) }}
                    </div>
                </div>
                <h3 class="text-xl font-bold text-gray-900 text-center mb-2 group-hover:text-primary-600 transition-colors">{{ $teacher['name'] }}</h3>
                <p class="text-primary-600 font-semibold text-center text-lg">{{ $teacher['position'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Ekstrakurikuler -->
<section id="ekskul" class="py-24 bg-gradient-to-b from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-20">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Ekstrakurikuler</h2>
            <div class="w-24 h-1 bg-primary-500 mx-auto rounded-full"></div>
        </div>

        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <div class="sticky top-24">
                    <span class="inline-flex px-4 py-2 bg-primary-500/10 text-primary-600 rounded-full text-sm font-semibold mb-8">PRAMUKA</span>
                    <h3 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 leading-tight">Pramuka<br>Gerakan Kepramukaan</h3>
                    <p class="text-xl text-gray-600 mb-8 leading-relaxed max-w-lg">
                        Kegiatan Pramuka di SMP YUSTIAPURI melatih kepemimpinan, kerja sama tim,
                        keterampilan hidup, dan ketangguhan fisik siswa melalui berbagai kegiatan
                        menarik dan mendidik.
                    </p>
                    <ul class="space-y-4 text-gray-600 mb-12">
                        <li class="flex items-start space-x-3">
                            <svg class="w-6 h-6 text-primary-500 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Latihan kemah dan survival</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <svg class="w-6 h-6 text-primary-500 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Pengembangan kepemimpinan</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <svg class="w-6 h-6 text-primary-500 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Kerja tim dan disiplin</span>
                        </li>
                    </ul>
                    <a href="#kontak" class="inline-flex items-center space-x-3 bg-primary-500 text-white px-8 py-4 rounded-2xl font-semibold text-lg hover:bg-primary-600 transition-all shadow-xl hover:shadow-2xl hover:-translate-y-1">
                        <span>Daftar Sekarang</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="relative">
                <img src="{{ asset('images/pramuka.jpg') }}" alt="Kegiatan Pramuka"
                     class="w-full rounded-3xl shadow-2xl hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent rounded-3xl"></div>
            </div>
        </div>
    </div>
</section>

<!-- Kontak Section -->
<section id="kontak" class="py-24 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-20">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Hubungi Kami</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Punya pertanyaan? Jangan ragu untuk menghubungi kami</p>
            <div class="w-24 h-1 bg-primary-500 mx-auto rounded-full mt-6"></div>
        </div>

        <div class="grid lg:grid-cols-2 gap-12">
            <!-- Contact Info -->
            <div class="space-y-8">
                <div class="bg-gradient-to-r from-primary-500 to-primary-600 rounded-3xl p-10 text-white shadow-2xl">
                    <h3 class="text-2xl font-bold mb-6">Informasi Kontak</h3>
                    <div class="space-y-6">
                        <div class="flex items-center space-x-4 p-4 bg-white/10 rounded-2xl backdrop-blur-sm">
                            <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-lg">{{ $schoolData['phone'] }}</p>
                                <p class="opacity-90">Panggil sekarang</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4 p-4 bg-white/10 rounded-2xl backdrop-blur-sm">
                            <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-lg">{{ $schoolData['email'] }}</p>
                                <p class="opacity-90">Kirim email</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div>
                <form class="bg-white rounded-3xl p-10 shadow-2xl hover:shadow-3xl transition-all duration-300 space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" required
                               class="w-full px-5 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200 bg-gray-50 hover:bg-white">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                        <input type="email" required
                               class="w-full px-5 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200 bg-gray-50 hover:bg-white">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pesan</label>
                        <textarea rows="5" required
                                  class="w-full px-5 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200 bg-gray-50 hover:bg-white resize-vertical"></textarea>
                    </div>
                    <button type="submit"
                            class="w-full bg-gradient-to-r from-primary-500 to-primary-600 text-white py-5 px-6 rounded-2xl font-semibold text-lg shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 flex items-center justify-center space-x-2">
                        <span>Kirim Pesan</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
    .animate-fade-in-up {
        animation: fadeInUp 1s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .font-inter {
        font-family: 'Inter', sans-serif;
    }
</style>
@endsection
