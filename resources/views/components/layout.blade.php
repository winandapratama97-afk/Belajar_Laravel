@props(['title' => 'Beranda'])
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} — Kuliner Nusantara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-orange-50 text-gray-800 antialiased flex flex-col min-h-screen">

    @unless (request()->routeIs('login'))
        {{-- Top Bar --}}
        <div class="bg-gray-900 text-gray-300 text-xs sm:text-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106a1.125 1.125 0 00-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                        </svg>
                        (0761) 123-456
                    </span>
                    <span class="hidden sm:flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                        </svg>
                        halo@kulinernusantara.id
                    </span>
                </div>
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Setiap hari, 09.00 - 22.00
                </span>
            </div>
        </div>

        <x-navbar />

        @isset($hero)
            <div class="bg-gradient-to-br from-orange-600 via-orange-500 to-amber-500 text-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
                    {{ $hero }}
                </div>
            </div>
        @endisset
    @endunless

    <main
        class="flex-1 @unless (request()->routeIs('login')) max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-12 @endunless">
        {{ $slot }}
    </main>

    @unless (request()->routeIs('login'))
        <footer class="bg-gray-900 text-gray-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center gap-2 text-white font-bold text-lg mb-3">
                        <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39-9.669a3 3 0 004.5-3.94l-2.94-4.94a3 3 0 00-2.58-1.45H6.66a3 3 0 00-2.58 1.45l-2.94 4.94a3 3 0 004.5 3.94M18 11.25l-.36.023h.36zM4.5 11.25l.36.023H4.5zm10.5 9.727V16.5a.75.75 0 00-.75-.75h-4.5a.75.75 0 00-.75.75v4.477m6-9.727v9.727" />
                        </svg>
                        Kuliner Nusantara
                    </div>
                    <p class="text-sm leading-relaxed">Merayakan kekayaan cita rasa Nusantara, dari dapur tradisional hingga
                        meja makan Anda.</p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-3">Navigasi</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-orange-400">Beranda</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-orange-400">Tentang Kami</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-orange-400">Kontak</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-3">Kontak</h4>
                    <ul class="space-y-2 text-sm">
                        <li>Jl. Kuliner Raya No. 88, Pekanbaru</li>
                        <li>(0761) 123-456</li>
                        <li>halo@kulinernusantara.id</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-3">Jam Operasional</h4>
                    <ul class="space-y-2 text-sm">
                        <li>Senin - Jumat: 09.00 - 22.00</li>
                        <li>Sabtu - Minggu: 08.00 - 23.00</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 py-4 text-center text-xs text-gray-500">
                &copy; {{ date('Y') }} Kuliner Nusantara. Seluruh hak cipta dilindungi.
            </div>
        </footer>
    @endunless

</body>

</html>
