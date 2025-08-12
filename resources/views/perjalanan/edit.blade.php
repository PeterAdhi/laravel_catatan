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
                        Edit Catatan Perjalanan
                    </span>
                </h2>
                <p class="text-center text-gray-400 mt-2 text-lg">Perbarui detail perjalanan Anda</p>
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
        
        .input-glass {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }
        
        .input-glass:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(129, 140, 248, 0.5);
            box-shadow: 0 0 0 3px rgba(129, 140, 248, 0.1);
        }
        
        .input-glass::placeholder {
            color: rgba(255, 255, 255, 0.6);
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

        .edit-badge {
            background: linear-gradient(135deg, rgba(251, 191, 36, 0.2), rgba(245, 158, 11, 0.2));
            border: 1px solid rgba(251, 191, 36, 0.3);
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
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <!-- Breadcrumb Navigation -->
                <div class="flex items-center space-x-2 text-sm text-gray-400 mb-8">
                    <a href="{{ route('dashboard') }}" class="hover:text-white transition-colors">Dashboard</a>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <a href="{{ route('perjalanan.index') }}" class="hover:text-white transition-colors">Riwayat Catatan</a>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <span class="text-white">Edit Catatan</span>
                </div>

                <!-- Current Journey Info -->
                <div class="edit-badge rounded-2xl p-6 mb-8">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white">Mengedit: {{ $perjalanan->lokasi }}</h3>
                            <p class="text-amber-200 text-sm">{{ \Carbon\Carbon::parse($perjalanan->tanggal)->format('d F Y') }} • {{ $perjalanan->jam }} • {{ $perjalanan->suhu }}°C</p>
                        </div>
                    </div>
                </div>

                

                <!-- Form Container -->
                <div class="glass-effect rounded-2xl p-8 md:p-12 hover-lift">
                    <form action="{{ route('perjalanan.update', $perjalanan) }}" method="POST" class="space-y-8">
                        @csrf
                        @method('PUT')
                        
                        <!-- Form Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Tanggal Field -->
                            <div class="group">
                                <label for="tanggal" class="flex items-center space-x-2 text-lg font-semibold text-white mb-4">
                                    <div class="w-8 h-8 bg-gradient-to-br from-blue-400 to-blue-600 rounded-lg flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <span>Tanggal Perjalanan</span>
                                </label>
                                <input type="date" 
                                       name="tanggal" 
                                       id="tanggal" 
                                       value="{{ $perjalanan->tanggal }}"
                                       class="w-full px-6 py-4 rounded-xl input-glass focus:outline-none transition-all duration-300 text-white" 
                                       required>
                                <p class="text-gray-400 text-sm mt-2">Ubah tanggal perjalanan jika perlu</p>
                            </div>

                            <!-- Jam Field -->
                            <div class="group">
                                <label for="jam" class="flex items-center space-x-2 text-lg font-semibold text-white mb-4">
                                    <div class="w-8 h-8 bg-gradient-to-br from-purple-400 to-purple-600 rounded-lg flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <span>Waktu</span>
                                </label>
                                <input type="time" 
                                       name="jam" 
                                       id="jam" 
                                       value="{{ $perjalanan->jam }}"
                                       class="w-full px-6 py-4 rounded-xl input-glass focus:outline-none transition-all duration-300 text-white" 
                                       required>
                                <p class="text-gray-400 text-sm mt-2">Sesuaikan waktu perjalanan</p>
                            </div>
                        </div>

                        <!-- Lokasi Field -->
                        <div class="group">
                            <label for="lokasi" class="flex items-center space-x-2 text-lg font-semibold text-white mb-4">
                                <div class="w-8 h-8 bg-gradient-to-br from-pink-400 to-pink-600 rounded-lg flex items-center justify-center">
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
                                   value="{{ $perjalanan->lokasi }}"
                                   placeholder="Masukkan nama lokasi atau tempat..." 
                                   class="w-full px-6 py-4 rounded-xl input-glass focus:outline-none transition-all duration-300 text-white" 
                                   required>
                            <p class="text-gray-400 text-sm mt-2">Perbaharui nama lokasi atau tempat tujuan</p>
                        </div>

                        <!-- Suhu Field -->
                        <div class="group">
                            <label for="suhu" class="flex items-center space-x-2 text-lg font-semibold text-white mb-4">
                                <div class="w-8 h-8 bg-gradient-to-br from-orange-400 to-red-600 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2-2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                </div>
                                <span>Suhu Udara</span>
                            </label>
                            <div class="relative">
                                <input type="number" 
                                       step="0.1" 
                                       name="suhu" 
                                       id="suhu" 
                                       value="{{ $perjalanan->suhu }}"
                                       placeholder="25.0" 
                                       class="w-full px-6 py-4 pr-12 rounded-xl input-glass focus:outline-none transition-all duration-300 text-white" 
                                       required>
                                <span class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 font-medium">°C</span>
                            </div>
                            <p class="text-gray-400 text-sm mt-2">Update suhu udara saat perjalanan</p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4 pt-8">
                            <button type="submit" 
                                    class="group flex-1 relative px-8 py-4 bg-gradient-to-r from-amber-500 via-orange-500 to-red-500 rounded-xl font-bold text-white text-lg shadow-2xl hover:shadow-orange-500/25 transition-all duration-300 transform hover:scale-[1.02]">
                                <span class="relative z-10 flex items-center justify-center space-x-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    <span>Perbarui Catatan</span>
                                </span>
                                <div class="absolute inset-0 bg-gradient-to-r from-amber-600 via-orange-600 to-red-600 rounded-xl blur opacity-0 group-hover:opacity-50 transition-opacity duration-300"></div>
                            </button>
                            
                            <a href="{{ route('perjalanan.index') }}" 
                               class="group flex-1 sm:flex-initial px-8 py-4 glass-effect rounded-xl font-bold text-white text-lg border border-white/20 hover:scale-[1.02] transition-all duration-300 text-center">
                                <span class="flex items-center justify-center space-x-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    <span>Batal</span>
                                </span>
                            </a>
                        </div>
                    </form>

                    <!-- Edit History Section -->
                    <div class="mt-12 pt-8 border-t border-white/10">
                        <h4 class="text-lg font-bold text-white mb-4 flex items-center space-x-2">
                            <div class="w-6 h-6 bg-gradient-to-br from-blue-400 to-indigo-500 rounded-lg flex items-center justify-center">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <span>Informasi Edit</span>
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex items-center space-x-2 text-gray-300">
                                <div class="w-2 h-2 bg-blue-400 rounded-full"></div>
                                <span class="text-sm">Terakhir diubah: {{ $perjalanan->updated_at ? $perjalanan->updated_at->diffForHumans() : 'Belum pernah' }}</span>
                            </div>
                            <div class="flex items-center space-x-2 text-gray-300">
                                <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                                <span class="text-sm">Dibuat: {{ $perjalanan->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        <div class="mt-4 p-4 bg-slate-800/30 rounded-lg">
                            <p class="text-gray-400 text-sm">💡 <strong>Tips:</strong> Pastikan informasi yang Anda masukkan akurat untuk menjaga kualitas catatan perjalanan Anda.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>