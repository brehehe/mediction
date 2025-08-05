<?php

namespace App\Livewire\Queue;

use App\Models\Company\Company;
use App\Models\Location\Location;
use Livewire\Component;

class QueueIndex extends Component
{
    use \App\Traits\Company\CompanyTrait;

    public $selectedBranch = null;
    public $selectedPoly = null;

    public $companies = [];
    public $branches = [];
    public $polies = [];

    public function mount()
    {
        $this->companies = $this->getCompanyBranches(Company::orderBy('order', 'ASC')->first()?->id);
        $this->branches = $this->getBranches();
        // dd($this->branches);
    }

    public function selectBranch($branchId)
    {
        $this->selectedBranch = $branchId;
        $this->selectedPoly = null; // Reset poli selection when branch changes
    }

    public function selectPoly($polyId)
    {
        $this->selectedPoly = $polyId;
    }

    public function refreshQueue()
    {
        // Method to refresh queue data - can be enhanced with real data
        $this->dispatch('queueRefreshed');
    }

    protected $listeners = ['refreshQueue'];

    private function getBranches()
    {
        $this->branches = $locations = [];
        foreach ($this->companies ?? [] as $key => $company) {

            $this->branches[] = [
                'id' => $key + 1, // Assuming $key is the index for branch <ID></ID>
                'name' => $company?->name,
                'city' => $company?->city,
                'address' => $company?->companyDetail?->address,
                'phone' => $company?->phone,
                'image' => $company?->image,
                'hours' => $company?->hours,
                'distance' => $company?->distance,
                'specialties' => Location::where('company_id', $company?->id)->pluck('name')->toArray(),
                'current_queue' => 'OB12',
                'waiting_queue' => 12,
                'total_queue' => 22,
            ];
        }

        return $this->branches;
        // return [
        //     [
        //         'id' => 1,
        //         'name' => 'Klinik Sehat Mandiri Pusat',
        //         'city' => 'Jakarta Pusat',
        //         'address' => 'Jl. Sudirman No. 123, Jakarta Pusat',
        //         'phone' => '(021) 1234-5678',
        //         'image' => 'img/branch-1.jpg',
        //         'hours' => 'Senin - Sabtu: 08:00 - 20:00',
        //         'distance' => '2.5 km',
        //         'specialties' => ['Umum', 'Anak', 'Mata'],
        //         'total_queue' => 12,
        //         'current_queue' => 'A005',
        //         'waiting_queue' => 7
        //     ],
        //     [
        //         'id' => 2,
        //         'name' => 'Klinik Sehat Mandiri Selatan',
        //         'city' => 'Jakarta Selatan',
        //         'address' => 'Jl. Kemang Raya No. 456, Jakarta Selatan',
        //         'phone' => '(021) 2345-6789',
        //         'image' => 'img/branch-2.jpg',
        //         'hours' => 'Senin - Sabtu: 08:00 - 20:00',
        //         'distance' => '3.8 km',
        //         'specialties' => ['Umum', 'Jantung', 'Bedah'],
        //         'total_queue' => 8,
        //         'current_queue' => 'B003',
        //         'waiting_queue' => 5
        //     ],
        //     [
        //         'id' => 3,
        //         'name' => 'Klinik Sehat Mandiri Utara',
        //         'city' => 'Jakarta Utara',
        //         'address' => 'Jl. Pantai Indah No. 789, Jakarta Utara',
        //         'phone' => '(021) 3456-7890',
        //         'image' => 'img/branch-3.jpg',
        //         'hours' => 'Senin - Sabtu: 08:00 - 20:00',
        //         'distance' => '5.2 km',
        //         'specialties' => ['Umum', 'Kulit', 'THT'],
        //         'total_queue' => 15,
        //         'current_queue' => 'C007',
        //         'waiting_queue' => 8
        //     ]
        // ];
    }

