<?php

namespace App\Livewire\Admin\Master\Product\Rack;

use App\Models\Product\ProductRack;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class AdminMasterProductRackIndex extends Component
{
    use WithPagination;
    #[Url(except: '')]
    public $search = '';

    public $perPage = 10;
    public $data_id;
    public $name;
    public $description;

    public function edit($id) {
        $productRack = ProductRack::findOrFail($id);
        $this->data_id = $productRack->id;
        $this->name = $productRack->name;
        $this->description = $productRack->description;
    }

    public function update() {
        $this->validate([
            'name' => 'required|max:255',
            'description' => 'nullable|max:255',
        ]);
        $productRack = ProductRack::findOrFail($this->data_id);
        $productRack->name = $this->name;
        $productRack->description = $this->description;
        $productRack->save();
        $this->reset();
        $this->dispatch('close-modal');
        $this->dispatch('alert', message: 'Data Berhasil Diubah');
    }

    public function delete($id) {
        $productRack = ProductRack::findOrFail($id);
        $productRack->delete();
        $this->dispatch('alert', message: 'Data Berhasil Dihapus');
    }

    public function closeModal($modalId)
    {
        $this->dispatch('close-modal', ['id' => $modalId]);
    }

    public function openModal($modalId)
    {
        $this->dispatch('open-modal', ['id' => $modalId]);
    }

    public function render()
    {
        $products = ProductRack::search($this->search)
        ->paginate($this->perPage);

        return view('livewire.admin.master.product.rack.admin-master-product-rack-index',[
            'products'=> $products,
        ])
        ->extends('layout.app')
        ->section('content');
    }
}
