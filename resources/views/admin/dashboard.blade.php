<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-2xl font-bold mb-6">Ringkasan Admin Panel</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-gray-100 dark:bg-gray-700 p-6 rounded-lg shadow">
                            <h4 class="text-lg font-semibold">Total Pengguna</h4>
                            <p class="text-4xl font-bold text-blue-600 dark:text-blue-400 mt-2">
                                {{ $totalUsers }}
                            </p>
                        </div>
                        <div class="bg-gray-100 dark:bg-gray-700 p-6 rounded-lg shadow">
                            <h4 class="text-lg font-semibold">Total Catatan Perjalanan</h4>
                            <p class="text-4xl font-bold text-green-600 dark:text-green-400 mt-2">
                                {{ $totalPerjalanan }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-8">
                        <p class="text-gray-600 dark:text-gray-400">
                            Ini adalah halaman dashboard untuk administrator. Di sini Anda bisa menambahkan lebih banyak statistik atau tautan ke fitur manajemen pengguna/data.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>