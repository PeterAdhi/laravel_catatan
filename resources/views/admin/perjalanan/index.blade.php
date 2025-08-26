<x-app-layout>
    <!-- Custom Styles -->
    <style>
        .glass-effect {
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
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
            transform: translateY(-2px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .table-container {
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .success-alert {
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.1), rgba(34, 197, 94, 0.05));
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-animation {
            animation: slideInDown 0.3s ease-out;
        }

        .card-shadow {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .card-shadow:hover {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
    </style>

    <div class="min-h-screen bg-white text-gray-800">
        <!-- Background Elements -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none">
            <div class="absolute inset-0" style="background-image: radial-gradient(rgba(59, 130, 246, 0.05) 1px, transparent 1px); background-size: 50px 50px;"></div>
        </div>

        <div class="relative z-10 py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Breadcrumb Navigation -->
                <div class="flex items-center space-x-2 text-sm text-gray-600 mb-8">
                    <a href="{{ route('dashboard') }}" class="hover:text-gray-800 transition-colors">Dashboard</a>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <span class="text-gray-800 font-medium">Kelola Catatan Perjalanan</span>
                </div>

                {{-- Success Notification --}}
                @if(session('success'))
                    <div class="success-alert rounded-xl p-4 mb-8 alert-animation">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center text-white">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-green-800 font-semibold">Berhasil!</h4>
                                <p class="text-green-700 text-sm">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Stats Header -->
                <div class="glass-effect rounded-2xl p-6 mb-8 card-shadow">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-800">Daftar Catatan Perjalanan</h3>
                                <p class="text-blue-600 text-sm">Total {{ $perjalanan->count() }} catatan tersimpan</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="flex items-center space-x-2 bg-green-50 border border-green-200 rounded-full px-4 py-2">
                                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                                <span class="text-sm font-medium text-green-700">Live Data</span>
                            </div>
                            <!-- Tombol Export PDF -->
                            <a href="{{ route('admin.perjalanan.export.pdf') }}" 
                               class="px-4 py-2 bg-gradient-to-r from-red-500 to-pink-600 rounded-lg font-medium text-white text-sm shadow-lg hover:shadow-red-500/25 transition-all duration-300 transform hover:scale-105">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <span>Export PDF</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Table Container -->
                <div class="table-container rounded-2xl p-8 hover-lift">
                    @if($perjalanan->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left">
                                <thead>
                                    <tr class="border-b border-gray-200">
                                        <th class="px-6 py-4 text-gray-700 font-semibold">
                                            <div class="flex items-center space-x-2">
                                                <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                                                <span>No</span>
                                            </div>
                                        </th>
                                        <th class="px-6 py-4 text-gray-700 font-semibold">
                                            <div class="flex items-center space-x-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                </svg>
                                                <span>Nama User</span>
                                            </div>
                                        </th>
                                        <th class="px-6 py-4 text-gray-700 font-semibold">
                                            <div class="flex items-center space-x-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                                <span>Tanggal</span>
                                            </div>
                                        </th>
                                        <th class="px-6 py-4 text-gray-700 font-semibold">
                                            <div class="flex items-center space-x-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                <span>Jam</span>
                                            </div>
                                        </th>
                                        <th class="px-6 py-4 text-gray-700 font-semibold">
                                            <div class="flex items-center space-x-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                </svg>
                                                <span>Lokasi</span>
                                            </div>
                                        </th>
                                        <th class="px-6 py-4 text-gray-700 font-semibold text-center">
                                            <div class="flex items-center justify-center space-x-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                </svg>
                                                <span>Aksi</span>
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($perjalanan as $index => $item)
                                        <tr class="group hover:bg-gray-50 transition-all duration-300">
                                            <td class="px-6 py-4 text-gray-700 font-medium">
                                                <div class="w-8 h-8 bg-gradient-to-br from-gray-100 to-gray-200 border border-gray-300 rounded-lg flex items-center justify-center text-sm font-bold text-gray-700">
                                                    {{ $perjalanan->firstItem() + $index }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center space-x-3">
                                                    <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-sm shadow-md">
                                                        {{ strtoupper(substr($item->user->name ?? 'N', 0, 2)) }}
                                                    </div>
                                                    <div>
                                                        <div class="text-gray-800 font-semibold">{{ $item->user->name ?? 'User tidak ditemukan' }}</div>
                                                        <div class="text-gray-500 text-xs">{{ $item->user->email ?? '-' }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center space-x-2">
                                                    <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                                                    <span class="text-gray-700">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center space-x-2">
                                                    <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                                                    <span class="text-gray-700">{{ $item->jam }}</span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center space-x-2">
                                                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                                    <span class="text-gray-700">{{ $item->lokasi }}</span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex justify-center gap-3">
                                                    <a href="{{ route('admin.perjalanan.edit', $item->id) }}" 
                                                       class="group/btn relative px-4 py-2 bg-gradient-to-r from-yellow-500 to-orange-600 rounded-lg font-medium text-white text-sm shadow-lg hover:shadow-yellow-500/25 transition-all duration-300 transform hover:scale-105">
                                                        <span class="relative z-10 flex items-center space-x-1">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                            </svg>
                                                            <span>Edit</span>
                                                        </span>
                                                    </a>
                                                    <form action="{{ route('admin.perjalanan.destroy', $item->id) }}" method="POST" 
                                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="group/btn relative px-4 py-2 bg-gradient-to-r from-red-500 to-red-600 rounded-lg font-medium text-white text-sm shadow-lg hover:shadow-red-500/25 transition-all duration-300 transform hover:scale-105">
                                                            <span class="relative z-10 flex items-center space-x-1">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                                </svg>
                                                                <span>Hapus</span>
                                                            </span>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    @if ($perjalanan->hasPages())
    <div class="mt-8 flex justify-center">
        <nav class="inline-flex space-x-2" aria-label="Pagination">
            
            {{-- Tombol Previous --}}
            @if ($perjalanan->onFirstPage())
                <span class="px-3 py-2 text-sm rounded-lg bg-gray-100 text-gray-400 cursor-not-allowed">Prev</span>
            @else
                <a href="{{ $perjalanan->previousPageUrl() }}" 
                   class="px-3 py-2 text-sm rounded-lg bg-gradient-to-r from-blue-500 to-indigo-600 text-white shadow hover:scale-105 transition">
                   Prev
                </a>
            @endif

            {{-- Nomor Halaman --}}
            @foreach ($perjalanan->getUrlRange(1, $perjalanan->lastPage()) as $page => $url)
                @if ($page == $perjalanan->currentPage())
                    <span class="px-4 py-2 text-sm font-bold rounded-lg bg-gradient-to-r from-green-500 to-emerald-600 text-white shadow">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}" 
                       class="px-4 py-2 text-sm rounded-lg bg-white border border-gray-200 text-gray-600 hover:bg-blue-50 hover:text-blue-600 transition">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            {{-- Tombol Next --}}
            @if ($perjalanan->hasMorePages())
                <a href="{{ $perjalanan->nextPageUrl() }}" 
                   class="px-3 py-2 text-sm rounded-lg bg-gradient-to-r from-blue-500 to-indigo-600 text-white shadow hover:scale-105 transition">
                   Next
                </a>
            @else
                <span class="px-3 py-2 text-sm rounded-lg bg-gray-100 text-gray-400 cursor-not-allowed">Next</span>
            @endif

        </nav>
    </div>
@endif

    @else
        <!-- Empty State -->
        <div class="text-center py-16">
            <div class="flex flex-col items-center space-y-4">
                <div class="w-24 h-24 bg-gradient-to-br from-gray-100 to-gray-200 border border-gray-300 rounded-full flex items-center justify-center">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div>
                    <h4 class="text-xl font-bold text-gray-600 mb-2">Belum Ada Catatan</h4>
                    <p class="text-gray-500 text-sm">Belum ada data catatan perjalanan dalam sistem.</p>
                </div>
            </div>
        </div>
    @endif
</div>
            </div>
        </div>
    </div>
</x-app-layout>