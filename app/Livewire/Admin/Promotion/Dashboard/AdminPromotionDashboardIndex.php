<?php

namespace App\Livewire\Admin\Promotion\Dashboard;

use App\Livewire\Promotion\PromotionDashboard;
use Livewire\Component;

class AdminPromotionDashboardIndex extends Component
{
    public function render()
    {
        return view('livewire.admin.promotion.dashboard.admin-promotion-dashboard-index')
            ->extends('layout.app')
            ->section('content');
    }
}
