<x-layout title="Login">
    <div
        class="min-h-screen flex items-center justify-center bg-gradient-to-br from-orange-600 via-orange-500 to-amber-500 px-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="px-8 pt-8 pb-4 text-center">
                <div class="mx-auto w-14 h-14 rounded-full bg-orange-100 flex items-center justify-center mb-4">
                    <svg class="w-7 h-7 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39-9.669a3 3 0 004.5-3.94l-2.94-4.94a3 3 0 00-2.58-1.45H6.66a3 3 0 00-2.58 1.45l-2.94 4.94a3 3 0 004.5 3.94M18 11.25l-.36.023h.36zM4.5 11.25l.36.023H4.5zm10.5 9.727V16.5a.75.75 0 00-.75-.75h-4.5a.75.75 0 00-.75.75v4.477m6-9.727v9.727" />
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-900">Kuliner Nusantara</h1>
                <p class="text-sm text-gray-500 mt-1">Masuk untuk mengelola konten kuliner favorit Anda</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="px-8 pb-8 space-y-5">
                @csrf

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg px-4 py-3">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" autofocus
                        class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500"
                        placeholder="email@contoh.com">
                    @error('email')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" id="password" name="password"
                        class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500"
                        placeholder="••••••••">
                </div>

                <label class="flex items-center gap-2 text-sm text-gray-600">
                    <input type="checkbox" name="remember"
                        class="rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                    Ingat saya
                </label>

                <button type="submit"
                    class="w-full bg-orange-600 hover:bg-orange-700 transition text-white font-semibold py-3 rounded-lg">
                    Masuk
                </button>

                <a href="{{ route('home') }}" class="block text-center text-sm text-gray-500 hover:text-orange-600">
                    &larr; Kembali ke beranda
                </a>
            </form>
        </div>
    </div>
</x-layout>
