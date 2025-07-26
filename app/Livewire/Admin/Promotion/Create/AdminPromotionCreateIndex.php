<?php

namespace App\Livewire\Admin\Promotion\Create;

use App\Models\Promotion\PromotionEvent;
use App\Services\Promotion\PromotionService;
use App\Http\Requests\Promotion\StorePromotionRequest;
use Livewire\Component;
use Livewire\WithFileUploads;

class AdminPromotionCreateIndex extends Component
{
    use WithFileUploads;

    // Form fields
    public $name = '';
    public $code = '';
    public $description = '';
    public $type = 'percentage';
    public $start_date = '';
    public $end_date = '';
    public $discount_value = '';
    public $minimum_purchase = '';
    public $maximum_discount = '';
    public $usage_limit = '';
    public $usage_limit_per_customer = '';
    public $customer_type = 'all';
    public $customer_ids = [];
    public $applicable_to = 'all_products';
    public $product_ids = [];
    public $category_ids = [];
    public $service_ids = [];
    public $buy_quantity = '';
    public $get_quantity = '';
    public $get_product_id = '';
    public $bundle_products = [];
    public $bundle_price = '';
    public $auto_apply = false;
    public $is_featured = false;
    public $image;
    public $terms_conditions = [];
    public $is_active = true;

    // UI state
    public $showAdvancedSettings = false;
    public $showProductSelector = false;
    public $showCustomerSelector = false;

    protected $listeners = ['customerSelected', 'productSelected'];

    public function mount()
    {
        $this->start_date = now()->format('Y-m-d');
        $this->end_date = now()->addDays(30)->format('Y-m-d');
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:promotions,code',
            'description' => 'nullable|string|max:1000',
            'type' => 'required|in:percentage,fixed_amount,buy_x_get_y,free_shipping,bundle,cashback,loyalty_points',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'discount_value' => 'nullable|numeric|min:0',
            'minimum_purchase' => 'nullable|numeric|min:0',
            'maximum_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'usage_limit_per_customer' => 'nullable|integer|min:1|max:100',
            'customer_type' => 'required|in:all,new,existing,vip,specific',
            'applicable_to' => 'required|in:all_products,specific_products,categories,services',
            'auto_apply' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    public function updatedType()
    {
        $this->resetTypeSpecificFields();
    }

    public function updatedCustomerType()
    {
        if ($this->customer_type !== 'specific') {
            $this->customer_ids = [];
        }
    }

    public function updatedApplicableTo()
    {
        $this->product_ids = [];
        $this->category_ids = [];
        $this->service_ids = [];
    }

    public function addTerm()
    {
        $this->terms_conditions[] = '';
    }

    public function removeTerm($index)
    {
        unset($this->terms_conditions[$index]);
        $this->terms_conditions = array_values($this->terms_conditions);
    }

    public function addBundleProduct()
    {
        $this->bundle_products[] = [
            'product_id' => '',
            'quantity' => 1
        ];
    }

    public function removeBundleProduct($index)
    {
        unset($this->bundle_products[$index]);
        $this->bundle_products = array_values($this->bundle_products);
    }

    public function generateCode()
    {
        $this->code = 'PROMO' . strtoupper(\Str::random(6));
    }

    public function save()
    {
        $this->validate();

        try {
            $promotionService = new PromotionService();

            $data = [
                'name' => $this->name,
                'code' => $this->code,
                'description' => $this->description,
                'type' => $this->type,
                'start_date' => $this->start_date,
                'end_date' => $this->end_date,
                'discount_value' => $this->discount_value,
                'minimum_purchase' => $this->minimum_purchase,
                'maximum_discount' => $this->maximum_discount,
                'usage_limit' => $this->usage_limit,
                'usage_limit_per_customer' => $this->usage_limit_per_customer,
                'customer_type' => $this->customer_type,
                'customer_ids' => $this->customer_type === 'specific' ? $this->customer_ids : null,
                'applicable_to' => $this->applicable_to,
                'product_ids' => $this->applicable_to === 'specific_products' ? $this->product_ids : null,
                'category_ids' => $this->applicable_to === 'categories' ? $this->category_ids : null,
                'service_ids' => $this->applicable_to === 'services' ? $this->service_ids : null,
                'buy_quantity' => $this->type === 'buy_x_get_y' ? $this->buy_quantity : null,
                'get_quantity' => $this->type === 'buy_x_get_y' ? $this->get_quantity : null,
                'get_product_id' => $this->type === 'buy_x_get_y' ? $this->get_product_id : null,
                'bundle_products' => $this->type === 'bundle' ? $this->bundle_products : null,
                'bundle_price' => $this->type === 'bundle' ? $this->bundle_price : null,
                'auto_apply' => $this->auto_apply,
                'is_featured' => $this->is_featured,
                'is_active' => $this->is_active,
                'terms_conditions' => array_filter($this->terms_conditions),
                'company_id' => auth()->user()->company_id,
            ];

            // Handle image upload
            if ($this->image) {
                $data['image_path'] = $this->image->store('promotions', 'public');
            }

            $promotion = $promotionService->createPromotion($data);

            $this->dispatch('promotion-created', [
                'message' => 'Promosi berhasil dibuat',
                'type' => 'success'
            ]);

            return redirect()->route('user.promotion.show', $promotion->id);
        } catch (\Exception $e) {
            $this->dispatch('promotion-error', [
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'type' => 'error'
            ]);
        }
    }

    public function cancel()
    {
        return redirect()->route('user.promotion.index');
    }

    protected function resetTypeSpecificFields()
    {
        $this->buy_quantity = '';
        $this->get_quantity = '';
        $this->get_product_id = '';
        $this->bundle_products = [];
        $this->bundle_price = '';
    }

    public function render()
    {
        $promotionTypes = [
            'percentage' => 'Persentase (%)',
            'fixed_amount' => 'Nominal Tetap (Rp)',
            'buy_x_get_y' => 'Beli X Gratis Y',
            'free_shipping' => 'Gratis Ongkir',
            'bundle' => 'Paket Bundle',
            'cashback' => 'Cashback',
            'loyalty_points' => 'Poin Loyalitas'
        ];

        $customerTypes = [
            'all' => 'Semua Customer',
            'new' => 'Customer Baru',
            'existing' => 'Customer Lama',
            'vip' => 'Customer VIP',
            'specific' => 'Customer Tertentu'
        ];

        $applicableToOptions = [
            'all_products' => 'Semua Produk',
            'specific_products' => 'Produk Tertentu',
            'categories' => 'Kategori Tertentu',
            'services' => 'Layanan Tertentu'
        ];

        return view('livewire.admin.promotion.create.admin-promotion-create-index', [
            'promotionTypes' => $promotionTypes,
            'customerTypes' => $customerTypes,
            'applicableToOptions' => $applicableToOptions,
        ])->extends('layout.app')->section('content');
    }
}
