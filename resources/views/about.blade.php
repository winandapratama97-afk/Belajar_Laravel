<x-layout title="Tentang Kami">
    <x-slot name="hero">
        <div class="max-w-2xl">
            <h1 class="text-3xl sm:text-5xl font-bold mb-4">Tentang Kuliner Nusantara</h1>
            <p class="text-white/90 text-base sm:text-lg">Kami percaya makanan adalah bahasa universal yang menyatukan
                budaya dan cerita dari seluruh Indonesia.</p>
        </div>
    </x-slot>

    {{-- Visi Misi --}}
    <section class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
        <div class="bg-white rounded-xl border border-gray-100 p-8">
            <div class="w-12 h-12 rounded-full bg-orange-100 flex items-center justify-center mb-4">
                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <h2 class="text-xl font-bold text-gray-900 mb-2">Visi</h2>
            <p class="text-gray-600 leading-relaxed">Menjadi rujukan utama pelestarian dan pengenalan kuliner
                tradisional Indonesia bagi generasi masa kini dan mendatang.</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-8">
            <div class="w-12 h-12 rounded-full bg-orange-100 flex items-center justify-center mb-4">
                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h2 class="text-xl font-bold text-gray-900 mb-2">Misi</h2>
            <ul class="text-gray-600 space-y-2 leading-relaxed list-disc list-inside">
                <li>Mendokumentasikan resep otentik dari berbagai daerah</li>
                <li>Menghubungkan komunitas pecinta kuliner Nusantara</li>
                <li>Mendukung pelaku UMKM kuliner lokal</li>
            </ul>
        </div>
    </section>

    {{-- Statistik --}}
    <section class="mb-16">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            @foreach ([['value' => '500+', 'label' => 'Resep Tercatat'], ['value' => '34', 'label' => 'Provinsi Terjangkau'], ['value' => '120K', 'label' => 'Pembaca Aktif'], ['value' => '8', 'label' => 'Tahun Berkarya']] as $stat)
                <div class="bg-white rounded-xl border border-gray-100 p-6 text-center">
                    <div class="text-3xl font-bold text-orange-600 mb-1">{{ $stat['value'] }}</div>
                    <div class="text-sm text-gray-500">{{ $stat['label'] }}</div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Tim --}}
    <section>
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Tim Kami</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ([['name' => 'Siti Rahayu', 'role' => 'Pendiri & Kepala Kurator'], ['name' => 'Budi Santoso', 'role' => 'Kepala Riset Kuliner'], ['name' => 'Ayu Lestari', 'role' => 'Editor Konten'], ['name' => 'Dedi Kurniawan', 'role' => 'Manajer Komunitas']] as $member)
                <div class="bg-white rounded-xl border border-gray-100 p-6 text-center">
                    <div class="w-16 h-16 mx-auto rounded-full bg-orange-100 flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">{{ $member['name'] }}</h3>
                    <p class="text-sm text-gray-500">{{ $member['role'] }}</p>
                </div>
            @endforeach
        </div>
    </section>
</x-layout>
