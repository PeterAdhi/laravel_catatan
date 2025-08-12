<x-app-layout>
    <x-slot name="header">
        <!-- Custom Header dengan Style Modern -->
        <div class="relative overflow-hidden bg-slate-900">
            <!-- Background Elements -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div class="absolute top-0 right-0 w-72 h-72 bg-blue-500 rounded-full mix-blend-multiply filter blur-xl opacity-10"></div>
                <div class="absolute bottom-0 left-0 w-80 h-80 bg-purple-500 rounded-full mix-blend-multiply filter blur-xl opacity-10"></div>
                <div class="absolute inset-0" style="background-image: radial-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px); background-size: 50px 50px;"></div>
            </div>
            
            <div class="relative z-10 py-8">
                <h2 class="text-4xl font-black text-center">
                    <span class="text-gradient bg-gradient-to-r from-blue-400 via-purple-500 to-pink-400 bg-clip-text text-transparent">
                        Dashboard
                    </span>
                </h2>
                <p class="text-center text-gray-400 mt-2 text-lg">Kelola perjalanan Anda dengan mudah</p>
            </div>
        </div>
    </x-slot>

    <!-- Custom Styles -->
    <style>
        .glass-effect {
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .text-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .float-animation {
            animation: float 4s ease-in-out infinite;
        }
        
        .hover-lift {
            transition: all 0.3s ease;
        }
        
        .hover-lift:hover {
            transform: translateY(-5px);
        }
    </style>

    <div class="min-h-screen bg-slate-900 text-white">
        <!-- Background Elements -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-20 left-10 w-72 h-72 bg-blue-500 rounded-full mix-blend-multiply filter blur-xl opacity-20 float-animation"></div>
            <div class="absolute top-40 right-20 w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-xl opacity-20 float-animation" style="animation-delay: -2s"></div>
            <div class="absolute bottom-20 left-20 w-80 h-80 bg-pink-500 rounded-full mix-blend-multiply filter blur-xl opacity-20 float-animation" style="animation-delay: -1s"></div>
            <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 opacity-50"></div>
            <div class="absolute inset-0" style="background-image: radial-gradient(rgba(255, 255, 255, 0.1) 1px, transparent 1px); background-size: 50px 50px;"></div>
        </div>

        <div class="relative z-10 py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Welcome Section -->
                <div class="text-center mb-12">
                    <div class="inline-flex items-center space-x-2 glass-effect rounded-full px-6 py-3 mb-6">
                        <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                        <span class="text-sm font-medium text-gray-300">Selamat datang kembali</span>
                    </div>
                    <h3 class="text-4xl md:text-5xl font-black tracking-tight mb-4">
                        <span class="text-gradient">Ringkasan</span>
                        <span class="text-white">Perjalanan Anda</span>
                    </h3>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                    <!-- Total Catatan Card -->
                    <div class="group glass-effect rounded-2xl p-8 hover-lift hover:scale-105 transition-all duration-300">
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-16 h-16 bg-gradient-to-br from-indigo-400 to-purple-600 rounded-2xl flex items-center justify-center group-hover:rotate-12 transition-transform duration-300">
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <h4 class="text-xl font-bold mb-3 text-white">Total Catatan</h4>
                        <p class="text-5xl font-black text-gradient mb-2">
                            {{ $totalPerjalanan }}
                        </p>
                        <p class="text-gray-400 text-sm">Perjalanan tersimpan</p>
                    </div>

                    <!-- Add New Journey Card -->
                    <div class="group">
                        <a href="{{ route('perjalanan.create') }}" class="block glass-effect rounded-2xl p-8 hover-lift hover:scale-105 transition-all duration-300 h-full">
                            <div class="flex items-center justify-between mb-6">
                                <div class="w-16 h-16 bg-gradient-to-br from-green-400 to-emerald-600 rounded-2xl flex items-center justify-center group-hover:rotate-12 transition-transform duration-300">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                </div>
                            </div>
                            <h4 class="text-xl font-bold mb-3 text-white">Tambah Catatan</h4>
                            <p class="text-gray-400">Buat perjalanan baru</p>
                            <div class="flex items-center space-x-2 mt-4 text-green-400">
                                <span class="text-sm font-medium">Mulai sekarang</span>
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </div>
                        </a>
                    </div>

                    <!-- Quick Stats Card -->
                    <div class="group glass-effect rounded-2xl p-8 hover-lift hover:scale-105 transition-all duration-300">
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-16 h-16 bg-gradient-to-br from-pink-400 to-rose-600 rounded-2xl flex items-center justify-center group-hover:rotate-12 transition-transform duration-300">
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        </div>
                        <h4 class="text-xl font-bold mb-3 text-white">Status</h4>
                        <p class="text-2xl font-bold text-gradient mb-2">Aktif</p>
                        <p class="text-gray-400 text-sm">Siap mencatat</p>
                    </div>
                </div>

                <!-- Recent Journeys Section -->
                <div class="glass-effect rounded-2xl p-8">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-3xl font-black text-white">Catatan Terbaru</h3>
                        <div class="flex items-center space-x-2 glass-effect rounded-full px-4 py-2">
                            <div class="w-2 h-2 bg-blue-400 rounded-full animate-pulse"></div>
                            <span class="text-sm font-medium text-gray-300">Update Terkini</span>
                        </div>
                    </div>

                    @if ($perjalananTerakhir->isEmpty())
                        <div class="text-center py-16">
                            <div class="w-24 h-24 bg-gradient-to-br from-gray-600 to-gray-700 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <h4 class="text-2xl font-bold text-gray-300 mb-4">Belum Ada Catatan</h4>
                            <p class="text-gray-400 mb-8 max-w-md mx-auto">
                                Mari mulai petualangan Anda dengan membuat catatan perjalanan pertama!
                            </p>
                            <a href="{{ route('perjalanan.create') }}" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-500 to-purple-500 rounded-2xl font-bold text-white shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Buat Catatan Pertama
                            </a>
                        </div>
                    @else
                        <div class="space-y-6">
                            @foreach ($perjalananTerakhir as $perjalanan)
                                <div class="group bg-slate-800/50 backdrop-filter backdrop-blur-sm border border-slate-700/50 p-6 rounded-xl hover-lift transition-all duration-300">
                                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                                        <div class="flex-1 mb-4 md:mb-0">
                                            <div class="flex items-center space-x-3 mb-3">
                                                <div class="w-3 h-3 bg-blue-400 rounded-full"></div>
                                                <h4 class="text-2xl font-bold text-white">{{ $perjalanan->lokasi }}</h4>
                                            </div>
                                            <div class="flex flex-wrap gap-4 text-sm">
                                                <div class="flex items-center space-x-2 text-gray-300">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                    <span>{{ \Carbon\Carbon::parse($perjalanan->tanggal)->format('d F Y') }}</span>
                                                </div>
                                                <div class="flex items-center space-x-2 text-gray-300">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    <span>{{ $perjalanan->jam }}</span>
                                                </div>
                                                <div class="flex items-center space-x-2 text-gray-300">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                                    </svg>
                                                    <span>{{ $perjalanan->suhu }}°C</span>
                                                </div>
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- View All Button -->
                        <div class="text-center mt-12">
                            <a href="{{ route('perjalanan.index') }}" class="group inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-500 to-purple-500 rounded-2xl font-bold text-white shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300">
                                <span>Lihat Semua Catatan</span>
                                <svg class="ml-3 w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>