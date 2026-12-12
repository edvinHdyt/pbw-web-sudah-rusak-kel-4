<x-filament-panels::page>
    @php
        $currentUser = auth()->user();
        $roleName = $currentUser?->roles?->first()?->nama_role ?? 'User';
    @endphp

    <div x-data="{ showPasswordModal: false }"
         @close-password-modal.window="showPasswordModal = false"
         class="flex justify-center py-4">

        <div class="w-full max-w-2xl bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 sm:p-10">

            <!-- Profile Form -->
            <form wire:submit="saveProfile">
                <!-- Centered Avatar -->
                <div class="flex flex-col items-center mb-8">
                    <div class="relative group">
                        <div class="w-28 h-28 rounded-full bg-slate-200 flex items-center justify-center overflow-hidden border-4 border-white shadow-md">
                            @if ($profil_pict)
                                <img src="{{ $profil_pict->temporaryUrl() }}"
                                     alt="Preview Foto Profil"
                                     class="w-full h-full object-cover">
                            @elseif (!empty($currentUser?->profil_pict))
                                <img src="{{ asset('storage/' . $currentUser->profil_pict) }}"
                                     alt="{{ $currentUser->nama ?? 'User' }}"
                                     class="w-full h-full object-cover">
                            @else
                                <svg class="w-16 h-16 text-slate-900" fill="currentColor" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd" />
                                </svg>
                            @endif
                        </div>

                        <label for="profil_pict"
                               title="Ubah foto profil"
                               class="absolute bottom-0 right-0 w-8 h-8 rounded-full bg-indigo-600 hover:bg-indigo-700 text-white flex items-center justify-center shadow cursor-pointer transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z" />
                            </svg>
                            <input id="profil_pict"
                                   wire:model="profil_pict"
                                   type="file"
                                   accept="image/*"
                                   class="hidden" />
                        </label>
                    </div>

                    <p class="mt-3 text-xs text-slate-500 font-medium">
                        {{ $currentUser?->nama ?? 'Pengguna' }} &bull; {{ ucfirst($roleName) }}
                    </p>
                    <p wire:loading wire:target="profil_pict" class="mt-1 text-xs text-indigo-600 font-medium">
                        Mengunggah foto...
                    </p>
                    @error('profil_pict')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Form Fields (Horizontal Layout matching Wireframe) -->
                <div class="space-y-5">
                    <!-- Nama Lengkap -->
                    <div class="grid grid-cols-1 sm:grid-cols-12 items-center gap-2 sm:gap-4">
                        <label for="nama" class="sm:col-span-4 text-sm font-medium text-slate-800">
                            Nama Lengkap
                        </label>
                        <div class="sm:col-span-8">
                            <input id="nama"
                                   wire:model="nama"
                                   type="text"
                                   required
                                   autocomplete="name"
                                   placeholder="Masukkan nama lengkap"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition" />
                            @error('nama')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Nomor Telepon -->
                    <div class="grid grid-cols-1 sm:grid-cols-12 items-center gap-2 sm:gap-4">
                        <label for="no_telpon" class="sm:col-span-4 text-sm font-medium text-slate-800">
                            Nomor Telepon
                        </label>
                        <div class="sm:col-span-8">
                            <input id="no_telpon"
                                   wire:model="no_telpon"
                                   type="text"
                                   autocomplete="tel"
                                   placeholder="08xxxxxxxxxx"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition" />
                            @error('no_telpon')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="grid grid-cols-1 sm:grid-cols-12 items-center gap-2 sm:gap-4">
                        <label for="email" class="sm:col-span-4 text-sm font-medium text-slate-800">
                            Email
                        </label>
                        <div class="sm:col-span-8">
                            <input id="email"
                                   wire:model="email"
                                   type="email"
                                   required
                                   autocomplete="username"
                                   placeholder="nama@email.com"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition" />
                            @error('email')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Alamat -->
                    <div class="grid grid-cols-1 sm:grid-cols-12 items-start gap-2 sm:gap-4">
                        <label for="alamat" class="sm:col-span-4 sm:pt-2.5 text-sm font-medium text-slate-800">
                            Alamat
                        </label>
                        <div class="sm:col-span-8">
                            <textarea id="alamat"
                                      wire:model="alamat"
                                      rows="2"
                                      placeholder="Masukkan alamat lengkap"
                                      class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition resize-none"></textarea>
                            @error('alamat')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Ubah Kata Sandi Link -->
                <div class="mt-4 flex justify-end">
                    <button type="button"
                            @click="showPasswordModal = true"
                            class="text-sm font-medium text-indigo-600 hover:text-indigo-700 hover:underline focus:outline-none transition cursor-pointer">
                        Ubah kata sandi
                    </button>
                </div>

                <!-- Simpan Perubahan -->
                <div class="mt-6">
                    <button type="submit"
                            wire:loading.attr="disabled"
                            wire:target="saveProfile,profil_pict"
                            class="w-full py-2.5 px-5 rounded-lg bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white text-sm font-semibold shadow-sm transition cursor-pointer disabled:opacity-60">
                        <span wire:loading.remove wire:target="saveProfile,profil_pict">Simpan Perubahan</span>
                        <span wire:loading wire:target="profil_pict">Mengunggah foto...</span>
                        <span wire:loading wire:target="saveProfile">Menyimpan...</span>
                    </button>
                </div>
            </form>

            <!-- Keluar Button -->
            <form method="POST" action="{{ filament()->getLogoutUrl() }}" class="mt-3">
                @csrf
                <button type="submit"
                        class="w-full py-2.5 px-5 rounded-lg bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-sm font-semibold shadow-sm transition cursor-pointer">
                    Keluar
                </button>
            </form>
        </div>

        <!-- ================= MODAL UBAH KATA SANDI ================= -->
        <div x-show="showPasswordModal"
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm"
             x-transition.opacity>
            <div @click.away="showPasswordModal = false"
                 class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-slate-200 p-6 sm:p-7">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-900">Ubah Kata Sandi</h3>
                    <button type="button"
                            @click="showPasswordModal = false"
                            class="text-slate-400 hover:text-slate-600 transition cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <p class="text-xs text-slate-500 mb-5">
                    Pastikan akun Anda menggunakan kata sandi yang panjang dan aman.
                </p>

                <form wire:submit="savePassword"
                      x-data="{ showCurrent: false, showNew: false, showConfirm: false }"
                      class="space-y-4">
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-slate-700 mb-1">
                            Kata Sandi Saat Ini
                        </label>
                        <div class="relative">
                            <input id="current_password"
                                   wire:model="current_password"
                                   :type="showCurrent ? 'text' : 'password'"
                                   autocomplete="current-password"
                                   required
                                   class="w-full rounded-lg border border-slate-300 pl-3.5 pr-10 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" />
                            <button type="button"
                                    @click="showCurrent = !showCurrent"
                                    class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer"
                                    :aria-label="showCurrent ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'">
                                <svg x-show="!showCurrent" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <svg x-show="showCurrent" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                        @error('current_password')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new_password" class="block text-sm font-medium text-slate-700 mb-1">
                            Kata Sandi Baru
                        </label>
                        <div class="relative">
                            <input id="new_password"
                                   wire:model="new_password"
                                   :type="showNew ? 'text' : 'password'"
                                   autocomplete="new-password"
                                   required
                                   class="w-full rounded-lg border border-slate-300 pl-3.5 pr-10 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" />
                            <button type="button"
                                    @click="showNew = !showNew"
                                    class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer"
                                    :aria-label="showNew ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'">
                                <svg x-show="!showNew" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <svg x-show="showNew" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                        @error('new_password')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new_password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">
                            Konfirmasi Kata Sandi Baru
                        </label>
                        <div class="relative">
                            <input id="new_password_confirmation"
                                   wire:model="new_password_confirmation"
                                   :type="showConfirm ? 'text' : 'password'"
                                   autocomplete="new-password"
                                   required
                                   class="w-full rounded-lg border border-slate-300 pl-3.5 pr-10 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" />
                            <button type="button"
                                    @click="showConfirm = !showConfirm"
                                    class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer"
                                    :aria-label="showConfirm ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'">
                                <svg x-show="!showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <svg x-show="showConfirm" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-3">
                        <button type="button"
                                @click="showPasswordModal = false"
                                class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                                wire:loading.attr="disabled"
                                class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition cursor-pointer disabled:opacity-60">
                            Simpan Kata Sandi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-filament-panels::page>
