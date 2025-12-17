<div wire:ignore.self id="modal" class="fixed inset-0 bg-overlay hidden items-center justify-center z-50 transition-opacity duration-300 ease-in-out">
    <div class="bg-white rounded-2xl shadow-2xl w-full transform transition-all scale-95 duration-300 ease-out animate-fade-in" style="max-width: 750px;">
        <!-- Header -->
        <div class="flex justify-between items-center p-6 border-b">
            <div class="flex items-center gap-2">
                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M12 20.5C6.753 20.5 2.5 16.247 2.5 11S6.753 1.5 12 1.5 21.5 5.753 21.5 11 17.247 20.5 12 20.5z" />
                </svg>
                <h2 class="text-xl font-semibold text-gray-800">Modal Tindakan</h2>
            </div>
            <button wire:click="closeModal('modal')" class="text-gray-500 hover:text-red-500 transition-colors text-2xl leading-none cursor-pointer">
                &times;
            </button>
        </div>

        <!-- Body -->
        <div class="px-6 py-4 text-gray-600 overflow-auto" style="max-height: 500px;">
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">Nama <span class="text-red-600">*</span></label>
                <input type="text" class="mt-1 form-control" wire:model.live='name' id="name" placeholder="Masukkan nama tindakan">
                @error('name')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                <textarea class="mt-1 form-control" wire:model.live='description' id="description" rows="3" placeholder="Masukkan deskripsi tindakan"></textarea>
                @error('description')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="hpp_average" class="block text-sm font-medium text-gray-700">HPP Average <span class="text-red-600">*</span></label>
                <div class="mt-1 flex rounded-md shadow-sm">
                    <span class="inline-flex items-center rounded-l-md border border-r-0 border-gray-300 bg-gray-100 px-3 text-gray-500 text-sm">
                        Rp
                    </span>
                    <input type="text" onkeyup="convertToRupiah(this)" wire:model.live='hpp_average' class="form-control rounded-l-none" placeholder="0" />
                </div>
                @error('hpp_average')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="price" class="block text-sm font-medium text-gray-700">Harga <span class="text-red-600">*</span></label>
                <div class="mt-1 flex rounded-md shadow-sm">
                    <span class="inline-flex items-center rounded-l-md border border-r-0 border-gray-300 bg-gray-100 px-3 text-gray-500 text-sm">
                        Rp
                    </span>
                    <input type="text" onkeyup="convertToRupiah(this)" wire:model.live='price' class="form-control rounded-l-none" placeholder="0" />
                </div>
                @error('price')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div class="mb-4">
                    <label for="type_incentive_nurse" class="block text-sm font-medium text-gray-700">Tipe Insentif
                        Perawat </label>
                    <select id="type_incentive_nurse" wire:model.lazy="type_incentive_nurse"
                        class="mt-1 form-control">
                        <option value="rupiah">Rupiah</option>
                        <option value="percentage">Persen</option>
                    </select>
                    @error('type_incentive_nurse')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="incentive_nurse" class="block text-sm font-medium text-gray-700">Insentif Perawat /
                        Terapis </label>
                    @if ($type_incentive_nurse == 'rupiah')
                        <input id="incentive_nurse" onkeyup="convertToRupiah(this);" type="text"
                            wire:model.lazy="incentive_nurse" placeholder="Contoh : 100000"
                            class="mt-1 form-control">
                    @else
                        <input id="incentive_nurse" type="number" wire:model.lazy="incentive_nurse"
                            placeholder="Contoh : 10" class="mt-1 form-control">
                    @endif
                    @error('incentive_nurse')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="type_incentive_doctor" class="block text-sm font-medium text-gray-700">Tipe Insentif
                        Dokter </label>
                    <select id="type_incentive_doctor" wire:model.lazy="type_incentive_doctor"
                        class="mt-1 form-control">
                        <option value="rupiah">Rupiah</option>
                        <option value="percentage">Persen</option>
                    </select>
                    @error('type_incentive_doctor')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="incentive_doctor" class="block text-sm font-medium text-gray-700">Insentif Dokter
                    </label>
                    @if ($type_incentive_doctor == 'rupiah')
                        <input id="incentive_doctor" onkeyup="convertToRupiah(this);" type="text"
                            wire:model.lazy="incentive_doctor" placeholder="Contoh : 100000"
                            class="mt-1 form-control">
                    @else
                        <input id="incentive_doctor" type="number" wire:model.lazy="incentive_doctor"
                            placeholder="Contoh : 10" class="mt-1 form-control">
                    @endif
                    @error('incentive_doctor')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="flex justify-end gap-2 px-6 py-4 border-t">
            <button wire:click="closeModal('modal')" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg shadow transition cursor-pointer">
                Batal
            </button>
            <button wire:click='save' class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition">
                Simpan
            </button>
        </div>
    </div>
</div>
