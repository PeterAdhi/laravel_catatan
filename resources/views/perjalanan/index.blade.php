<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Catatan Perjalanan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                        @if ($perjalanan->isEmpty())
                            <p class="text-gray-600 dark:text-gray-400">Anda belum memiliki catatan perjalanan.</p>
                        @else
                            @foreach ($perjalanan as $catatan)
                                <div class="p-4 bg-gray-100 dark:bg-gray-700 rounded-lg shadow-sm flex justify-between items-center">
                                    <div>
                                        <p class="text-lg font-semibold text-gray-800 dark:text-gray-100">{{ $catatan->lokasi }}</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Tanggal: {{ $catatan->tanggal }} | Jam: {{ $catatan->jam }} | Suhu: {{ $catatan->suhu }}°C</p>
                                    </div>
                                    {{-- Bagian tombol Edit dan Hapus telah dihapus dari sini --}}
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
