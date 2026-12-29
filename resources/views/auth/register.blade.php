<x-guest-layout>
    <div class="mb-2 text-center">
        <h1 class="text-lg font-bold tracking-tight text-gray-900">SudahRusak</h1>
        @if (session('status'))
            <p class="mt-1 text-sm text-indigo-700">Silahkan verifikasi email anda!</p>
        @endif
    </div>
   @if (is_array(session('message')))
        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-emerald-800" role="alert">
            <h3 class="text-sm font-semibold">
                {{ session('message.title') }}
            </h3>
            <p class="mt-1 text-sm">
                {{ session('message.subtitle') }}
            </p>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-1.5">
        @csrf

        <div>
            <label for="nama" class="block text-xs leading-4 font-medium text-gray-700 mb-1">Nama Lengkap</label>
            <input id="nama" type="text" name="nama" value="{{ old('nama') }}" required autofocus autocomplete="name"
                   class="block w-full h-7 text-[13px] py-0.5 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" />
            <x-input-error :messages="$errors->get('nama')" class="mt-1" />
        </div>

        <div>
            <label for="no_telpon" class="block text-xs leading-4 font-medium text-gray-700 mb-1">No telepon</label>
            <input id="no_telpon" type="tel" name="no_telpon" value="{{ old('no_telpon') }}" autocomplete="tel"
                   class="block w-full h-7 text-[13px] py-0.5 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" />
            <x-input-error :messages="$errors->get('no_telpon')" class="mt-1" />
        </div>

        <div>
            <label for="email" class="block text-xs leading-4 font-medium text-gray-700 mb-1">Email</label>
            <x-text-input id="email"
                class="block !mt-0 w-full !h-7 text-[13px] !py-0.5 {{ $errors->has('email') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : '' }}"
                type="email" name="email" :value="old('email')" required autocomplete="username" />

            @error('email')
                <div class="mt-1.5 flex items-start gap-2 rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700" role="alert">
                    <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-4a1 1 0 00-1 1v4a1 1 0 002 0V7a1 1 0 00-1-1zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <span>{{ $message }}</span>
                        @if ($message === 'Akun dengan email ini sudah terdaftar.')
                            <a href="{{ route('login') }}" class="ml-1 font-semibold underline">Masuk di sini</a>
                        @endif
                    </div>
                </div>
            @enderror
        </div>

        <div>
            <label for="alamat" class="block text-xs leading-4 font-medium text-gray-700 mb-1">Alamat</label>
            <input id="alamat" type="text" name="alamat" value="{{ old('alamat') }}" required autocomplete="street-address"
                   class="block w-full h-7 text-[13px] py-0.5 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" />
            <x-input-error :messages="$errors->get('alamat')" class="mt-1" />
        </div>

        <div x-data="{ show: false }">
            <label for="password" class="block text-xs leading-4 font-medium text-gray-700 mb-1">Kata Sandi</label>
            <div class="relative">
                <x-text-input id="password" class="block !mt-0 w-full !h-7 text-[13px] !py-0.5 pr-10"
                    type="password" x-bind:type="show ? 'text' : 'password'"
                    name="password" required autocomplete="new-password" />
                <button type="button" @click="show = !show"
                    class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 hover:text-gray-700"
                    x-bind:aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'">
                    <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <svg x-show="show" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div x-data="{ show: false }">
            <label for="password_confirmation" class="block text-xs leading-4 font-medium text-gray-700 mb-1">Konfirmasi Kata Sandi</label>
            <div class="relative">
                <x-text-input id="password_confirmation" class="block !mt-0 w-full !h-7 text-[13px] !py-0.5 pr-10"
                    type="password" x-bind:type="show ? 'text' : 'password'"
                    name="password_confirmation" required autocomplete="new-password" />
                <button type="button" @click="show = !show"
                    class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 hover:text-gray-700"
                    x-bind:aria-label="show ? 'Sembunyikan konfirmasi kata sandi' : 'Tampilkan konfirmasi kata sandi'">
                    <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <svg x-show="show" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <button type="submit"
                class="mt-1 w-full h-8 rounded-md bg-indigo-500 hover:bg-indigo-600 text-white text-sm font-semibold shadow-sm transition">
            Daftar
        </button>

        <p class="text-center text-[13px] text-gray-700">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-gray-900 hover:text-indigo-600">Masuk</a>
        </p>
    </form>
</x-guest-layout>
