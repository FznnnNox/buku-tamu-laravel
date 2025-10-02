{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Buku Tamu') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}

@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="min-h-screen p-6 md:p-8">
        <div class="glass-effect p-6 md:p-8 rounded-xl border-2 border-sky-500 shadow-2xl w-full max-w-7xl mx-auto space-y-20">

            <!-- Header -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between">
                <div>
                    <h2 class="mb-4 text-3xl font-bold from-sky-600 bg-clip-text">
                        📊 Dashboard Admin
                    </h2>
                    <p class="text-sm text-gray-600">Ringkasan aktivitas tamu terbaru</p>
                </div>
                <a href="{{ route('profile.edit') }}"
                    class="px-6 py-2.5 font-semibold text-white rounded-full 
          bg-gradient-to-r from-sky-400 to-sky-600 
          shadow-lg shadow-sky-500/40 
          hover:from-sky-500 hover:to-sky-700 
          hover:scale-105 hover:shadow-sky-600/50
          transition-all duration-300 ease-in-out">
                    ✏️ Edit Profil
                </a>
            </div>

            <!-- Statistik (KPI Cards) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                <!-- Total Tamu -->
                <div class="p-6 rounded-xl shadow-lg bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-blue-700">Total Tamu</h2>
                        <span class="text-2xl">👥</span>
                    </div>
                    <p class="text-4xl font-extrabold text-blue-800 mt-2">
                        {{ \App\Models\Tamu::count() }}
                    </p>
                    <p class="text-sm text-gray-600 mt-1">Sejak awal sistem</p>
                </div>

                <!-- Tamu Hari Ini -->
                <div
                    class="p-6 rounded-xl shadow-lg bg-gradient-to-br from-green-50 to-emerald-100 border border-green-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-green-700">Tamu Hari Ini</h2>
                        <span class="text-2xl">📅</span>
                    </div>
                    <p class="text-4xl font-extrabold text-green-800 mt-2">
                        {{ \App\Models\Tamu::whereDate('created_at', now()->toDateString())->count() }}
                    </p>
                    <p class="text-sm text-gray-600 mt-1">{{ now()->format('d F Y') }}</p>
                </div>

                <!-- Tamu Bulan Ini -->
                <div
                    class="p-6 rounded-xl shadow-lg bg-gradient-to-br from-yellow-50 to-yellow-100 border border-yellow-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-yellow-700">Tamu Bulan Ini</h2>
                        <span class="text-2xl">📈</span>
                    </div>
                    <p class="text-4xl font-extrabold text-yellow-800 mt-2">
                        {{ \App\Models\Tamu::whereMonth('created_at', now()->month)->count() }}
                    </p>
                    <p class="text-sm text-gray-600 mt-1">{{ now()->format('F Y') }}</p>
                </div>

                <!-- Export Data -->
                <!-- Export Data -->
                <div
                    class="p-6 rounded-xl shadow-lg bg-gradient-to-br from-purple-50 to-purple-100 border border-purple-200 text-center">
                    <h2 class="text-lg font-semibold text-purple-700 mb-2">Export Data</h2>
                    <a href="" target="_blank"
                        class="bg-gradient-to-r from-purple-500 to-indigo-600 text-white px-4 py-2 rounded-lg shadow hover:from-purple-600 hover:to-indigo-700 transition mt-2 inline-block">
                        📄 Unduh PDF
                    </a>
                </div>
            </div>

            <!-- Grafik -->
            {{-- <div class="bg-gradient-to-br from-white to-gray-50 p-6 rounded-xl shadow-lg">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold text-gray-700">📈 Statistik Tamu</h2>
                    <!-- Filter Periode -->
                    <select
                        class="px-3 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm">
                        <option>7 Hari Terakhir</option>
                        <option>30 Hari Terakhir</option>
                        <option>Bulan Ini</option>
                        <option>Tahun Ini</option>
                    </select>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2">
                        <canvas id="tamuLine" height="120"></canvas>
                    </div>
                    <div class="lg:col-span-1">
                        <canvas id="tamuPie" height="120"></canvas>
                    </div>
                </div>
            </div> --}}
        </div>
    </div>
@endsection
