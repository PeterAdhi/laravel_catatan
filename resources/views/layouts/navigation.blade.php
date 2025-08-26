<nav class="bg-white text-gray-700 w-64 p-6 min-h-screen border-r border-gray-200 flex flex-col relative overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-10 -left-10 w-40 h-40 bg-blue-100 rounded-full mix-blend-multiply filter blur-xl opacity-30"></div>
        <div class="absolute top-1/2 -right-10 w-32 h-32 bg-purple-100 rounded-full mix-blend-multiply filter blur-xl opacity-30"></div>
        <div class="absolute -bottom-10 left-1/2 w-36 h-36 bg-pink-100 rounded-full mix-blend-multiply filter blur-xl opacity-30"></div>
        <div class="absolute inset-0" style="background-image: radial-gradient(rgba(0, 0, 0, 0.02) 1px, transparent 1px); background-size: 30px 30px;"></div>
    </div>

    <!-- Custom Styles -->
    <style>
        .sidebar-glass {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .nav-link {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.05), transparent);
            transition: left 0.5s;
        }
        
        .nav-link:hover::before {
            left: 100%;
        }
        
        .nav-link.active {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(147, 51, 234, 0.1));
            border-color: rgba(59, 130, 246, 0.2);
        }
        
        .nav-link.active::after {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 3px;
            height: 100%;
            background: linear-gradient(to bottom, #3b82f6, #8b5cf6, #ec4899);
        }

        .text-gradient {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 50%, #ec4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 10px rgba(59, 130, 246, 0.1); }
            50% { box-shadow: 0 0 20px rgba(59, 130, 246, 0.2), 0 0 30px rgba(147, 51, 234, 0.1); }
        }

        .logo-glow {
            animation: pulse-glow 3s ease-in-out infinite;
        }

        .bright-shadow {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .bright-shadow:hover {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
    </style>

    <!-- Logo Section -->
    <div class="relative z-10 flex items-center space-x-3 mb-12">
        <div class="w-12 h-12 bg-gradient-to-br from-blue-300 to-purple-400 rounded-xl flex items-center justify-center logo-glow text-white">
            <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <div>
            <span class="text-xl font-black text-gradient">{{ config('app.name', 'Catatan') }}</span>
            <p class="text-xs text-gray-400 mt-1">Pencatatan Tour</p>
        </div>
    </div>

    <!-- User Info -->
<div class="relative z-10 bg-gray-50 rounded-2xl p-4 mb-8 bright-shadow">
    <div class="flex items-center space-x-3">
        <div class="w-10 h-10 bg-gradient-to-br from-green-300 to-blue-400 rounded-xl flex items-center justify-center text-white">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-sm font-semibold text-gray-700 truncate">
                {{ Auth::user()->name ?? 'User' }}
            </p>
            <p class="text-xs text-gray-500">
                @if(Auth::user() && Auth::user()->role === 'admin')
                    Admin Tour
                @else
                    Tour Guide
                @endif
            </p>
        </div>
    </div>
</div>


    <!-- Navigation Links -->
    <ul class="relative z-10 space-y-3 flex-1">
        <li>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }} flex items-center space-x-3 p-4 rounded-xl bg-gray-50 hover:bg-gray-100 hover:scale-[1.02] transition-all duration-300 group bright-shadow">
                <div class="w-8 h-8 bg-gradient-to-br from-blue-300 to-blue-400 rounded-lg flex items-center justify-center group-hover:rotate-12 transition-transform duration-300 text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                </div>
                <span class="font-medium text-gray-700">{{ __('Dashboard') }}</span>
                <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </a>
        </li>
        
        <li>
            <a href="{{ route('perjalanan.create') }}" class="nav-link {{ request()->routeIs('perjalanan.create') ? 'active' : '' }} flex items-center space-x-3 p-4 rounded-xl bg-gray-50 hover:bg-gray-100 hover:scale-[1.02] transition-all duration-300 group bright-shadow">
                <div class="w-8 h-8 bg-gradient-to-br from-green-300 to-emerald-400 rounded-lg flex items-center justify-center group-hover:rotate-12 transition-transform duration-300 text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </div>
                <span class="font-medium text-gray-700">{{ __('Tambah Catatan') }}</span>
                <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </a>
        </li>

        <li>
            <a href="{{ route('perjalanan.index') }}" class="nav-link {{ request()->routeIs('perjalanan.index') ? 'active' : '' }} flex items-center space-x-3 p-4 rounded-xl bg-gray-50 hover:bg-gray-100 hover:scale-[1.02] transition-all duration-300 group bright-shadow">
                <div class="w-8 h-8 bg-gradient-to-br from-purple-300 to-purple-400 rounded-lg flex items-center justify-center group-hover:rotate-12 transition-transform duration-300 text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2H5a2 2 0 00-2 2v2m7-8V5a2 2 0 012-2h2a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <span class="font-medium text-gray-700">{{ __('Riwayat Catatan') }}</span>
                <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </a>
        </li>

        {{-- Link Admin Panel (Hanya Tampil Jika Role Admin) --}}
        @if (Auth::user() && Auth::user()->role === 'admin')
            <li>
                <div class="my-4">
                    <div class="h-px bg-gradient-to-r from-transparent via-gray-300 to-transparent"></div>
                    <p class="text-xs text-gray-400 mt-3 mb-3 px-2 font-medium uppercase tracking-wider">Admin Tools</p>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} flex items-center space-x-3 p-4 rounded-xl bg-gray-50 hover:bg-gray-100 hover:scale-[1.02] transition-all duration-300 group bright-shadow">
                    <div class="w-8 h-8 bg-gradient-to-br from-orange-300 to-red-400 rounded-lg flex items-center justify-center group-hover:rotate-12 transition-transform duration-300 text-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.827 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.827 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.827-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.827-3.31 2.37-2.37.562.342 1.25.464 1.9.387z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <span class="font-medium text-gray-700">{{ __('Admin Panel') }}</span>
                    <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </a>
            </li>
        @endif

        <li>
            <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }} flex items-center space-x-3 p-4 rounded-xl bg-gray-50 hover:bg-gray-100 hover:scale-[1.02] transition-all duration-300 group bright-shadow">
                <div class="w-8 h-8 bg-gradient-to-br from-pink-300 to-rose-400 rounded-lg flex items-center justify-center group-hover:rotate-12 transition-transform duration-300 text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <span class="font-medium text-gray-700">{{ __('Profile') }}</span>
                <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </a>
        </li>
    </ul>

    

    <!-- Logout Button -->
    <div class="relative z-10 mt-auto pt-6 border-t border-gray-200">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full nav-link flex items-center space-x-3 p-4 rounded-xl bg-gray-50 hover:bg-red-50 hover:border-red-200 transition-all duration-300 group bright-shadow">
                <div class="w-8 h-8 bg-gradient-to-br from-red-300 to-red-400 rounded-lg flex items-center justify-center group-hover:rotate-12 transition-transform duration-300 text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </div>
                <span class="font-medium text-gray-700">{{ __('Log Out') }}</span>
                <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </button>
        </form>
    </div>
</nav>