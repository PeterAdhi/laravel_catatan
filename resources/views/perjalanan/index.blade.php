<x-app-layout>
    <!-- Custom Styles -->
    <style>
        .ultra-bright-card {
            background: linear-gradient(145deg, #ffffff, #f8fafc);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .text-gradient {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 50%, #ec4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }
        
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        
        .hover-lift {
            transition: all 0.3s ease;
        }
        
        .hover-lift:hover {
            transform: translateY(-3px);
        }

        .bright-shadow {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }
        
        .bright-shadow:hover {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }

        .journey-card {
            background: linear-gradient(145deg, #ffffff, #f8fafc);
            border: 1px solid rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .journey-card:hover {
            background: linear-gradient(145deg, #f8fafc, #f1f5f9);
            border-color: rgba(59, 130, 246, 0.2);
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }
    </style>

    <div class="min-h-screen bg-gray-50 text-gray-700">
        <!-- Background Elements -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-20 left-10 w-72 h-72 bg-blue-100 rounded-full mix-blend-multiply filter blur-xl opacity-40 float-animation"></div>
            <div class="absolute top-40 right-20 w-96 h-96 bg-purple-100 rounded-full mix-blend-multiply filter blur-xl opacity-40 float-animation" style="animation-delay: -2s"></div>
            <div class="absolute bottom-20 left-20 w-80 h-80 bg-pink-100 rounded-full mix-blend-multiply filter blur-xl opacity-40 float-animation" style="animation-delay: -1s"></div>
            <div class="absolute inset-0 bg-gradient-to-br from-white via-gray-50 to-blue-50 opacity-80"></div>
            <div class="absolute inset-0" style="background-image: radial-gradient(rgba(0,0,0,0.02) 1px, transparent 1px); background-size: 50px 50px;"></div>
        </div>

        <div class="relative z-10 py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Breadcrumb Navigation -->
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center space-x-2 text-sm text-gray-500">
                        <a href="{{ route('dashboard') }}" class="hover:text-gray-700 transition-colors">Dashboard</a>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                        <span class="text-gray-700 font-medium">Semua Catatan</span>
                    </div>

                    <!-- Add New Journey Button -->
                    <a href="{{ route('perjalanan.create') }}" class="group inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-400 to-purple-400 rounded-xl font-bold text-white shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span>Tambah Catatan</span>
                    </a>
                </div>

                <!-- Stats Section -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                    <div class="ultra-bright-card rounded-2xl p-6 bright-shadow">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-300 to-blue-400 rounded-xl flex items-center justify-center text-white shadow-sm">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-2xl font-bold text-gray-700">{{ $perjalanan->count() }}</p>
                                <p class="text-gray-500 text-sm">Total Catatan</p>
                            </div>
                        </div>
                    </div>

                    <div class="ultra-bright-card rounded-2xl p-6 bright-shadow">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-purple-300 to-purple-400 rounded-xl flex items-center justify-center text-white shadow-sm">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-2xl font-bold text-gray-700">{{ $perjalanan->pluck('lokasi')->unique()->count() }}</p>
                                <p class="text-gray-500 text-sm">Lokasi Unik</p>
                            </div>
                        </div>
                    </div>

                    <div class="ultra-bright-card rounded-2xl p-6 bright-shadow">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-pink-300 to-pink-400 rounded-xl flex items-center justify-center text-white shadow-sm">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>   
                                <p class="text-2xl font-bold text-gray-700">
                                    {{ $perjalanan->isNotEmpty() ? \Carbon\Carbon::parse($perjalanan->first()->tanggal)->format('M Y') : '-' }}
                                </p>
                                <p class="text-gray-500 text-sm">Terbaru</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Journey List -->
                <div class="ultra-bright-card rounded-2xl p-8 bright-shadow">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-2xl font-black text-gray-700">Daftar Perjalanan</h3>
                        <div class="flex items-center space-x-2 bg-white rounded-full px-4 py-2 shadow-sm">
                            <div class="w-2 h-2 bg-blue-400 rounded-full animate-pulse"></div>
                            <span class="text-sm font-medium text-gray-600">{{ $perjalanan->total() }} Catatan</span>
                        </div>
                    </div>

                    @if ($perjalanan->isEmpty())
                        <!-- Empty State -->
                        <div class="text-center py-16">
                            <div class="w-24 h-24 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <h4 class="text-2xl font-bold text-gray-600 mb-4">Belum Ada Catatan Perjalanan</h4>
                            <p class="text-gray-500 mb-8 max-w-md mx-auto">
                                Mulai dokumentasikan perjalanan Anda dengan membuat catatan pertama. Setiap perjalanan memiliki cerita yang unik!
                            </p>
                            <a href="{{ route('perjalanan.create') }}" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-400 to-purple-400 rounded-2xl font-bold text-white shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Buat Catatan Pertama
                            </a>
                        </div>
                    @else
                       <!-- Journey Cards Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach ($perjalanan as $catatan)
                                <div class="journey-card rounded-2xl p-6 group">
                                    <!-- Location Header -->
                                    <div class="flex items-start justify-between mb-4">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-10 h-10 bg-gradient-to-br from-blue-300 to-purple-400 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform duration-300 text-white">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                </svg>
                                            </div>
                                            <h4 class="text-xl font-bold text-gray-700">{{ $catatan->lokasi }}</h4>
                                        </div>
                                        <div class="flex items-center space-x-1 text-orange-500">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                            </svg>
                                            <span class="text-sm font-medium">{{ $catatan->suhu }}°C</span>
                                        </div>
                                    </div>

                                    <!-- Journey Details -->
                                    <div class="space-y-3">
                                        <div class="flex items-center space-x-3 text-gray-600">
                                            <div class="w-6 h-6 bg-gray-100 rounded-lg flex items-center justify-center">
                                                <svg class="w-3 h-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                            <span class="text-sm">{{ \Carbon\Carbon::parse($catatan->tanggal)->format('d F Y') }}</span>
                                        </div>

                                        <div class="flex items-center space-x-3 text-gray-600">
                                            <div class="w-6 h-6 bg-gray-100 rounded-lg flex items-center justify-center">
                                                <svg class="w-3 h-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </div>
                                            <span class="text-sm">{{ $catatan->jam }}</span>
                                        </div>
                                    </div>

                                    <!-- Card Footer -->
                                    <div class="mt-6 pt-4 border-t border-gray-200">
                                        <div class="flex items-center justify-between">
                                            @if(auth()->user()->role === 'admin')
                                                <div class="flex items-center space-x-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                                    <!-- Edit Button -->
                                                    <a href="{{ route('perjalanan.edit', $catatan->id) }}" class="flex items-center space-x-1 text-blue-500 hover:text-blue-600 transition-colors duration-200">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                        </svg>
                                                        <span class="text-xs font-medium">Edit</span>
                                                    </a>
                                                    
                                                    <!-- Delete Button -->
                                                    <form action="{{ route('perjalanan.destroy', $catatan->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan perjalanan ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="flex items-center space-x-1 text-red-500 hover:text-red-600 transition-colors duration-200">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                            </svg>
                                                            <span class="text-xs font-medium">Hapus</span>
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div> <!-- penutup .journey-card -->
                            @endforeach
                        </div>

                        <!-- Pagination -->
                    @if ($perjalanan->hasPages())
                        <div class="mt-12 flex justify-center">
                            <nav class="inline-flex items-center space-x-2" aria-label="Pagination">

                                {{-- Tombol Previous --}}
                                @if ($perjalanan->onFirstPage())
                                    <span class="px-4 py-2 text-sm rounded-full bg-gray-100 text-gray-400 cursor-not-allowed">Prev</span>
                                @else
                                    <a href="{{ $perjalanan->previousPageUrl() }}" 
                                    class="px-4 py-2 text-sm rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 text-white shadow hover:scale-105 transition">
                                    Prev
                                    </a>
                                @endif

                                {{-- Nomor Halaman --}}
                                @foreach ($perjalanan->getUrlRange(1, $perjalanan->lastPage()) as $page => $url)
                                    @if ($page == $perjalanan->currentPage())
                                        <span class="px-4 py-2 text-sm font-bold rounded-full bg-gradient-to-r from-green-500 to-emerald-600 text-white shadow">
                                            {{ $page }}
                                        </span>
                                    @else
                                        <a href="{{ $url }}" 
                                        class="px-4 py-2 text-sm rounded-full bg-white border border-gray-200 text-gray-600 hover:bg-blue-50 hover:text-blue-600 transition">
                                            {{ $page }}
                                        </a>
                                    @endif
                                @endforeach

                                {{-- Tombol Next --}}
                                @if ($perjalanan->hasMorePages())
                                    <a href="{{ $perjalanan->nextPageUrl() }}" 
                                    class="px-4 py-2 text-sm rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 text-white shadow hover:scale-105 transition">
                                    Next
                                    </a>
                                @else
                                    <span class="px-4 py-2 text-sm rounded-full bg-gray-100 text-gray-400 cursor-not-allowed">Next</span>
                                @endif

                            </nav>
                        </div>
                    @endif
                    @endif
                </div>

                <!-- Quick Actions -->
                <div class="mt-8 text-center">
                    <div class="inline-flex items-center space-x-4">
                        <a href="{{ route('dashboard') }}" class="group inline-flex items-center px-6 py-3 bg-gray-100 rounded-xl font-bold text-gray-700 hover:scale-105 hover:bg-gray-200 transition-all duration-300 bright-shadow">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            <span>Kembali ke Dashboard</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>