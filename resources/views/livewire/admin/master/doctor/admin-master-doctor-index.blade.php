<div>
    @include('livewire.admin.master.doctor.admin-master-doctor-modal')
    <div class="mb-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#1E3A8A]">Dokter</h1>
            </div>
            <div>
                <button wire:click="openModal()" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Dokter
                </button>
            </div>
        </div>
    </div>
</div>
