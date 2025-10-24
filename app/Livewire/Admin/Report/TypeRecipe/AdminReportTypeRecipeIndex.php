<?php

namespace App\Livewire\Admin\Report\TypeRecipe;

use App\Models\MedicineType\MedicineType;
use App\Models\Transaction\TransactionRecipe;
use App\Models\User;
use Livewire\Component;

class AdminReportTypeRecipeIndex extends Component
{
    public $start_date, $end_date, $patients = [], $patient_id, $medicine_types = [], $medicine_type_id;

    public function mount()
    {
        $this->patients = User::role(['Pasien'])->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $this->medicine_types = MedicineType::select('id', 'name')->get()->pluck('name', 'id')->toArray();
    }

    public function render()
    {
        $transactionRecipes = TransactionRecipe::query();

        if ($this->start_date && $this->end_date) {
            $transactionRecipes->whereBetween('created_at', [$this->start_date, $this->end_date]);
        }

        $transactionRecipes->when(
            $this->patient_id,
            fn($query) =>
            $query->where('patient_id', $this->patient_id)
        );

        $transactionRecipes->when(
            $this->medicine_type_id,
            fn($query) =>
            $query->where('medicine_type_id', $this->medicine_type_id)
        );

        $total = (clone $transactionRecipes)->count();
        $totalSum = number_format((clone $transactionRecipes)->sum('price_service_one'), 0, ',', '.');
        $transactionRecipes = $transactionRecipes->paginate(10);

        return view('livewire.admin.report.type-recipe.admin-report-type-recipe-index', [
            'transactionRecipes' => $transactionRecipes,
            'total' => $total,
            'totalSum' => $totalSum,
        ])
            ->extends('layout.app')
            ->section('content');
    }
}
