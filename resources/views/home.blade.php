<x-layout title="Beranda">
    <x-slot name="hero">
        <div class="max-w-2xl">
            <span class="inline-block bg-white/20 text-white text-xs font-semibold px-3 py-1 rounded-full mb-4">
                Cita Rasa Asli Nusantara
            </span>
            <h1 class="text-3xl sm:text-5xl font-bold leading-tight mb-4">
                Jelajahi Kekayaan Kuliner Indonesia
            </h1>
            <p class="text-white/90 text-base sm:text-lg mb-8">
                Dari rendang Padang hingga rujak Betawi — temukan resep, cerita, dan cita rasa autentik dari seluruh
                penjuru Nusantara.
            </p>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('about') }}"
                    class="bg-white text-orange-600 font-semibold px-6 py-3 rounded-lg hover:bg-orange-50 transition">Selengkapnya</a>
                <a href="{{ route('contact') }}"
                    class="border border-white/60 text-white font-semibold px-6 py-3 rounded-lg hover:bg-white/10 transition">Hubungi
                    Kami</a>
            </div>
        </div>
    </x-slot>

    {{-- Kategori --}}
    <section class="mb-16">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Kategori Favorit</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            @foreach ([['label' => 'Masakan Padang', 'count' => '24 resep'], ['label' => 'Jajanan Pasar', 'count' => '18 resep'], ['label' => 'Sate Nusantara', 'count' => '12 resep'], ['label' => 'Kuliner Laut', 'count' => '15 resep']] as $cat)
                <div class="bg-white rounded-xl border border-gray-100 p-5 text-center hover:shadow-md transition">
                    <div class="w-12 h-12 mx-auto rounded-full bg-orange-100 flex items-center justify-center mb-3">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M15.182 16.318A4.486 4.486 0 0112.016 18a4.486 4.486 0 01-3.198-1.318M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="font-semibold text-gray-900">{{ $cat['label'] }}</div>
                    <div class="text-xs text-gray-500">{{ $cat['count'] }}</div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Menu Unggulan --}}
    <section class="mb-16">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Menu Unggulan</h2>
            <a href="{{ route('about') }}" class="text-orange-600 text-sm font-semibold hover:underline">Lihat semua</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ([['name' => 'Rendang Daging Sapi', 'origin' => 'Sumatera Barat', 'price' => 'Rp 45.000'], ['name' => 'Gudeg Yogyakarta', 'origin' => 'Yogyakarta', 'price' => 'Rp 30.000'], ['name' => 'Sate Lilit Bali', 'origin' => 'Bali', 'price' => 'Rp 35.000'], ['name' => 'Coto Makassar', 'origin' => 'Sulawesi Selatan', 'price' => 'Rp 38.000'], ['name' => 'Pempek Palembang', 'origin' => 'Sumatera Selatan', 'price' => 'Rp 25.000'], ['name' => 'Soto Betawi', 'origin' => 'Jakarta', 'price' => 'Rp 32.000']] as $menu)
                <div class="bg-white rounded-xl border border-gray-100 overflow-hidden hover:shadow-md transition">
                    <div class="h-40 bg-gradient-to-br from-orange-200 to-amber-200 flex items-center justify-center">
                        <svg class="w-12 h-12 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39-9.669a3 3 0 004.5-3.94l-2.94-4.94a3 3 0 00-2.58-1.45H6.66a3 3 0 00-2.58 1.45l-2.94 4.94a3 3 0 004.5 3.94M18 11.25l-.36.023h.36zM4.5 11.25l.36.023H4.5zm10.5 9.727V16.5a.75.75 0 00-.75-.75h-4.5a.75.75 0 00-.75.75v4.477m6-9.727v9.727" />
                        </svg>
                    </div>
                    <div class="p-5">
                        <h3 class="font-semibold text-gray-900 mb-1">{{ $menu['name'] }}</h3>
                        <p class="text-xs text-gray-500 mb-3 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                            </svg>
                            {{ $menu['origin'] }}
                        </p>
                        <div class="flex items-center justify-between">
                            <span class="text-orange-600 font-bold">{{ $menu['price'] }}</span>
                            <div class="flex text-amber-400">
                                @for ($i = 0; $i < 5; $i++)
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.448a1 1 0 00-.363 1.118l1.287 3.957c.3.922-.755 1.688-1.539 1.118l-3.367-2.447a1 1 0 00-1.176 0l-3.367 2.447c-.784.57-1.838-.196-1.539-1.118l1.287-3.957a1 1 0 00-.363-1.118L2.063 9.385c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.951-.69l1.285-3.958z" />
                                    </svg>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-gray-900 rounded-2xl px-8 py-12 text-center text-white">
        <h2 class="text-2xl font-bold mb-3">Punya Resep Warisan Keluarga?</h2>
        <p class="text-gray-300 mb-6 max-w-xl mx-auto">Bagikan cerita dan resep kuliner khas daerah Anda bersama
            komunitas Kuliner Nusantara.</p>
        <a href="{{ route('contact') }}"
            class="inline-block bg-orange-600 hover:bg-orange-700 transition font-semibold px-6 py-3 rounded-lg">
            Bagikan Resep Anda
        </a>
    </section>
</x-layout>
