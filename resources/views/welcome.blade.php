<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Catatan Perjalanan') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900&display=swap" rel="stylesheet" />

        <!-- Styles -->
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            body {
                font-family: 'Inter', sans-serif;
            }
            
            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-20px); }
            }
            
            @keyframes drift {
                0%, 100% { transform: translateX(0px); }
                50% { transform: translateX(30px); }
            }
            
            .float-animation {
                animation: float 6s ease-in-out infinite;
            }
            
            .drift-animation {
                animation: drift 8s ease-in-out infinite;
            }
            
            .glass-effect {
                backdrop-filter: blur(20px);
                background: rgba(255, 255, 255, 0.05);
                border: 1px solid rgba(255, 255, 255, 0.1);
            }
            
            .hero-gradient {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }
            
            .text-gradient {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }
        </style>
    </head>
    <body class="antialiased bg-slate-900 text-white min-h-screen overflow-x-hidden">
        <!-- Background Elements -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none">
            <!-- Animated Background Blobs -->
            <div class="absolute top-10 left-10 w-72 h-72 bg-blue-500 rounded-full mix-blend-multiply filter blur-xl opacity-20 float-animation"></div>
            <div class="absolute top-32 right-20 w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-xl opacity-20 drift-animation"></div>
            <div class="absolute bottom-20 left-20 w-80 h-80 bg-pink-500 rounded-full mix-blend-multiply filter blur-xl opacity-20 float-animation" style="animation-delay: -2s"></div>
            <div class="absolute bottom-32 right-10 w-64 h-64 bg-cyan-500 rounded-full mix-blend-multiply filter blur-xl opacity-20 drift-animation" style="animation-delay: -4s"></div>
            
            <!-- Grid Pattern -->
            <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 opacity-50"></div>
            <div class="absolute inset-0" style="background-image: radial-gradient(rgba(255, 255, 255, 0.1) 1px, transparent 1px); background-size: 50px 50px;"></div>
        </div>

        <!-- Header -->
        <header class="relative z-20 p-6">
            <nav class="flex items-center justify-between max-w-7xl mx-auto">
                <a href="{{ url('/') }}" class="group flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-purple-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold text-gradient">
                        {{ config('app.name', 'Catatan Perjalanan') }}
                    </span>
                </a>
                
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="group relative px-6 py-3 font-semibold text-white glass-effect rounded-xl hover:scale-105 transition-all duration-300">
                            <span class="relative z-10">Dashboard</span>
                            <div class="absolute inset-0 bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="group relative px-6 py-3 font-semibold text-white glass-effect rounded-xl hover:scale-105 transition-all duration-300">
                            <span class="relative z-10">Masuk</span>
                            <div class="absolute inset-0 bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
                        </a>
                        
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-6 py-3 font-semibold bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300 text-white">
                                Daftar
                            </a>
                        @endif
                    @endauth
                </div>
            </nav>
        </header>

        <!-- Main Content -->
        <main class="relative z-10 flex-1 flex items-center justify-center px-6">
            <div class="text-center max-w-6xl mx-auto">
                <!-- Hero Badge -->
                <div class="inline-flex items-center space-x-2 glass-effect rounded-full px-6 py-3 mb-8">
                    <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                    <span class="text-sm font-medium text-gray-300">Dokumentasikan Perjalanan Anda</span>
                </div>

                <!-- Main Heading -->
                <h1 class="text-6xl md:text-8xl lg:text-9xl font-black tracking-tight mb-8">
                    <span class="block text-gradient">Catatan</span>
                    <span class="block text-white">Perjalanan</span>
                </h1>

                <!-- Subtitle -->
                <p class="text-xl md:text-2xl text-gray-300 leading-relaxed max-w-3xl mx-auto mb-12">
                    Simpan setiap momen berharga, dokumentasikan petualangan, dan ciptakan kenangan yang tak terlupakan dalam satu platform yang elegan dan modern.
                </p>

                <!-- Feature Highlights -->
                <div class="flex flex-wrap justify-center gap-4 mb-12">
                    <div class="flex items-center space-x-2 glass-effect rounded-full px-4 py-2">
                        <svg class="w-5 h-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-sm font-medium">Aman & Privat</span>
                    </div>
                    <div class="flex items-center space-x-2 glass-effect rounded-full px-4 py-2">
                        <svg class="w-5 h-5 text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"></path>
                        </svg>
                        <span class="text-sm font-medium">Mudah Diatur</span>
                    </div>
                    <div class="flex items-center space-x-2 glass-effect rounded-full px-4 py-2">
                        <svg class="w-5 h-5 text-pink-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-sm font-medium">Responsif</span>
                    </div>
                </div>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row justify-center items-center gap-6">
                    <a href="{{ route('register') }}" class="group relative px-12 py-4 text-lg font-bold text-white bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500 rounded-2xl shadow-2xl hover:shadow-purple-500/25 transition-all duration-300 transform hover:scale-105">
                        <span class="relative z-10 flex items-center space-x-2">
                            <span>Mulai Petualangan</span>
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-2xl blur opacity-0 group-hover:opacity-50 transition-opacity duration-300"></div>
                    </a>
                    
                    <a href="{{ route('login') }}" class="group px-12 py-4 text-lg font-bold text-white glass-effect rounded-2xl hover:scale-105 transition-all duration-300 border border-white/20">
                        <span class="flex items-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <span>Sudah Punya Akun?</span>
                        </span>
                    </a>
                </div>

                <!-- Features Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-20 max-w-5xl mx-auto">
                    <div class="group glass-effect rounded-2xl p-8 hover:scale-105 transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:rotate-12 transition-transform duration-300">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-4">Mudah Digunakan</h3>
                        <p class="text-gray-400">Interface yang intuitif dan user-friendly untuk pengalaman terbaik</p>
                    </div>

                    <div class="group glass-effect rounded-2xl p-8 hover:scale-105 transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-400 to-purple-600 rounded-2xl flex items-center justify-center mb-6 group-hover:rotate-12 transition-transform duration-300">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-4">Rich Media</h3>
                        <p class="text-gray-400">Simpan foto, video, dan catatan dalam satu tempat yang terorganisir</p>
                    </div>

                    <div class="group glass-effect rounded-2xl p-8 hover:scale-105 transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-br from-pink-400 to-pink-600 rounded-2xl flex items-center justify-center mb-6 group-hover:rotate-12 transition-transform duration-300">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-4">Cloud Sync</h3>
                        <p class="text-gray-400">Akses catatan Anda dari mana saja dengan sinkronisasi real-time</p>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="relative z-10 mt-20 py-8 border-t border-white/10">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="flex items-center space-x-3 mb-4 md:mb-0">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-400 to-purple-500 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <span class="font-semibold text-gradient">{{ config('app.name', 'Catatan Perjalanan') }}</span>
                    </div>
                    <div class="text-sm text-gray-400">
                        &copy; {{ date('Y') }} {{ config('app.name', 'Catatan Perjalanan') }}. Dibuat dengan ❤
                    </div>
                </div>
            </div>
        </footer>
    </body>
</html>