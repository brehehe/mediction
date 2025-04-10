<!-- resources/views/auth/register.blade.php -->
<div class="min-h-screen flex items-center justify-center px-4 bg-gradient-to-tr from-blue-50 to-white">
    <div class="bg-white w-full max-w-2xl p-8 rounded-2xl shadow-xl border border-blue-100">
        <div class="flex flex-col items-center mb-6">
            <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-3xl font-bold">
            🏥
            </div>
            <h1 class="text-2xl font-semibold text-blue-700 mt-4">Buat Akun Klinik</h1>
            <p class="text-sm text-gray-500">Daftar untuk mulai menggunakan layanan klinik</p>
        </div>

        @if (session()->has('error'))
            <div class="bg-red-100 text-red-700 p-2 rounded mb-4 text-sm">
                {{ session('error') }}
            </div>
        @endif

        <form wire:submit.prevent="register" class="space-y-4" x-data="{ step: @entangle('step') }">

            <div x-show="step === 1" x-transition>
                <div class="grid grid-cols-1 md:grid-cols-1 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Perusahaan <span class="text-red-500">*</span></label>
                        <input type="text" wire:model.defer="name" placeholder="Contoh: Klinik Sehat Sentosa" autocomplete="organization"
                            class="w-full mt-1 p-3 border border-gray-300 rounded-lg" required>
                        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email Resmi <span class="text-red-500">*</span></label>
                        <input type="email" wire:model.defer="email" placeholder="contoh: info@klinik.com" autocomplete="email"
                            class="w-full mt-1 p-3 border border-gray-300 rounded-lg" required>
                        @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Telepon <span class="text-red-500">*</span></label>
                        <input type="text" wire:model.defer="phone" placeholder="contoh: 08123456789" autocomplete="tel"
                            class="w-full mt-1 p-3 border border-gray-300 rounded-lg" required>
                        @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="flex justify-end mt-4">
                    <button type="button" wire:click="nextStep" class="bg-blue-500 text-white px-4 py-2 rounded">Lanjut</button>
                </div>
            </div>

            <div x-show="step === 2" x-transition>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Website</label>
                        <input type="text" wire:model.defer="website" placeholder="contoh: https://klinik.com" autocomplete="url"
                            class="w-full mt-1 p-3 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Alamat <span class="text-red-500">*</span></label>
                        <input type="text" wire:model.defer="address" placeholder="contoh: Jl. Kesehatan No. 10" autocomplete="street-address"
                            class="w-full mt-1 p-3 border border-gray-300 rounded-lg" required>
                        @error('address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kota <span class="text-red-500">*</span></label>
                        <input type="text" wire:model.defer="city" placeholder="contoh: Jakarta" autocomplete="address-level2"
                            class="w-full mt-1 p-3 border border-gray-300 rounded-lg" required>
                        @error('city') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Provinsi <span class="text-red-500">*</span></label>
                        <input type="text" wire:model.defer="state" placeholder="contoh: DKI Jakarta" autocomplete="address-level1"
                            class="w-full mt-1 p-3 border border-gray-300 rounded-lg" required>
                        @error('state') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="flex justify-between mt-4">
                    <button type="button" wire:click="prevStep" class="bg-gray-300 text-gray-700 px-4 py-2 rounded">Kembali</button>
                    <button type="button" wire:click="nextStep" class="bg-blue-500 text-white px-4 py-2 rounded">Lanjut</button>
                </div>
            </div>

            <div x-show="step === 3" x-transition>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kode Pos</label>
                        <input type="text" wire:model.defer="postal_code" placeholder="contoh: 12345" autocomplete="postal-code"
                            class="w-full mt-1 p-3 border border-gray-300 rounded-lg" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Negara</label>
                        <input type="text" wire:model.defer="country" placeholder="contoh: Indonesia" autocomplete="country-name"
                            class="w-full mt-1 p-3 border border-gray-300 rounded-lg" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Logo Perusahaan <span class="text-red-500">*</span></label>
                        <input type="file" wire:model="logo"
                            class="w-full mt-1 p-3 border border-gray-300 rounded-lg" required>
                        @error('logo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                        @if ($logo)
                            <div class="mt-2">
                                <span class="text-sm text-gray-600">Preview:</span><br>
                                <img src="{{ $logo->temporaryUrl() }}" class="h-20 mt-1 rounded">
                            </div>
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">NPWP / Tax ID</label>
                        <input type="text" wire:model.defer="tax_id" placeholder="contoh: 01.234.567.8-901.000" autocomplete="off"
                            class="w-full mt-1 p-3 border border-gray-300 rounded-lg" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">No. Registrasi</label>
                        <input type="text" wire:model.defer="registration_number" placeholder="contoh: 987654321" autocomplete="off"
                            class="w-full mt-1 p-3 border border-gray-300 rounded-lg" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Industri</label>
                        <input type="text" wire:model.defer="industry" placeholder="contoh: Kesehatan / Medis" autocomplete="off"
                            class="w-full mt-1 p-3 border border-gray-300 rounded-lg" required>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Deskripsi Perusahaan</label>
                        <textarea wire:model.defer="description" rows="3" placeholder="Deskripsikan layanan atau visi klinik Anda..."
                            class="w-full mt-1 p-3 border border-gray-300 rounded-lg" required></textarea>
                    </div>
                </div>
                <div class="flex justify-between mt-4">
                    <button type="button" wire:click="prevStep" class="bg-gray-300 text-gray-700 px-4 py-2 rounded">Kembali</button>
                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        class="bg-green-500 text-white px-4 py-2 rounded relative"
                    >
                        <span wire:loading.remove>Daftar</span>
                        <span wire:loading>
                            <svg class="animate-spin h-5 w-5 text-white mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </span>
                    </button>
                </div>
            </div>
        </form>


        <p class="mt-6 text-center text-sm text-gray-600">Sudah punya akun? <a href="/login" class="text-blue-600 hover:underline font-medium">Masuk Sekarang</a></p>
    </div>
</div>
