<?php

namespace App\Livewire\Admin\Promotion\Create;

use App\Models\Promotion\Promotion;
use App\Models\Company\Company;
use App\Models\User;
use App\Helpers\AlertHelper;
use App\Helpers\PromotionHelper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithFileUploads;
use Carbon\Carbon;

class AdminPromotionCreateIndex extends Component
{
    use WithFileUploads;

    // Form fields matching database schema
    public $promotion_id;
    public $name = '';
    public $code = '';
    public $description = '';
    public $promotion_scope = 'public';
    public $type = 'percentage';
    public $promotion_type = 'persen';
    public $promotion_value;
    public $max_discount;
    public $minimum_purchase = 0;
    public $maximum_purchase;
    public $buy_quantity;
    public $get_quantity;
    public $start_date = '';
    public $end_date = '';
    public $start_time = '';
    public $end_time = '';
    public $total_quota = 0;
    public $quota_per_user = 0;
    public $is_unlimited = false;
    public $is_active = true;
    public $is_stackable = false;
    public $is_auto_apply = false;
    public $applicable_days = [];
    public $user_types = [];
    public $user_ids = [];
    public $product_ids = [];
    public $company_ids = [];
    public $exclude_product_ids = [];
    public $terms_conditions = [];
    public $image;
    public $banner_text = '';
    public $priority = 0;

    // UI State properties
    public $showUserSelector = false;
    public $showProductSelector = false;
    public $userSearch = '';
    public $productSearch = '';
    public $product_selection_mode = 'all';
    public $company_targeting_mode = 'all';

    // Options arrays
    public $scopeOptions = [];
    public $promotionTypes = [];
    public $dayOptions = [];
    public $userTypeOptions = [];
    public $availableUsers = [];
    public $availableProducts = [];
    public $availableCompanies = [];

    protected $rules = [
        'name' => 'required|string|max:255',
        'code' => 'required|string|max:50',
        'description' => 'nullable|string',
        'promotion_scope' => 'required|in:private,public,bundle',
        'type' => 'required|in:percentage,fixed_amount,buy_x_get_y,free_shipping,bundle,cashback,loyalty_points,minimum_purchase_discount,category_discount,first_time_buyer',
        'promotion_type' => 'required|in:persen,rupiah',
        'promotion_value' => 'required|numeric|min:0',
        'max_discount' => 'nullable|numeric|min:0',
        'minimum_purchase' => 'nullable|numeric|min:0',
        'maximum_purchase' => 'nullable|numeric|min:0',
        'buy_quantity' => 'nullable|integer|min:1',
        'get_quantity' => 'nullable|integer|min:1',
        'start_date' => 'nullable|date',
        'end_date' => 'nullable|date|after_or_equal:start_date',
        'start_time' => 'nullable',
        'end_time' => 'nullable',
        'total_quota' => 'nullable|integer|min:0',
        'quota_per_user' => 'nullable|integer|min:0',
        'priority' => 'nullable|integer|min:0',
        'banner_text' => 'nullable|string|max:255',
        'image' => 'nullable|image|max:2048',
    ];

    public function mount($id = null)
    {
        $this->promotion_id = $id;
        $this->initializeOptions();

        if ($id) {
            $this->loadPromotion($id);
        } else {
            $this->generateCode();
        }
    }

    public function initializeOptions()
    {
        $this->scopeOptions = [
            'public' => 'Publik',
            'private' => 'Privat',
            'bundle' => 'Bundle'
        ];

        $this->promotionTypes = [
            'percentage' => 'Diskon Persentase',
            'fixed_amount' => 'Diskon Nominal',
            'buy_x_get_y' => 'Beli X Dapat Y',
            'free_shipping' => 'Gratis Ongkir',
            'bundle' => 'Paket Bundle',
            'cashback' => 'Cashback',
            'loyalty_points' => 'Poin Loyalitas',
            'minimum_purchase_discount' => 'Diskon Minimal Pembelian',
            'category_discount' => 'Diskon Kategori',
            'first_time_buyer' => 'Diskon Pembeli Pertama'
        ];

        $this->dayOptions = [
            'monday' => 'Senin',
            'tuesday' => 'Selasa',
            'wednesday' => 'Rabu',
            'thursday' => 'Kamis',
            'friday' => 'Jumat',
            'saturday' => 'Sabtu',
            'sunday' => 'Minggu'
        ];

        // Load user types, users, products, companies from database
        $this->loadUserTypes();
        $this->loadUsers();
        $this->loadProducts();
        $this->loadCompanies();
    }

