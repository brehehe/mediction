<?php

namespace App\Livewire\Admin\Promotion\Show;

use App\Models\Promotion\PromotionEvent;
use App\Services\Promotion\PromotionService;
use Livewire\Component;

class AdminPromotionShowIndex extends Component
{
    public PromotionEvent $promotion;
    public $analytics;

    public function mount($id)
    {
        $this->promotion = PromotionEvent::with(['usageHistories.customer'])->findOrFail($id);
        $this->loadAnalytics();
    }

    public function loadAnalytics()
    {
        $promotionService = new PromotionService();
        $this->analytics = $promotionService->getPromotionAnalytics($this->promotion->id);
    }

    public function toggleStatus()
    {
        $this->promotion->update(['is_active' => !$this->promotion->is_active]);
        $this->promotion->refresh();

        $this->dispatch('promotion-updated', [
            'message' => 'Status promosi berhasil diubah',
            'type' => 'success'
        ]);
    }

    public function duplicatePromotion()
    {
        try {
            $promotionService = new PromotionService();
            $newPromotion = $promotionService->clonePromotion($this->promotion->id);

            return redirect()->route('user.promotion.edit', $newPromotion->id);
        } catch (\Exception $e) {
            $this->dispatch('promotion-error', [
                'message' => 'Gagal menduplikasi promosi: ' . $e->getMessage(),
                'type' => 'error'
            ]);
        }
    }

    public function render()
    {
        return view('livewire.admin.promotion.show.admin-promotion-show-index')
            ->extends('layout.app')
            ->section('content');
    }
}
