<?php

namespace App\Livewire\Admin\Master\Poly;

use App\Helpers\AlertHelper;
use App\Models\Poly\Poly;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class AdminMasterPolyIndex extends Component
{
    use WithPagination, WithFileUploads;
    protected $queryString = [
        'page' => ['except' => 1], // Ini akan menghapus ?page=1 dari URL
        'search' => ['except' => ''],
    ];
    public $perPage = 5;
    public $search = '';
    public $data_id;
    public $name;
    public $description;
    public $image;
    public $image_old;

    public function openModal() {
        $this->dispatch('open-modal', ['id' => 'modal']);
    }

    public function closeModal() {
        $this->resetValidation();
        $this->reset(['data_id', 'name', 'description', 'image', 'image_old']);
        $this->dispatch('close-modal', ['id' => 'modal']);
    }

    public function edit($id) {
        $poly = Poly::findOrFail($id);
        $this->data_id = $poly->id;
        $this->name = $poly->name;
        $this->description = $poly->description;
        $this->image_old = $poly->image;

        $this->openModal();
    }

    public function confirmDelete($id) {
        return AlertHelper::confirmDelete('delete', 'Anda Yakin Menghapus Data Ini?', $id);
    }

    public function delete($id) {
        $poly = Poly::findOrFail($id[0]);
        $poly->delete();
        return AlertHelper::success('Berhasil Menghapus Data', 'Data Berhasil Dihapus');
    }

    public function submit() {
        $this->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image' => $this->data_id ? 'nullable|image|max:2048' : 'required|image|max:2048', // Maksimal 2MB
        ]);

        Poly::updateOrCreate(
            ['id' => $this->data_id],
            [
                'name' => $this->name,
                'slug'=> Str::slug($this->name),
                'description' => $this->description,
                'image' => $this->image ? $this->image->store('polies', 'public') : $this->image_old,
            ]
        );

        $this->closeModal();
        return AlertHelper::success('Berhasil Menyimpan Data', 'Data Berhasil Disimpan');
    }

    public function render()
    {
        $polys = Poly::search($this->search)
        ->where('company_id', auth()->user()->company_id)
        ->orderBy('name', 'asc');

        return view('livewire.admin.master.poly.admin-master-poly-index',[
            'polys'=> $polys->paginate($this->perPage),
        ])
        ->extends('layout.app')
        ->section('content');
    }
}
