<?php

namespace App\Livewire\Admin\Hr\Monitoring;

use Livewire\Component;
use App\Models\Attendance;
use Livewire\WithPagination;

class AdminHrAttendanceMonitorIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $filterStatus = 'all';

    public function updatingSearch()
    {
        $this->resetPage();
    }
    
    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function render()
    {
        $attendances = Attendance::with('user')
            ->whereHas('user', function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->when($this->filterStatus !== 'all', function ($query) {
                $query->where('status', $this->filterStatus);
            })
            ->latest('date')
            ->paginate($this->perPage);

        return view('livewire.admin.hr.monitoring.admin-hr-attendance-monitor-index', [
            'attendances' => $attendances
        ])->extends('layout.app')
            ->section('content');
    }
}