    public function loadUserTypes()
    {
        try {
            // Load user types from database - adjust based on your user type model
            $this->userTypeOptions = [
                '1' => 'Admin',
                '2' => 'Customer',
                '3' => 'Vendor',
                '4' => 'Staff'
            ];
        } catch (\Exception $e) {
            Log::error('Error loading user types: ' . $e->getMessage());
            $this->userTypeOptions = [];
        }
    }

    public function loadUsers()
    {
        try {
            $users = User::select('id', 'name', 'email')
                ->when($this->userSearch, function ($query) {
                    $query->where('name', 'like', '%' . $this->userSearch . '%')
                        ->orWhere('email', 'like', '%' . $this->userSearch . '%');
                })
                ->limit(50)
                ->get();

            $this->availableUsers = $users->mapWithKeys(function ($user) {
                return [$user->id => $user->name . ' (' . $user->email . ')'];
            })->toArray();
        } catch (\Exception $e) {
            Log::error('Error loading users: ' . $e->getMessage());
            $this->availableUsers = [];
        }
    }

    public function loadProducts()
    {
        try {
            // Assuming you have a Product model - adjust as needed
            $this->availableProducts = [
                '1' => 'Produk A (SKU001)',
                '2' => 'Produk B (SKU002)',
                '3' => 'Produk C (SKU003)',
            ];
        } catch (\Exception $e) {
            Log::error('Error loading products: ' . $e->getMessage());
            $this->availableProducts = [];
        }
    }

    public function loadCompanies()
    {
        try {
            $companies = Company::select('id', 'name')->get();
            $this->availableCompanies = $companies->pluck('name', 'id')->toArray();
        } catch (\Exception $e) {
            Log::error('Error loading companies: ' . $e->getMessage());
            $this->availableCompanies = [];
        }
    }

    public function updatedUserSearch()
    {
        $this->loadUsers();
    }

    public function updatedProductSearch()
    {
        $this->loadProducts();
    }

    public function toggleUserSelector()
    {
        $this->showUserSelector = !$this->showUserSelector;
    }

    public function toggleProductSelector()
    {
        $this->showProductSelector = !$this->showProductSelector;
    }

    public function loadPromotion($id)
    {
        try {
            $promotion = Promotion::findOrFail($id);

            $this->name = $promotion->name;
            $this->code = $promotion->code;
            $this->description = $promotion->description;
            $this->promotion_scope = $promotion->promotion_scope;
            $this->type = $promotion->type;
            $this->promotion_type = $promotion->promotion_type;
            $this->promotion_value = $promotion->promotion_value;
            $this->max_discount = $promotion->max_discount;
            $this->minimum_purchase = $promotion->minimum_purchase;
            $this->maximum_purchase = $promotion->maximum_purchase;
            $this->buy_quantity = $promotion->buy_quantity;
            $this->get_quantity = $promotion->get_quantity;
            $this->start_date = $promotion->start_date ? $promotion->start_date->format('Y-m-d') : '';
            $this->end_date = $promotion->end_date ? $promotion->end_date->format('Y-m-d') : '';
            $this->start_time = $promotion->start_time ?: '';
            $this->end_time = $promotion->end_time ?: '';
            $this->total_quota = $promotion->total_quota;
            $this->quota_per_user = $promotion->quota_per_user;
            $this->is_unlimited = $promotion->is_unlimited;
            $this->is_active = $promotion->is_active;
            $this->is_stackable = $promotion->is_stackable;
            $this->is_auto_apply = $promotion->is_auto_apply;
            $this->applicable_days = $promotion->applicable_days ?? [];
            $this->user_types = $promotion->user_types ?? [];
            $this->user_ids = $promotion->user_ids ?? [];
            $this->product_ids = $promotion->product_ids ?? [];
            $this->company_ids = $promotion->company_ids ?? [];
            $this->exclude_product_ids = $promotion->exclude_product_ids ?? [];
            $this->terms_conditions = $promotion->terms_conditions ?? [];
            $this->banner_text = $promotion->banner_text;
            $this->priority = $promotion->priority;

            // Set UI state based on loaded data
            if (!empty($this->product_ids)) {
                $this->product_selection_mode = 'specific';
            } elseif (!empty($this->exclude_product_ids)) {
                $this->product_selection_mode = 'exclude';
            } else {
                $this->product_selection_mode = 'all';
            }

            if (!empty($this->company_ids)) {
                $this->company_targeting_mode = 'specific';
            } else {
                $this->company_targeting_mode = 'all';
            }
        } catch (\Exception $e) {
            Log::error('Error loading promotion: ' . $e->getMessage());
            AlertHelper::error('Gagal', 'Promosi tidak ditemukan.');
            return redirect()->route('admin.promotion.index');
        }
    }

