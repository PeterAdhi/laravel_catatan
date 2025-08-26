<x-app-layout>
    <!-- Custom Styles -->
    <style>
        .ultra-bright-card {
            background: linear-gradient(145deg, #ffffff, #f8fafc);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .input-bright {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(0, 0, 0, 0.1);
            color: #374151;
        }
        
        .input-bright:focus {
            background: rgba(255, 255, 255, 1);
            border-color: rgba(59, 130, 246, 0.5);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .input-bright::placeholder {
            color: rgba(107, 114, 128, 0.7);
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
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        }

        .bright-shadow {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }
        
        .bright-shadow:hover {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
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
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <!-- Breadcrumb Navigation -->
                <div class="flex items-center space-x-2 text-sm text-gray-500 mb-8">
                    <a href="{{ route('dashboard') }}" class="hover:text-gray-700 transition-colors">Dashboard</a>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <span class="text-gray-700 font-medium">Tambah Catatan</span>
                </div>

                <!-- Welcome Section -->
                <div class="text-center mb-12">
                    <div class="inline-flex items-center space-x-2 bg-white rounded-full px-6 py-3 mb-6 bright-shadow">
                        <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                        <span class="text-sm font-medium text-gray-600">Buat Catatan Baru</span>
                    </div>
                </div>

                <!-- Form Container -->
                <div class="ultra-bright-card rounded-2xl p-8 md:p-12 hover-lift bright-shadow">
                    <form action="{{ route('perjalanan.store') }}" method="POST" class="space-y-8">
                        @csrf
                        
                        <!-- Form Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Tanggal Field -->
                            <div class="group">
                                <label for="tanggal" class="flex items-center space-x-2 text-lg font-semibold text-gray-700 mb-4">
                                    <div class="w-8 h-8 bg-gradient-to-br from-blue-300 to-blue-400 rounded-lg flex items-center justify-center text-white shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <span>Tanggal Perjalanan</span>
                                </label>
                                <input type="date" 
                                       name="tanggal" 
                                       id="tanggal" 
                                       class="w-full px-6 py-4 rounded-xl input-bright focus:outline-none transition-all duration-300" 
                                       required>
                                <p class="text-gray-500 text-sm mt-2">Pilih tanggal perjalanan Anda</p>
                            </div>

                            <!-- Jam Field -->
                            <div class="group">
                                <label for="jam" class="flex items-center space-x-2 text-lg font-semibold text-gray-700 mb-4">
                                    <div class="w-8 h-8 bg-gradient-to-br from-purple-300 to-purple-400 rounded-lg flex items-center justify-center text-white shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <span>Waktu</span>
                                </label>
                                <input type="time" 
                                       name="jam" 
                                       id="jam" 
                                       class="w-full px-6 py-4 rounded-xl input-bright focus:outline-none transition-all duration-300" 
                                       required>
                                <p class="text-gray-500 text-sm mt-2">Waktu dimulainya perjalanan</p>
                            </div>
                        </div>

                        <!-- Lokasi Field -->
                        <div class="group">
                            <label for="lokasi" class="flex items-center space-x-2 text-lg font-semibold text-gray-700 mb-4">
                                <div class="w-8 h-8 bg-gradient-to-br from-pink-300 to-pink-400 rounded-lg flex items-center justify-center text-white shadow-sm">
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
                                   placeholder="Masukkan nama lokasi atau tempat..." 
                                   class="w-full px-6 py-4 rounded-xl input-bright focus:outline-none transition-all duration-300" 
                                   required>
                            <p class="text-gray-500 text-sm mt-2">Nama tempat atau lokasi tujuan Anda</p>
                        </div>

                        <!-- Suhu Field -->
                        <div class="group">
                            <label for="suhu" class="flex items-center space-x-2 text-lg font-semibold text-gray-700 mb-4">
                                <div class="w-8 h-8 bg-gradient-to-br from-orange-300 to-red-400 rounded-lg flex items-center justify-center text-white shadow-sm">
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
                                       placeholder="25.0" 
                                       class="w-full px-6 py-4 pr-12 rounded-xl input-bright focus:outline-none transition-all duration-300" 
                                       required>
                                <span class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500 font-medium">°C</span>
                            </div>
                            <p class="text-gray-500 text-sm mt-2">Suhu udara saat perjalanan dalam Celsius</p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4 pt-8">
                            <button type="submit" 
                                    class="group flex-1 relative px-8 py-4 bg-gradient-to-r from-blue-400 to-purple-400 rounded-xl font-bold text-white text-lg shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-[1.02]">
                                <span class="relative z-10 flex items-center justify-center space-x-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span>Simpan Catatan</span>
                                </span>
                                <div class="absolute inset-0 bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl blur opacity-0 group-hover:opacity-30 transition-opacity duration-300"></div>
                            </button>
                            
                            <a href="{{ route('dashboard') }}" 
                               class="group flex-1 sm:flex-initial px-8 py-4 bg-gray-100 rounded-xl font-bold text-gray-700 text-lg border border-gray-200 hover:scale-[1.02] hover:bg-gray-200 transition-all duration-300 text-center bright-shadow">
                                <span class="flex items-center justify-center space-x-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                    </svg>
                                    <span>Kembali</span>
                                </span>
                            </a>
                        </div>
                    </form>

                    <!-- Tips Section -->
                    <div class="mt-12 pt-8 border-t border-gray-200">
                        <h4 class="text-lg font-bold text-gray-700 mb-4 flex items-center space-x-2">
                            <div class="w-6 h-6 bg-gradient-to-br from-yellow-300 to-orange-400 rounded-lg flex items-center justify-center text-white shadow-sm">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <span>Tips untuk Catatan yang Baik</span>
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="flex items-center space-x-2 text-gray-600">
                                <div class="w-2 h-2 bg-blue-400 rounded-full"></div>
                                <span class="text-sm">Gunakan nama lokasi yang spesifik</span>
                            </div>
                            <div class="flex items-center space-x-2 text-gray-600">
                                <div class="w-2 h-2 bg-purple-400 rounded-full"></div>
                                <span class="text-sm">Catat waktu dengan akurat</span>
                            </div>
                            <div class="flex items-center space-x-2 text-gray-600">
                                <div class="w-2 h-2 bg-pink-400 rounded-full"></div>
                                <span class="text-sm">Suhu membantu mengingat cuaca</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>