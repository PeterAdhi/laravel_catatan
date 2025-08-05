<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-3xl font-extrabold mb-8 text-center md:text-left text-gray-900 dark:text-gray-100">Ringkasan Perjalanan Anda</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                        <!-- Kotak ringkasan total catatan -->
                        <div class="bg-gradient-to-br from-indigo-500 to-purple-600 text-white p-8 rounded-xl shadow-lg flex flex-col items-center justify-center text-center transform transition duration-300 hover:scale-105">
                            <h4 class="text-xl font-semibold mb-3">Total Catatan Perjalanan</h4>
                            <p class="text-6xl font-extrabold">
                                {{ $totalPerjalanan }}
                            </p>
                        </div>

                        <!-- Tombol untuk menambah catatan baru (lebih kecil dan minimalis) -->
                        <a href="{{ route('perjalanan.create') }}" class="flex flex-col items-center justify-center bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-300 ease-in-out transform hover:scale-105 text-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                            <span class="text-base">Tambah Catatan Baru</span>
                        </a>
                    </div>

                    <div class="mt-12">
                        <h3 class="text-2xl font-bold mb-6 text-center md:text-left text-gray-900 dark:text-gray-100">Catatan Perjalanan Terbaru</h3>
                        @if ($perjalananTerakhir->isEmpty())
                            <p class="text-gray-600 dark:text-gray-400 text-center py-10 text-lg">Belum ada catatan perjalanan. Mari buat yang pertama!</p>
                        @else
                            <div class="space-y-6">
                                @foreach ($perjalananTerakhir as $perjalanan)
                                    <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-xl shadow-md flex flex-col md:flex-row justify-between items-center md:items-start transition duration-200 hover:shadow-lg">
                                        <div class="text-center md:text-left mb-3 md:mb-0">
                                            <p class="text-xl font-semibold text-gray-800 dark:text-gray-100">{{ $perjalanan->lokasi }}</p>
                                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                                Tanggal: {{ \Carbon\Carbon::parse($perjalanan->tanggal)->format('d F Y') }} | Jam: {{ $perjalanan->jam }} | Suhu: {{ $perjalanan->suhu }}°C
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="text-center mt-8">
                                <a href="{{ route('perjalanan.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-full shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                                    Lihat Semua Catatan
                                    <svg xmlns="http://www.w3.org/2000/svg" class="ml-2 -mr-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
