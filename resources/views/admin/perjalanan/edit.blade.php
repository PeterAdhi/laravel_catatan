<x-app-layout>  

    <!-- Custom Styles -->
    <style>
        .glass-effect {
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .input-glass {
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.1);
            color: #374151;
        }
        
        .input-glass:focus {
            background: #ffffff;
            border-color: rgba(59, 130, 246, 0.5);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .input-glass::placeholder {
            color: rgba(107, 114, 128, 0.7);
        }
        
        .text-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hover-lift {
            transition: all 0.3s ease;
        }
        
        .hover-lift:hover {
            transform: translateY(-2px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        /* Chrome, Safari, Edge, Opera */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }

        .admin-badge {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.1));
            border: 1px solid rgba(239, 68, 68, 0.2);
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
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <!-- Breadcrumb Navigation -->
                <div class="flex items-center space-x-2 text-sm text-gray-600 mb-8">
                    <a href="{{ route('dashboard') }}" class="hover:text-gray-800 transition-colors">Dashboard</a>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <a href="{{ route('admin.perjalanan.index') }}" class="hover:text-gray-800 transition-colors">Kelola Catatan</a>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <span class="text-gray-800 font-medium">Edit Catatan (Admin)</span>
                </div>

                <!-- Admin Edit Info -->
                <div class="admin-badge rounded-2xl p-6 mb-8 card-shadow">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center text-white shadow-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.031 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">Mode Admin: {{ $perjalanan->lokasi }}</h3>
                            <p class="text-red-700 text-sm">
                                Pemilik: <span class="font-semibold">{{ $perjalanan->user->name }}</span> • 
                                {{ \Carbon\Carbon::parse($perjalanan->tanggal)->format('d F Y') }} • 
                                {{ $perjalanan->jam }} • 
                                {{ $perjalanan->suhu }}°C
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Form Container -->
                <div class="glass-effect rounded-2xl p-8 md:p-12 hover-lift">
                    <form action="{{ route('admin.perjalanan.update', $perjalanan->id) }}" method="POST" class="space-y-8">
                        @csrf
                        @method('PUT')
                        
                        <!-- Owner Info -->
                        <div class="bg-gray-50 border border-gray-200 rounded-xl p-6 mb-8">
                            <h4 class="text-lg font-bold text-gray-800 mb-2 flex items-center space-x-2">
                                <div class="w-6 h-6 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-lg flex items-center justify-center text-white">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span>Informasi Pemilik</span>
                            </h4>
                            <p class="text-gray-700">Catatan perjalanan ini dimiliki oleh: <span class="font-semibold text-emerald-600">{{ $perjalanan->user->name }}</span></p>
                            <p class="text-gray-600 text-sm mt-1">Sebagai admin, Anda dapat mengedit semua field dalam catatan ini.</p>
                        </div>
                        
                        <!-- Form Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Tanggal Field -->
                            <div class="group">
                                <label for="tanggal" class="flex items-center space-x-2 text-lg font-semibold text-gray-800 mb-4">
                                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center text-white shadow-md">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <span>Tanggal Perjalanan</span>
                                </label>
                                <input type="date" 
                                       name="tanggal" 
                                       id="tanggal" 
                                       value="{{ old('tanggal', $perjalanan->tanggal) }}"
                                       class="w-full px-6 py-4 rounded-xl input-glass focus:outline-none transition-all duration-300" 
                                       required>
                                <p class="text-gray-600 text-sm mt-2">Ubah tanggal perjalanan jika perlu</p>
                            </div>

                            <!-- Jam Field -->
                            <div class="group">
                                <label for="jam" class="flex items-center space-x-2 text-lg font-semibold text-gray-800 mb-4">
                                    <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg flex items-center justify-center text-white shadow-md">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <span>Waktu</span>
                                </label>
                                <input type="time" 
                                       name="jam" 
                                       id="jam" 
                                       value="{{ old('jam', $perjalanan->jam) }}"
                                       class="w-full px-6 py-4 rounded-xl input-glass focus:outline-none transition-all duration-300" 
                                       required>
                                <p class="text-gray-600 text-sm mt-2">Sesuaikan waktu perjalanan</p>
                            </div>
                        </div>

                        <!-- Lokasi Field -->
                        <div class="group">
                            <label for="lokasi" class="flex items-center space-x-2 text-lg font-semibold text-gray-800 mb-4">
                                <div class="w-8 h-8 bg-gradient-to-br from-pink-500 to-pink-600 rounded-lg flex items-center justify-center text-white shadow-md">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <span>Lokasi Perjalanan</span>
                            </label>
                            <input type="text" 
                                   name="lokasi" 
                                   id="lokasi" 
                                   value="{{ old('lokasi', $perjalanan->lokasi) }}"
                                   placeholder="Masukkan nama lokasi atau tempat..." 
                                   class="w-full px-6 py-4 rounded-xl input-glass focus:outline-none transition-all duration-300" 
                                   required>
                            <p class="text-gray-600 text-sm mt-2">Perbaharui nama lokasi atau tempat tujuan</p>
                        </div>

                        <!-- Suhu Field -->
                        <div class="group">
                            <label for="suhu" class="flex items-center space-x-2 text-lg font-semibold text-gray-800 mb-4">
                                <div class="w-8 h-8 bg-gradient-to-br from-orange-500 to-red-600 rounded-lg flex items-center justify-center text-white shadow-md">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                </div>
                                <span>Suhu Udara</span>
                            </label>
                            <div class="relative">
                                <input type="number" 
                                       step="0.1" 
                                       name="suhu" 
                                       id="suhu" 
                                       value="{{ old('suhu', $perjalanan->suhu) }}"
                                       placeholder="25.0" 
                                       class="w-full px-6 py-4 pr-12 rounded-xl input-glass focus:outline-none transition-all duration-300" 
                                       required>
                                <span class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500 font-medium">°C</span>
                            </div>
                            <p class="text-gray-600 text-sm mt-2">Update suhu udara saat perjalanan</p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4 pt-8">
                            <button type="submit" 
                                    class="group flex-1 relative px-8 py-4 bg-gradient-to-r from-red-500 via-orange-500 to-yellow-500 rounded-xl font-bold text-white text-lg shadow-2xl hover:shadow-red-500/25 transition-all duration-300 transform hover:scale-[1.02]">
                                <span class="relative z-10 flex items-center justify-center space-x-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.031 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                    </svg>
                                    <span>Simpan Perubahan (Admin)</span>
                                </span>
                                <div class="absolute inset-0 bg-gradient-to-r from-red-600 via-orange-600 to-yellow-600 rounded-xl blur opacity-0 group-hover:opacity-50 transition-opacity duration-300"></div>
                            </button>
                            
                            <a href="{{ route('admin.perjalanan.index') }}" 
                               class="group flex-1 sm:flex-initial px-8 py-4 bg-white border border-gray-300 rounded-xl font-bold text-gray-700 text-lg hover:bg-gray-50 hover:scale-[1.02] transition-all duration-300 text-center">
                                <span class="flex items-center justify-center space-x-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    <span>Batal</span>
                                </span>
                            </a>
                        </div>
                    </form>

                    <!-- Admin Edit History Section -->
                    <div class="mt-12 pt-8 border-t border-gray-200">
                        <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center space-x-2">
                            <div class="w-6 h-6 bg-gradient-to-br from-red-500 to-red-600 rounded-lg flex items-center justify-center text-white">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <span>Informasi Admin</span>
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex items-center space-x-2 text-gray-700">
                                <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                                <span class="text-sm">Terakhir diubah: {{ $perjalanan->updated_at ? $perjalanan->updated_at->diffForHumans() : 'Belum pernah' }}</span>
                            </div>
                            <div class="flex items-center space-x-2 text-gray-700">
                                <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                <span class="text-sm">Dibuat: {{ $perjalanan->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        <div class="mt-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                            <p class="text-red-800 text-sm">
                                <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                <strong>Peringatan Admin:</strong> Perubahan yang Anda lakukan akan tercatat dalam log sistem dan dapat dilihat oleh pemilik catatan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>