    public function generateCode()
    {
        $this->code = 'PROMO' . strtoupper(uniqid());
    }

    public function addTermCondition()
    {
        $this->terms_conditions[] = '';
    }

    public function removeTermCondition($index)
    {
        unset($this->terms_conditions[$index]);
        $this->terms_conditions = array_values($this->terms_conditions);
    }

    public function save()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            $data = [
                'name' => $this->name,
                'code' => $this->code,
                'description' => $this->description,
                'promotion_scope' => $this->promotion_scope,
                'type' => $this->type,
                'promotion_type' => $this->promotion_type,
                'promotion_value' => $this->promotion_value,
                'max_discount' => $this->max_discount,
                'minimum_purchase' => $this->minimum_purchase ?: 0,
                'maximum_purchase' => $this->maximum_purchase,
                'buy_quantity' => $this->buy_quantity,
                'get_quantity' => $this->get_quantity,
                'start_date' => $this->start_date ? Carbon::parse($this->start_date) : null,
                'end_date' => $this->end_date ? Carbon::parse($this->end_date) : null,
                'start_time' => $this->start_time ?: null,
                'end_time' => $this->end_time ?: null,
                'total_quota' => $this->is_unlimited ? 0 : $this->total_quota,
                'quota_per_user' => $this->quota_per_user ?: 0,
                'is_unlimited' => $this->is_unlimited,
                'is_active' => $this->is_active,
                'is_stackable' => $this->is_stackable,
                'is_auto_apply' => $this->is_auto_apply,
                'applicable_days' => !empty($this->applicable_days) ? $this->applicable_days : null,
                'user_types' => !empty($this->user_types) ? $this->user_types : null,
                'user_ids' => !empty($this->user_ids) ? $this->user_ids : null,
                'product_ids' => $this->product_selection_mode === 'specific' && !empty($this->product_ids) ? $this->product_ids : null,
                'exclude_product_ids' => $this->product_selection_mode === 'exclude' && !empty($this->exclude_product_ids) ? $this->exclude_product_ids : null,
                'company_ids' => $this->company_targeting_mode === 'specific' && !empty($this->company_ids) ? $this->company_ids : null,
                'terms_conditions' => !empty($this->terms_conditions) ? array_filter($this->terms_conditions) : null,
                'banner_text' => $this->banner_text,
                'priority' => $this->priority ?: 0,
                'created_by' => Auth::user()->name,
                'updated_by' => Auth::user()->name,
                'company_id' => Auth::user()->company_id,
            ];

            // Handle image upload
            if ($this->image) {
                $imagePath = $this->image->store('promotions', 'public');
                $data['image'] = $imagePath;
            }

            if ($this->promotion_id) {
                $promotion = Promotion::findOrFail($this->promotion_id);
                $promotion->update($data);
                $message = 'Promosi berhasil diperbarui!';
            } else {
                Promotion::create($data);
                $message = 'Promosi berhasil dibuat!';
            }

            DB::commit();

            AlertHelper::success('Berhasil', $message);
            return redirect()->route('admin.promotion.index');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error saving promotion: ' . $e->getMessage());
            AlertHelper::error('Gagal', 'Terjadi kesalahan saat menyimpan promosi.');
        }
    }

    public function cancel()
    {
        return redirect()->route('admin.promotion.index');
    }

    public function render()
    {
        return view('livewire.admin.promotion.create.admin-promotion-create-index');
    }
}
