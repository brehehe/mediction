<div>
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#1E3A8A]">Pengaturan</h1>
                <p class="text-gray-600">Kelola pengaturan perusahaan Anda dengan mudah.</p>
            </div>
            <div>
                <button wire:click="save()" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Simpan {{ Str::title(Str::replace('-', ' ', $currentTab)) }}
                </button>
            </div>
        </div>
    </div>

    <div class="mb-6">
        <div class="overflow-x-auto  w-full">
            <nav class="flex w-full gap-2 px-2" aria-label="Tabs">
                @foreach ($tabs as $tab)
                    <button wire:click="setTab('{{ $tab }}')" class="flex-1 text-center px-4 py-2 text-sm font-medium transition-all duration-300 cursor-pointer rounded-2xl
                            {{ $currentTab === $tab ? 'bg-blue-600 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200 hover:text-black' }}">
                        {{ Str::title(Str::replace('-', ' ', $tab)) }}
                    </button>

                    {{-- <button wire:click="setTab('{{ $tab }}')" class="flex-1 text-center px-4 py-2 text-sm font-medium transition-all duration-300 cursor-pointer
                    {{ $currentTab === $tab ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        {{ Str::title(Str::replace('-', ' ', $tab)) }}
                    </button> --}}
                @endforeach
            </nav>
        </div>

        <div class="mt-4">
            @if ($currentTab === 'perusahaan')
                <div class="space-y-6 mb-2">
                    {{-- Informasi Perusahaan --}}
                    <div class="p-6 bg-white shadow rounded-lg">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Informasi Perusahaan</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Kode Perusahaan <span class="text-red-600">*</span></label>
                                <input type="text" wire:model="code" placeholder="Contoh: ABC123" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                                @error('code')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Perusahaan <span class="text-red-600">*</span></label>
                                <input type="text" wire:model="name" placeholder="Contoh: PT Maju Jaya" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                                @error('name')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email Resmi</label>
                                <input type="email" wire:model="email_company" placeholder="Contoh: info@perusahaan.com" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                                @error('email_company')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Telepon</label>
                                <input type="text" wire:model="phone" placeholder="Contoh: 02112345678 atau 08123456789" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                                @error('phone')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Website</label>
                                <input type="url" wire:model="website" placeholder="Contoh: https://www.perusahaan.com" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                                @error('website')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                                <textarea wire:model="description" placeholder="Ceritakan secara singkat tentang perusahaan Anda..." class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Alamat Perusahaan --}}
                    <div class="p-6 bg-white shadow rounded-lg">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Alamat Perusahaan</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Alamat</label>
                                <input type="text" wire:model="address" placeholder="Contoh: Jl. Gatot Subroto No. 45" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Provinsi</label>
                                <input type="text" wire:model="province" placeholder="Contoh: Jawa Barat" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Kota/Kabupaten</label>
                                <input type="text" wire:model="city" placeholder="Contoh: Bandung" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Kecamatan</label>
                                <input type="text" wire:model="district" placeholder="Contoh: Cibeunying Kaler" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Kelurahan</label>
                                <input type="text" wire:model="sub_district" placeholder="Contoh: Sukaluyu" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Kode Pos</label>
                                <input type="text" wire:model="postal_code" placeholder="Contoh: 40123" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Negara</label>
                                <input type="text" wire:model="country" placeholder="Contoh: Indonesia" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            </div>
                        </div>
                    </div>

                    {{-- Informasi Tambahan --}}
                    <div class="p-6 bg-white shadow rounded-lg">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Informasi Tambahan</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Logo Perusahaan</label>
                                <input type="file" wire:model="logo" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">NPWP / Tax ID</label>
                                <input type="text" wire:model="tax_id" placeholder="Contoh: 01.234.567.8-901.000" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Industri</label>
                                <input type="text" wire:model="industry" placeholder="Contoh: Teknologi Informasi, Konstruksi, dll." class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            </div>
                        </div>
                    </div>

                    {{-- Informasi PIC --}}
                    <div class="p-6 bg-white shadow rounded-lg">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Informasi PIC</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama PIC</label>
                                <input type="text" wire:model="pic_name" placeholder="Contoh: Budi Santoso" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Jabatan PIC</label>
                                <input type="text" wire:model="pic_position" placeholder="Contoh: Manajer Operasional" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Telepon PIC</label>
                                <input type="text" wire:model="pic_phone" placeholder="Contoh: 081234567890" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            </div>
                        </div>
                    </div>
                </div>
            @elseif ($currentTab === 'satu-sehat')
                {{-- Informasi Tambahan --}}
                <div class="p-6 bg-white shadow rounded-lg">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Organization ID <span class="text-red-600">*</span></label>
                        <input type="text" wire:model="organization_id" placeholder="Masukan Organization ID dari Satu Sehat" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                        @error('organization_id')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Client ID <span class="text-red-600">*</span></label>
                        <input type="text" wire:model="client_id" placeholder="Masukan Client ID dari Satu Sehat" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                        @error('client_id')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Client Secret <span class="text-red-600">*</span></label>
                        <input type="text" wire:model="client_secret" placeholder="Masukan Satu Sehat dari Satu Sehat" class="mt-1 block w-full rounded-md border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                        @error('client_secret')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
