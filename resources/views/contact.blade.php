<x-layout title="Kontak">
    <x-slot name="hero">
        <div class="max-w-2xl">
            <h1 class="text-3xl sm:text-5xl font-bold mb-4">Hubungi Kami</h1>
            <p class="text-white/90 text-base sm:text-lg">Punya pertanyaan, saran, atau ingin berbagi resep? Kami siap
                mendengarkan.</p>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Info Kontak --}}
        <div class="space-y-4">
            @foreach ([['icon' => 'map', 'title' => 'Alamat', 'text' => 'Jl. Kuliner Raya No. 88, Pekanbaru, Riau'], ['icon' => 'phone', 'title' => 'Telepon', 'text' => '(0761) 123-456'], ['icon' => 'mail', 'title' => 'Email', 'text' => 'halo@kulinernusantara.id'], ['icon' => 'clock', 'title' => 'Jam Operasional', 'text' => 'Senin - Minggu, 09.00 - 22.00']] as $item)
                <div class="bg-white rounded-xl border border-gray-100 p-5 flex gap-4">
                    <div class="w-11 h-11 shrink-0 rounded-full bg-orange-100 flex items-center justify-center">
                        @switch($item['icon'])
                            @case('map')
                                <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                </svg>
                            @break

                            @case('phone')
                                <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106a1.125 1.125 0 00-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                                </svg>
                            @break

                            @case('mail')
                                <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                </svg>
                            @break

                            @case('clock')
                                <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            @endswitch
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 text-sm">{{ $item['title'] }}</h3>
                            <p class="text-sm text-gray-500">{{ $item['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Form --}}
            <div class="lg:col-span-2 bg-white rounded-xl border border-gray-100 p-8">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Kirim Pesan</h2>
                <form method="POST" action="#" class="space-y-5">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <input type="text" name="name"
                                class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500"
                                placeholder="Nama Anda">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" name="email"
                                class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500"
                                placeholder="email@contoh.com">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Subjek</label>
                        <input type="text" name="subject"
                            class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500"
                            placeholder="Subjek pesan">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pesan</label>
                        <textarea name="message" rows="5"
                            class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500"
                            placeholder="Tulis pesan Anda di sini..."></textarea>
                    </div>
                    <button type="submit"
                        class="bg-orange-600 hover:bg-orange-700 transition text-white font-semibold px-6 py-3 rounded-lg">
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </x-layout>
