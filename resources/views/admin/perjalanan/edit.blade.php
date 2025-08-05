@extends('layouts.app')

<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
        {{ __('Edit Catatan Perjalanan oleh Admin') }}
    </h2>
</x-slot>

<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100">
            <p class="mb-4">Catatan milik: <span class="font-semibold">{{ $perjalanan->user->name }}</span></p>
            <form method="POST" action="{{ route('admin.perjalanan.update', $perjalanan->id) }}">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label for="tanggal" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', $perjalanan->tanggal) }}" required class="block mt-1 w-full rounded-md shadow-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                </div>
                <div class="mb-4">
                    <label for="jam" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Jam</label>
                    <input type="time" id="jam" name="jam" value="{{ old('jam', $perjalanan->jam) }}" required class="block mt-1 w-full rounded-md shadow-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                </div>
                <div class="mb-4">
                    <label for="lokasi" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Lokasi</label>
                    <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $perjalanan->lokasi) }}" required class="block mt-1 w-full rounded-md shadow-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                </div>
                <div>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>