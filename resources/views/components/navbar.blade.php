<nav x-data="{ open: false }" class="bg-white/95 backdrop-blur sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-lg text-gray-900">
                <svg class="w-7 h-7 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39-9.669a3 3 0 004.5-3.94l-2.94-4.94a3 3 0 00-2.58-1.45H6.66a3 3 0 00-2.58 1.45l-2.94 4.94a3 3 0 004.5 3.94M18 11.25l-.36.023h.36zM4.5 11.25l.36.023H4.5zm10.5 9.727V16.5a.75.75 0 00-.75-.75h-4.5a.75.75 0 00-.75.75v4.477m6-9.727v9.727" />
                </svg>
                Kuliner Nusantara
            </a>

            {{-- Desktop menu --}}
            <div class="hidden md:flex items-center gap-1">
                @php
                    $links = [
                        'home' => 'Beranda',
                        'about' => 'Tentang Kami',
                        'contact' => 'Kontak',
                    ];
                @endphp
                @foreach ($links as $routeName => $label)
                    <a href="{{ route($routeName) }}"
                        class="px-4 py-2 rounded-lg text-sm font-medium transition
                              {{ request()->routeIs($routeName) ? 'bg-orange-100 text-orange-700' : 'text-gray-600 hover:text-orange-600 hover:bg-orange-50' }}">
                        {{ $label }}
                    </a>
                @endforeach

                @auth
                    <form method="POST" action="{{ route('logout') }}" class="ml-2">
                        @csrf
                        <button type="submit"
                            class="flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-medium text-white bg-gray-900 hover:bg-gray-700 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l3 3m0 0l-3 3m3-3H3" />
                            </svg>
                            Keluar
                        </button>
                    </form>
                @endauth
                @guest
                    <a href="{{ route('login') }}"
                        class="ml-2 flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-medium text-white bg-orange-600 hover:bg-orange-700 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Masuk
                    </a>
                @endguest
            </div>

            {{-- Mobile toggle --}}
            <button @click="open = !open" class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-orange-50">
                <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                </svg>
                <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Mobile menu --}}
        <div x-show="open" x-cloak x-transition class="md:hidden border-t border-gray-100 py-3 space-y-1">
            @foreach ($links as $routeName => $label)
                <a href="{{ route($routeName) }}"
                    class="block px-4 py-2 rounded-lg text-sm font-medium
                          {{ request()->routeIs($routeName) ? 'bg-orange-100 text-orange-700' : 'text-gray-600 hover:bg-orange-50' }}">
                    {{ $label }}
                </a>
            @endforeach

            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full text-left px-4 py-2 rounded-lg text-sm font-medium text-white bg-gray-900">Keluar</button>
                </form>
            @endauth
            @guest
                <a href="{{ route('login') }}"
                    class="block px-4 py-2 rounded-lg text-sm font-medium text-white bg-orange-600">Masuk</a>
            @endguest
        </div>
    </div>
</nav>
