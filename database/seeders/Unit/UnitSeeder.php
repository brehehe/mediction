<?php

namespace Database\Seeders\Unit;

use App\Models\Master\CodeSystem\MedicationRequest\MasterMedicationRequestOrderableDrugForm;
use App\Models\Unit\Unit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $units = [
        //     // Satuan Berat
        //     ['name' => 'Kilogram', 'description' => 'Satuan untuk mengukur berat (kg)'],
        //     ['name' => 'Gram', 'description' => 'Satuan kecil untuk berat (g)'],
        //     ['name' => 'Miligram', 'description' => 'Satuan sangat kecil untuk berat (mg)'],

        //     // Satuan Volume
        //     ['name' => 'Liter', 'description' => 'Satuan untuk mengukur volume cairan (L)'],
        //     ['name' => 'Mililiter', 'description' => 'Satuan kecil untuk volume cairan (mL)'],

        //     // Satuan Panjang
        //     ['name' => 'Meter', 'description' => 'Satuan untuk mengukur panjang (m)'],
        //     ['name' => 'Sentimeter', 'description' => 'Satuan kecil untuk panjang (cm)'],
        //     ['name' => 'Milimeter', 'description' => 'Satuan lebih kecil untuk panjang (mm)'],

        //     // Satuan Jumlah
        //     ['name' => 'Pcs', 'description' => 'Satuan umum untuk barang dalam jumlah satuan (pieces)'],
        //     ['name' => 'Lembar', 'description' => 'Satuan untuk benda tipis seperti kertas atau kain'],
        //     ['name' => 'Butir', 'description' => 'Satuan untuk benda kecil seperti obat atau telur'],
        //     ['name' => 'Pasang', 'description' => 'Satuan untuk dua benda yang berpasangan seperti sepatu'],

        //     // Satuan Pengemasan
        //     ['name' => 'Dus', 'description' => 'Satuan pengemasan dalam bentuk kotak atau kardus'],
        //     ['name' => 'Box', 'description' => 'Satuan pengemasan umum dalam bentuk kotak'],
        //     ['name' => 'Pack', 'description' => 'Satuan kemasan, biasanya berisi beberapa item'],
        //     ['name' => 'Sachet', 'description' => 'Satuan kecil dalam kemasan sekali pakai'],
        //     ['name' => 'Botol', 'description' => 'Satuan cairan dalam wadah botol'],
        //     ['name' => 'Kaleng', 'description' => 'Satuan dalam wadah kaleng'],
        //     ['name' => 'Tube', 'description' => 'Satuan dalam kemasan berbentuk tabung'],

        //     // Satuan Medis & Farmasi
        //     ['name' => 'Tablet', 'description' => 'Satuan padat untuk obat'],
        //     ['name' => 'Kapsul', 'description' => 'Satuan obat dalam bentuk kapsul'],
        //     ['name' => 'Strip', 'description' => 'Satuan kemasan beberapa tablet/kapsul'],
        //     ['name' => 'Ampul', 'description' => 'Satuan cairan suntik dalam wadah kaca kecil'],
        //     ['name' => 'Vial', 'description' => 'Satuan cairan suntik dalam wadah botol kecil'],
        //     ['name' => 'Syringe', 'description' => 'Satuan suntikan medis'],
        //     ['name' => 'Dosis', 'description' => 'Satuan pemberian obat berdasarkan takaran'],

        //     // Lain-lain
        //     ['name' => 'Kotak', 'description' => 'Satuan kemasan dalam bentuk kotak'],
        //     ['name' => 'Karung', 'description' => 'Satuan besar dalam bentuk karung (biasanya untuk bahan pokok)'],
        //     ['name' => 'Roll', 'description' => 'Satuan untuk barang yang digulung seperti kain atau kertas'],
        //     ['name' => 'Galon', 'description' => 'Satuan volume besar, biasanya untuk air minum'],
        // ];

        // foreach ($units as $unit) {
        //     Unit::create($unit);
        // }

        $master_medication_request_orderable_drug_forms = MasterMedicationRequestOrderableDrugForm::orderBy('code')
            ->select('code', 'display')
            ->get() 
            ->pluck('display', 'code')->toArray();

        foreach ($master_medication_request_orderable_drug_forms as $code => $display) {
            Unit::create([
                'name' => $code,
                'code' => $code,
                'description' => "Unit for {$display}",
            ]);
        }
    }
}
