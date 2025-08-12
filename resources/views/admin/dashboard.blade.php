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
                        Admin Dashboard
                    </span>
                </h2>
                <p class="text-center text-gray-400 mt-2 text-lg">Kelola sistem dan pengguna dengan mudah</p>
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

        .admin-badge {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.2), rgba(245, 101, 101, 0.2));
            border: 1px solid rgba(239, 68, 68, 0.3);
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
                    <div class="inline-flex items-center space-x-2 admin-badge rounded-full px-6 py-3 mb-6">
                        <div class="w-2 h-2 bg-red-400 rounded-full animate-pulse"></div>
                        <span class="text-sm font-medium text-red-200">Administrator Panel</span>
                    </div>
                    <h3 class="text-4xl md:text-5xl font-black tracking-tight mb-4">
                        <span class="text-gradient">Ringkasan</span>
                        <span class="text-white">Sistem</span>
                    </h3>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">
                    <!-- Total Pengguna Card -->
                    <div class="group glass-effect rounded-2xl p-8 hover-lift hover:scale-105 transition-all duration-300">
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center group-hover:rotate-12 transition-transform duration-300">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <h4 class="text-xl font-bold mb-3 text-white">Total Pengguna</h4>
                        <p class="text-5xl font-black text-gradient mb-2">
                            {{ $totalUsers }}
                        </p>
                        <p class="text-gray-400 text-sm">Pengguna terdaftar</p>
                    </div>

                    <!-- Total Catatan Card -->
                    <div class="group glass-effect rounded-2xl p-8 hover-lift hover:scale-105 transition-all duration-300">
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-16 h-16 bg-gradient-to-br from-green-400 to-emerald-600 rounded-2xl flex items-center justify-center group-hover:rotate-12 transition-transform duration-300">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                        </div>
                        <h4 class="text-xl font-bold mb-3 text-white">Total Catatan</h4>
                        <p class="text-5xl font-black text-gradient mb-2">
                            {{ $totalPerjalanan }}
                        </p>
                        <p class="text-gray-400 text-sm">Perjalanan tersimpan</p>
                    </div>

                    <!-- Kelola User Card -->
                    <div class="group">
                        <a href="{{ route('admin.users.index') }}" class="block glass-effect rounded-2xl p-8 hover-lift hover:scale-105 transition-all duration-300 h-full">
                            <div class="flex items-center justify-between mb-6">
                                <div class="w-16 h-16 bg-gradient-to-br from-yellow-400 to-orange-600 rounded-2xl flex items-center justify-center group-hover:rotate-12 transition-transform duration-300">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <h4 class="text-xl font-bold mb-3 text-white">Kelola User</h4>
                            <p class="text-gray-400 mb-4">Lihat, tambah, edit, dan hapus pengguna</p>
                            <div class="flex items-center space-x-2 text-yellow-400">
                                <span class="text-sm font-medium">Kelola sekarang</span>
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </div>
                        </a>
                    </div>

                    <!-- Kelola Catatan Card -->
                    <div class="group">
                        <a href="{{ route('admin.perjalanan.index') }}" class="block glass-effect rounded-2xl p-8 hover-lift hover:scale-105 transition-all duration-300 h-full">
                            <div class="flex items-center justify-between mb-6">
                                <div class="w-16 h-16 bg-gradient-to-br from-purple-400 to-indigo-600 rounded-2xl flex items-center justify-center group-hover:rotate-12 transition-transform duration-300">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                </div>
                            </div>
                            <h4 class="text-xl font-bold mb-3 text-white">Kelola Catatan</h4>
                            <p class="text-gray-400 mb-4">Lihat, edit, dan hapus catatan perjalanan</p>
                            <div class="flex items-center space-x-2 text-purple-400">
                                <span class="text-sm font-medium">Kelola sekarang</span>
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- System Info Section -->
                <div class="glass-effect rounded-2xl p-8">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-3xl font-black text-white">Informasi Sistem</h3>
                        <div class="flex items-center space-x-2 glass-effect rounded-full px-4 py-2">
                            <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                            <span class="text-sm font-medium text-gray-300">System Online</span>
                        </div>
                    </div>

                    <!-- System Status Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <!-- Server Status -->
                        <div class="bg-slate-800/50 backdrop-filter backdrop-blur-sm border border-slate-700/50 p-6 rounded-xl">
                            <div class="flex items-center space-x-3 mb-4">
                                <div class="w-10 h-10 bg-gradient-to-br from-green-400 to-emerald-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-lg font-bold text-white">Server Status</h4>
                                    <p class="text-green-400 text-sm font-medium">Online</p>
                                </div>
                            </div>
                            <p class="text-gray-400 text-sm">Sistem berjalan dengan normal</p>
                        </div>

                        <!-- Database Status -->
                        <div class="bg-slate-800/50 backdrop-filter backdrop-blur-sm border border-slate-700/50 p-6 rounded-xl">
                            <div class="flex items-center space-x-3 mb-4">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-lg font-bold text-white">Database</h4>
                                    <p class="text-blue-400 text-sm font-medium">Connected</p>
                                </div>
                            </div>
                            <p class="text-gray-400 text-sm">Database berjalan optimal</p>
                        </div>

                        <!-- Last Update -->
                        <div class="bg-slate-800/50 backdrop-filter backdrop-blur-sm border border-slate-700/50 p-6 rounded-xl">
                            <div class="flex items-center space-x-3 mb-4">
                                <div class="w-10 h-10 bg-gradient-to-br from-purple-400 to-purple-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-lg font-bold text-white">Last Update</h4>
                                    <p class="text-purple-400 text-sm font-medium">{{ now()->format('d M Y, H:i') }}</p>
                                </div>
                            </div>
                            <p class="text-gray-400 text-sm">Data terbaru tersinkron</p>
                        </div>
                    </div>

                    <!-- Admin Notice -->
                    <div class="mt-8 p-6 bg-gradient-to-r from-slate-800/30 to-slate-700/30 rounded-xl border border-slate-600/30">
                        <div class="flex items-start space-x-3">
                            <div class="w-6 h-6 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-white mb-2">Informasi Administrator</h4>
                                <p class="text-gray-400 text-sm leading-relaxed">
                                    Gunakan menu di atas untuk mengelola data pengguna dan catatan perjalanan. 
                                    Pastikan untuk melakukan backup data secara berkala dan pantau aktivitas sistem secara rutin.
                                    Anda memiliki akses penuh untuk menambahkan, mengedit, atau menghapus data sesuai kebutuhan.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>