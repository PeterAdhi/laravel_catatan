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
                        Edit Pengguna
                    </span>
                </h2>
                <p class="text-center text-gray-400 mt-2 text-lg">Kelola informasi pengguna sistem</p>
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
        
        .select-glass {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }
        
        .select-glass:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(129, 140, 248, 0.5);
            box-shadow: 0 0 0 3px rgba(129, 140, 248, 0.1);
        }
        
        .select-glass option {
            background: rgba(30, 41, 59, 0.95);
            color: white;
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

        .edit-badge {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.2), rgba(147, 51, 234, 0.2));
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .admin-badge {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.2), rgba(245, 101, 101, 0.2));
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .user-badge {
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.2), rgba(59, 130, 246, 0.2));
            border: 1px solid rgba(34, 197, 94, 0.3);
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
                    <a href="{{ route('admin.users.index') }}" class="hover:text-white transition-colors">Kelola Pengguna</a>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <span class="text-white">Edit Pengguna</span>
                </div>

                <!-- Current User Info -->
                <div class="edit-badge rounded-2xl p-6 mb-8">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-purple-500 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-white">Mengedit: {{ $user->name }}</h3>
                            <div class="flex items-center space-x-3 mt-1">
                                <span class="text-blue-200 text-sm">{{ $user->email }}</span>
                                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $user->role === 'admin' ? 'bg-red-500/20 text-red-200 border border-red-500/30' : 'bg-green-500/20 text-green-200 border border-green-500/30' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Container -->
                <div class="glass-effect rounded-2xl p-8 md:p-12 hover-lift">
                    <form method="POST" action="{{ route('admin.users.update', $user->id) }}" class="space-y-8">
                        @csrf
                        @method('PUT')
                        
                        <!-- Form Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Nama Field -->
                            <div class="group">
                                <label for="name" class="flex items-center space-x-2 text-lg font-semibold text-white mb-4">
                                    <div class="w-8 h-8 bg-gradient-to-br from-blue-400 to-blue-600 rounded-lg flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                    <span>Nama Lengkap</span>
                                </label>
                                <input type="text" 
                                       name="name" 
                                       id="name" 
                                       value="{{ old('name', $user->name) }}"
                                       placeholder="Masukkan nama lengkap..." 
                                       class="w-full px-6 py-4 rounded-xl input-glass focus:outline-none transition-all duration-300 text-white" 
                                       required>
                                <p class="text-gray-400 text-sm mt-2">Ubah nama lengkap pengguna</p>
                            </div>

                            <!-- Role Field -->
                            <div class="group">
                                <label for="role" class="flex items-center space-x-2 text-lg font-semibold text-white mb-4">
                                    <div class="w-8 h-8 bg-gradient-to-br from-purple-400 to-purple-600 rounded-lg flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                        </svg>
                                    </div>
                                    <span>Role Pengguna</span>
                                </label>
                                <select name="role" 
                                        id="role" 
                                        class="w-full px-6 py-4 rounded-xl select-glass focus:outline-none transition-all duration-300 text-white" 
                                        required>
                                    <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User - Pengguna Biasa</option>
                                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin - Administrator</option>
                                </select>
                                <p class="text-gray-400 text-sm mt-2">Pilih level akses pengguna</p>
                            </div>
                        </div>

                        <!-- Email Field -->
                        <div class="group">
                            <label for="email" class="flex items-center space-x-2 text-lg font-semibold text-white mb-4">
                                <div class="w-8 h-8 bg-gradient-to-br from-pink-400 to-pink-600 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                                    </svg>
                                </div>
                                <span>Alamat Email</span>
                            </label>
                            <input type="email" 
                                   name="email" 
                                   id="email" 
                                   value="{{ old('email', $user->email) }}"
                                   placeholder="user@example.com" 
                                   class="w-full px-6 py-4 rounded-xl input-glass focus:outline-none transition-all duration-300 text-white" 
                                   required>
                            <p class="text-gray-400 text-sm mt-2">Perbarui alamat email pengguna</p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4 pt-8">
                            <button type="submit" 
                                    class="group flex-1 relative px-8 py-4 bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500 rounded-xl font-bold text-white text-lg shadow-2xl hover:shadow-blue-500/25 transition-all duration-300 transform hover:scale-[1.02]">
                                <span class="relative z-10 flex items-center justify-center space-x-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span>Simpan Perubahan</span>
                                </span>
                                <div class="absolute inset-0 bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-xl blur opacity-0 group-hover:opacity-50 transition-opacity duration-300"></div>
                            </button>
                            
                            <a href="{{ route('admin.users.index') }}" 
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

                    <!-- User Info Section -->
                    <div class="mt-12 pt-8 border-t border-white/10">
                        <h4 class="text-lg font-bold text-white mb-4 flex items-center space-x-2">
                            <div class="w-6 h-6 bg-gradient-to-br from-blue-400 to-indigo-500 rounded-lg flex items-center justify-center">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <span>Informasi Pengguna</span>
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="flex items-center space-x-2 text-gray-300">
                                <div class="w-2 h-2 bg-blue-400 rounded-full"></div>
                                <span class="text-sm">Terakhir diubah: {{ $user->updated_at ? $user->updated_at->diffForHumans() : 'Belum pernah' }}</span>
                            </div>
                            <div class="flex items-center space-x-2 text-gray-300">
                                <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                                <span class="text-sm">Terdaftar: {{ $user->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="flex items-center space-x-2 text-gray-300">
                                <div class="w-2 h-2 {{ $user->email_verified_at ? 'bg-green-400' : 'bg-red-400' }} rounded-full"></div>
                                <span class="text-sm">Email: {{ $user->email_verified_at ? 'Terverifikasi' : 'Belum Terverifikasi' }}</span>
                            </div>
                        </div>
                        <div class="mt-4 p-4 bg-slate-800/30 rounded-lg">
                            <p class="text-gray-400 text-sm">⚠️ <strong>Peringatan:</strong> Perubahan role akan mempengaruhi hak akses pengguna dalam sistem. Pastikan untuk memberitahu pengguna tentang perubahan ini.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>