<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - {{ config('app.name', 'Catatan Perjalanan') }}</title>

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
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .input-glow:focus {
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1), 0 0 20px rgba(99, 102, 241, 0.2);
        }

        .text-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .strength-meter {
            height: 4px;
            border-radius: 2px;
            overflow: hidden;
            background: rgba(0, 0, 0, 0.1);
        }

        .strength-bar {
            height: 100%;
            transition: width 0.3s ease, background-color 0.3s ease;
        }
    </style>
</head>
<body class="antialiased bg-white text-gray-900 min-h-screen overflow-x-hidden">
    <!-- Background Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-10 left-10 w-72 h-72 bg-blue-300 rounded-full mix-blend-multiply filter blur-xl opacity-30 float-animation"></div>
        <div class="absolute top-32 right-20 w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-30 drift-animation"></div>
        <div class="absolute bottom-20 left-20 w-80 h-80 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-30 float-animation" style="animation-delay: -2s"></div>
        <div class="absolute bottom-32 right-10 w-64 h-64 bg-cyan-300 rounded-full mix-blend-multiply filter blur-xl opacity-30 drift-animation" style="animation-delay: -4s"></div>

        <!-- Grid Pattern -->
        <div class="absolute inset-0 bg-gradient-to-br from-white via-gray-50 to-white opacity-70"></div>
        <div class="absolute inset-0" style="background-image: radial-gradient(rgba(0,0,0,0.05) 1px, transparent 1px); background-size: 50px 50px;"></div>
    </div>

    <!-- Header -->
    <header class="relative z-20 p-6">
        <nav class="flex items-center justify-between max-w-7xl mx-auto">
            <a href="{{ url('/') }}" class="group flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-purple-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300 text-white">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <span class="text-2xl font-bold text-gradient">
                    {{ config('app.name', 'Catatan Perjalanan') }}
                </span>
            </a>

            <div class="flex items-center space-x-4">
                <a href="{{ route('login') }}" class="group relative px-6 py-3 font-semibold text-gray-800 glass-effect rounded-xl hover:scale-105 transition-all duration-300">
                    <span class="relative z-10">Masuk</span>
                </a>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="relative z-10 flex-1 flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-md">
            <!-- Register Card -->
            <div class="glass-effect rounded-3xl p-8 shadow-2xl">
                <!-- Header -->
                <div class="text-center mb-8">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-400 to-blue-500 rounded-2xl flex items-center justify-center mx-auto mb-4 text-white">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                        </svg>
                    </div>
                    <h1 class="text-3xl font-bold text-gradient mb-2">Buat Akun</h1>
                    <p class="text-gray-600">Mulai petualangan Anda dengan membuat akun baru</p>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('register') }}" class="space-y-6">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ __('Name') }}
                        </label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                            class="w-full px-4 py-4 bg-white border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:border-green-400 input-glow transition-all duration-300"
                            placeholder="Nama lengkap">
                        <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500 text-sm" />
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ __('Email') }}
                        </label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required
                            class="w-full px-4 py-4 bg-white border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:border-blue-400 input-glow transition-all duration-300"
                            placeholder="your@email.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-sm" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ __('Password') }}
                        </label>
                        <input id="password" name="password" type="password" required onkeyup="updatePasswordStrength(this.value)"
                            class="w-full px-4 py-4 bg-white border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:border-purple-400 input-glow transition-all duration-300"
                            placeholder="••••••••">
                        <!-- Strength meter -->
                        <div class="mt-2">
                            <div class="strength-meter">
                                <div id="strengthBar" class="strength-bar bg-red-500" style="width: 0%"></div>
                            </div>
                            <p id="strengthText" class="text-xs text-gray-500 mt-1">Kekuatan password</p>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-sm" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ __('Confirm Password') }}
                        </label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                            class="w-full px-4 py-4 bg-white border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:border-pink-400 input-glow transition-all duration-300"
                            placeholder="••••••••">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-500 text-sm" />
                    </div>

                    <!-- Terms -->
                    <div class="flex items-start space-x-3 p-4 bg-gray-50 rounded-xl border border-gray-200">
                        <input id="terms" name="terms" type="checkbox" required
                            class="w-4 h-4 text-blue-500 border-gray-300 rounded focus:ring-blue-500">
                        <label for="terms" class="text-gray-700 text-sm">
                            Saya setuju dengan <a href="#" class="text-blue-600 hover:underline">Syarat & Ketentuan</a> dan <a href="#" class="text-blue-600 hover:underline">Kebijakan Privasi</a>
                        </label>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="w-full py-4 px-6 text-lg font-bold text-white bg-gradient-to-r from-green-500 via-blue-500 to-purple-500 rounded-xl shadow-xl hover:scale-105 transition-all">
                        {{ __('Register') }}
                    </button>

                    <!-- Login link -->
                    <div class="text-center">
                        <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-blue-600 transition-colors">
                            {{ __('Already registered?') }} <span class="font-semibold">Masuk di sini</span>
                        </a>
                    </div>
                </form>
            </main>

    <!-- Footer -->
    <footer class="relative z-10 py-6 text-center text-sm text-gray-500">
        <div class="max-w-7xl mx-auto px-6">
            &copy; {{ date('Y   ') }} {{ config('app.name', 'Catatan Perjalanan') }}. Dibuat dengan ❤
        </div>
    </footer>

    <script>
        function updatePasswordStrength(password) {
            const strengthBar = document.getElementById('strengthBar');
            const strengthText = document.getElementById('strengthText');

            let score = 0;
            let feedback = '';

            if (password.length >= 8) score += 1;
            if (/[a-z]/.test(password)) score += 1;
            if (/[A-Z]/.test(password)) score += 1;
            if (/[0-9]/.test(password)) score += 1;
            if (/[^A-Za-z0-9]/.test(password)) score += 1;

            const width = (score / 5) * 100;

            if (score === 0) {
                strengthBar.className = 'strength-bar bg-gray-400';
                feedback = 'Masukkan password';
            } else if (score <= 2) {
                strengthBar.className = 'strength-bar bg-red-500';
                feedback = 'Password lemah';
            } else if (score <= 3) {
                strengthBar.className = 'strength-bar bg-yellow-500';
                feedback = 'Password sedang';
            } else if (score <= 4) {
                strengthBar.className = 'strength-bar bg-blue-500';
                feedback = 'Password kuat';
            } else {
                strengthBar.className = 'strength-bar bg-green-500';
                feedback = 'Password sangat kuat';
            }

            strengthBar.style.width = width + '%';
            strengthText.textContent = feedback;
        }
    </script>
</body>
</html>