    private function getPolies($branchId = null)
    {
        // $polies = [
        //     1 => [ // Branch 1 - Pusat
        //         [
        //             'id' => 1,
        //             'name' => 'Poli Umum',
        //             'description' => 'Pemeriksaan kesehatan umum',
        //             'icon' => 'fas fa-user-md',
        //             'current_queue' => 'A005',
        //             'waiting_count' => 3,
        //             'served_today' => 12,
        //             'doctor' => 'Dr. Ahmad Santoso'
        //         ],
        //         [
        //             'id' => 2,
        //             'name' => 'Poli Anak',
        //             'description' => 'Pemeriksaan kesehatan anak',
        //             'icon' => 'fas fa-baby',
        //             'current_queue' => 'A002',
        //             'waiting_count' => 2,
        //             'served_today' => 8,
        //             'doctor' => 'Dr. Sari Wulandari'
        //         ],
        //         [
        //             'id' => 3,
        //             'name' => 'Poli Mata',
        //             'description' => 'Pemeriksaan mata',
        //             'icon' => 'fas fa-eye',
        //             'current_queue' => 'A001',
        //             'waiting_count' => 2,
        //             'served_today' => 6,
        //             'doctor' => 'Dr. Budi Hartono'
        //         ]
        //     ],
        //     2 => [ // Branch 2 - Selatan
        //         [
        //             'id' => 4,
        //             'name' => 'Poli Umum',
        //             'description' => 'Pemeriksaan kesehatan umum',
        //             'icon' => 'fas fa-user-md',
        //             'current_queue' => 'B003',
        //             'waiting_count' => 2,
        //             'served_today' => 9,
        //             'doctor' => 'Dr. Maria Sari'
        //         ],
        //         [
        //             'id' => 5,
        //             'name' => 'Poli Jantung',
        //             'description' => 'Pemeriksaan jantung',
        //             'icon' => 'fas fa-heartbeat',
        //             'current_queue' => 'B001',
        //             'waiting_count' => 3,
        //             'served_today' => 5,
        //             'doctor' => 'Dr. Andi Wijaya'
        //         ]
        //     ],
        //     3 => [ // Branch 3 - Utara
        //         [
        //             'id' => 6,
        //             'name' => 'Poli Umum',
        //             'description' => 'Pemeriksaan kesehatan umum',
        //             'icon' => 'fas fa-user-md',
        //             'current_queue' => 'C007',
        //             'waiting_count' => 4,
        //             'served_today' => 11,
        //             'doctor' => 'Dr. Lina Kusuma'
        //         ],
        //         [
        //             'id' => 7,
        //             'name' => 'Poli Kulit',
        //             'description' => 'Pemeriksaan kulit',
        //             'icon' => 'fas fa-hand-paper',
        //             'current_queue' => 'C002',
        //             'waiting_count' => 2,
        //             'served_today' => 7,
        //             'doctor' => 'Dr. Rina Sari'
        //         ],
        //         [
        //             'id' => 8,
        //             'name' => 'Poli THT',
        //             'description' => 'Pemeriksaan THT',
        //             'icon' => 'fas fa-head-side-mask',
        //             'current_queue' => 'C001',
        //             'waiting_count' => 2,
        //             'served_today' => 4,
        //             'doctor' => 'Dr. Hendra Putra'
        //         ]
        //     ]
        // ];

        // return $branchId ? ($polies[$branchId] ?? []) : [];
    }

    public function render()
    {
        $branches = $this->getBranches();
        $selectedBranchData = null;

        if ($this->selectedBranch) {
            foreach ($branches as $branch) {
                if ($branch['id'] == $this->selectedBranch) {
                    $selectedBranchData = $branch;
                    break;
                }
            }
        }

        return view('livewire.queue.queue-index', [
            // 'branches' => $branches,
            // 'polies' => $this->getPolies($this->selectedBranch),
            'selectedBranchData' => $selectedBranchData
        ])->extends('layout.queue.app');
    }
}
