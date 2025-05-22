<?php

namespace App\Livewire\Admin\Sale\Pos\Detail;

use App\Helpers\AlertHelper;
use App\Models\Branch\Branch;
use App\Models\Company\Company;
use App\Models\Product\Product;
use App\Models\Product\ProductPrice;
use App\Models\Product\ProductStock;
use App\Models\Transaction\Transaction;
use App\Models\Transaction\TransactionDetail;
use App\Traits\Product\ProductTrait;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Component;
use Illuminate\Support\Str;

class AdminSalePosDetailIndex extends Component
{
    use ProductTrait;
    protected $queryString = [
        'pageProduct' => ['except' => 1], // Ini akan menghapus ?pageProduct=1 dari URL
        'searchProduct' => ['except' => ''],
    ];
    public $searchProduct = '';
    public $perPageProduct = 5;
    public $transaction_id;
    public $search_sku;
    public $transaction_details = [], $discount, $discount_type;

    public function mount()
    {
        if (session()->has('saved')) {
            AlertHelper::success(session('saved.title'), session('saved.text'));
            session()->forget('saved');

            return;
        }

        $transaction_id = Session::get('transaction_id');

        if ($transaction_id) {
            $transaction = Transaction::find($transaction_id);

            if ($transaction) {
                $this->transaction_id = $transaction_id;
                $this->discount_type = $transaction->discount_type ?? 'rupiah';
                $this->discount =$this->discount_type == 'rupiah' ? number_format($transaction->discount,0,',','.') : Str::replace(',','.', $transaction->discount);
    
                $this->details();
            } else {
                return redirect()->route('user.sale.pos');
            }
        } else {
            return redirect()->route('user.sale.pos');
        }
    }

    public function updatedDiscountType() {
        $this->discount = 0;
        $this->updateTotal();
    }

    public function updatedDiscount() {
        if ($this->discount_type == 'percentage') {
            $discount = Str::replace(',','.', $this->discount);
            $this->discount = $discount <= 0 ? 0 : ($discount > 100 ? 100 : $discount);
        } else {
            $this->discount = intval(str_replace('.', '', $this->discount));
        }

        $this->updateTotal();
    }

    public function updatedSearchSku()
    {
        $this->search_sku = ltrim($this->search_sku);

        $this->choiceProductChange();
    }

    public function choiceProductChange()
    {
        $product = Product::where('sku_number', $this->search_sku)->first();

        if ($product) {
            $this->reset('search_sku');

            $productStock = ProductStock::where('product_id', $product->id)
                ->where('company_id', auth()->user()->company_id)
                ->where('branch_id', Branch::where('company_id', auth()->user()->company_id)->first()->id)
                ->first();

            if (!$productStock || $productStock->quantity <= 0) {
                return AlertHelper::error('Gagal', 'Stok produk tidak ditemukan atau stok kosong.');
            }

            $productPrice = ProductPrice::where('product_id', $product->id)
                ->where('company_id', auth()->user()->company_id)
                ->where('branch_id', Branch::where('company_id', auth()->user()->company_id)->first()->id)
                ->where('is_updated', true)
                ->first();

            if (!$productPrice) {
                return AlertHelper::error('Gagal', 'Harga produk tidak ditemukan.');
            }

            $transactionItem = TransactionDetail::where('transaction_id', $this->transaction_id)
                ->where('product_id', $product->id)
                ->first();

            if ($transactionItem) {
                $transactionItem->increment('quantity', 1);
                $transactionItem->price = $productPrice->price;
                $transactionItem->sub_total_price = $productPrice->price * $transactionItem->quantity;

                $transactionItem->save();
            } else {
                TransactionDetail::create([
                    'transaction_id' => $this->transaction_id,
                    'product_id' => $product->id,
                    'quantity' => 1,
                    'price' => $productPrice->price,
                    'sub_total_price' => $productPrice->price,
                ]);
            }

            $this->details();
            $this->updateTotal();
            return AlertHelper::success('Berhasil', 'Produk berhasil ditambahkan ke keranjang.');
        } else {
            return AlertHelper::error('Gagal', 'Produk tidak ditemukan.');
        }
    }

    public function updatedTransactionDetails() {
        foreach ($this->transaction_details as $key => $value) {

            $productStock = ProductStock::where('product_id', $value['product_id'])
            ->where('company_id', auth()->user()->company_id)
            ->where('branch_id', Branch::where('company_id', auth()->user()->company_id)->first()->id)
            ->first();

            if (!$productStock || $productStock->quantity <= 0) {
                $value['quantity'] = $productStock->quantity;
                $this->transaction_details[$key]['quantity'] = $productStock->quantity;

                return AlertHelper::error('Gagal', 'Stok produk tidak ditemukan atau stok kosong.');
            } elseif ($productStock->quantity < $value['quantity']) {
                $value['quantity'] = $productStock->quantity;
                $this->transaction_details[$key]['quantity'] = $productStock->quantity;

                AlertHelper::error('Gagal', 'Stok produk tidak mencukupi.');
            } elseif ($value['quantity'] <= 0) {
                $value['quantity'] = 1;
                $this->transaction_details[$key]['quantity'] = 1;

                AlertHelper::error('Gagal', 'Jumlah produk tidak boleh kurang dari 1.');
            }

            $transactionDetail = TransactionDetail::find($value['id']);

            if ($transactionDetail) {
                $transactionDetail->quantity = $value['quantity'];
                $transactionDetail->sub_total_price = $transactionDetail->price * $value['quantity'];
                $transactionDetail->save();
            }
        }

        $this->details();
        $this->updateTotal();
        $this->closeModal();

    }

    public function details() {
        $this->transaction_details = [];

        $transactionDetails = TransactionDetail::where('transaction_id', $this->transaction_id)
            ->orderBy('order', 'asc')
            ->get();

            foreach ($transactionDetails as $key => $transactionDetail) {
                $this->transaction_details[] = [
                    'id' => $transactionDetail->id,
                    'product_id' => $transactionDetail->product_id,
                    'product_name' => $transactionDetail->product->name,
                    'quantity' => $transactionDetail->quantity,
                    'price' => $transactionDetail->price,
                    'sub_total_price' => $transactionDetail->sub_total_price,
                ];
            }
    }

    public function updateQuantity($transactionDetailId, $quantity)
    {
        $transactionDetail = TransactionDetail::find($transactionDetailId);

        if (!$transactionDetail) {
            return AlertHelper::error('Gagal', 'Detail transaksi tidak ditemukan.');
        }

        $productStock = ProductStock::where('product_id', $transactionDetail->product_id)
            ->where('company_id', auth()->user()->company_id)
            ->where('branch_id', Branch::where('company_id', auth()->user()->company_id)->first()->id)
            ->first();

        if ($quantity === 'decrement') {

            if (!$productStock || $productStock->quantity <= 0) {
                $transactionDetail->quantity = 1;
                $transactionDetail->save();

                return AlertHelper::error('Gagal', 'Stok produk tidak ditemukan atau stok kosong.');
            }

            if ($transactionDetail->quantity <= 1) {
                $transactionDetail->quantity = 1;
                $transactionDetail->save();

                return AlertHelper::error('Gagal', 'Jumlah produk tidak boleh kurang dari 1.');
            }

            $transactionDetail->decrement('quantity');
        }


        if ($quantity === 'increment') {
            if ($productStock->quantity <= $transactionDetail->quantity) {
                $transactionDetail->quantity = $productStock->quantity;
            } else {
                $transactionDetail->increment('quantity');
            }
        }

        $transactionDetail->sub_total_price = $transactionDetail->price * $transactionDetail->quantity;
        $transactionDetail->save();

        $this->details();
        $this->updateTotal();
    }

    public function confirmSaveTransaction($type) {
        $saveFunction = $type == 'draft' ? 'saveDraft' : 'saveTransaction';

        return AlertHelper::confirmSave($saveFunction,"Apakah Anda yakin ingin menyimpan transaksi ".Str::title($type)." ini?");
    }

    public function saveDraft() {
        $transaction = Transaction::find($this->transaction_id);

        if ($transaction) {
            $transaction->status = 'draft';
            $transaction->save();

            AlertHelper::success('Berhasil', 'Transaksi berhasil disimpan sebagai draft.');
            return redirect()->route('user.sale.pos');
        } else {
            AlertHelper::error('Gagal', 'Transaksi tidak ditemukan.');
            return redirect()->route('user.sale.pos');
        }
    }
        public function updateTotal()
    {
        $transaction = Transaction::find($this->transaction_id);

        if ($transaction) {
            $total = TransactionDetail::where('transaction_id', $this->transaction_id)
                ->sum('sub_total_price');

            $transaction->sub_total_price = $total;

            // Hitung diskon
            if ($total >= 1) {
                if ($this->discount_type == 'percentage') {
                    $transaction->discount = Str::replace(',', '.', $this->discount);
                    $transaction->discount_value = ($total * $transaction->discount) / 100;
                } else {
                    $discount = intval(str_replace('.', '', $this->discount));
                    $discount = $total < $discount ? $total : $discount;
                    $transaction->discount = $discount;
                    $transaction->discount_value = $discount;
                }
            } else {
                $transaction->discount = 0;
                $transaction->discount_type = 'rupiah';
                $transaction->discount_value = 0;
            }

            $this->discount = $this->discount_type == 'rupiah'
                ? number_format($transaction->discount, 0, ',', '.')
                : Str::replace(',', '.', $this->discount);

            $transaction->discount_type = $this->discount_type;

            // Set sub_total_price_before_rounding
            $total = $transaction->sub_total_price_before_rounding = $total;

            // Hitung grand total sebelum pembulatan
            $grandTotal = $total - $transaction->discount_value;

            // Pembulatan
            $rounding = 0;
            $roundedTotal = 0;
            $remainder = 0;

            if ($grandTotal <= 0) {
                $roundedTotal = 0;
                $rounding = -$grandTotal;
                $remainder = 0;
            } else {
                $remainder = $grandTotal % 1000;

                if ($remainder < 250) {
                    $roundedTotal = $grandTotal - $remainder;
                    $rounding = -$remainder;
                } elseif ($remainder < 750) {
                    $roundedTotal = $grandTotal - $remainder + 500;
                    $rounding = 500 - $remainder;
                } else {
                    $roundedTotal = $grandTotal - $remainder + 1000;
                    $rounding = 1000 - $remainder;
                }
            }

            $transaction->rounding = $rounding;
            $transaction->grand_total_price = $roundedTotal;
            $transaction->rounding_remainder = $remainder; // ✅ disimpan di field baru

            $transaction->save();
        }
    }

    public function confirmDeleteTransactionDetail($transactionDetailId)
    {
        return AlertHelper::confirmDelete('deleteTransactionDetail','Apakah Anda yakin ingin menghapus item ini?', $transactionDetailId);
    }

    public function deleteTransactionDetail($transactionDetailId)
    {
        $transactionDetail = TransactionDetail::find($transactionDetailId[0]);

        if ($transactionDetail) {
            $transactionDetail->delete();
            $this->details();
            $this->updateTotal();
            AlertHelper::success('Berhasil', 'Item berhasil dihapus dari keranjang.');
        } else {
            AlertHelper::error('Gagal', 'Item tidak ditemukan.');
        }
    }

    public function confirmResetTransaction()
    {
        return AlertHelper::confirmDelete('resetTransaction','Apakah Anda yakin ingin mereset transaksi ini?', $this->transaction_id);
    }

    public function resetTransaction()
    {
        $transaction = Transaction::find($this->transaction_id);

        if ($transaction) {
            $transaction->sub_total_price = 0;
            $transaction->discount = 0;
            $transaction->discount_value = 0;
            $transaction->discount_type = 'rupiah';
            $transaction->grand_total_price = 0;
            $transaction->payment_amount = 0;
            $transaction->payment_change = 0;
            $transaction->remaining_bill = 0;
            $transaction->rounding = 0;
            $transaction->rounding_remainder = 0; // ✅ disimpan di field baru
            $transaction->save();
            $transaction->transactionPayments()->delete();
            $transaction->transactionDetails()->delete();
            $this->details();
            $this->updateTotal();
            AlertHelper::success('Berhasil', 'Transaksi berhasil direset.');
        } else {
            AlertHelper::error('Gagal', 'Transaksi tidak ditemukan.');
        }
    }

    public function openModal()
    {
        $this->dispatch('open-modal',['id'=>'modalProduct']);
    }

    public function closeModal()
    {
        $this->reset('searchProduct');
        $this->resetPage('pageProduct');
        $this->dispatch('close-modal',['id'=>'modalProduct']);
    }

    public function getProduct($product_id) {
        $product = Product::find($product_id);
        $this->search_sku = $product->sku_number;
        $this->choiceProductChange();
    }

    public function updatedSearchProduct()
    {
        $this->resetPage('pageProduct');
    }

    public function updatedPerPageProduct()
    {
        $this->resetPage('pageProduct');
    }

    public function render()
    {
        $products = Product::search($this->searchProduct)
            ->select('id', 'sku_number', 'name', 'description', 'company_id')
            ->with('company:id,name','productStock:id,product_id,quantity','productPrice:id,product_id,price,recipe');

        $company = Company::where('id', Auth::user()->company_id)->first();

        if (! $company->is_main) {
            $products->where('company_id', $company->id);
        }

        return view('livewire.admin.sale.pos.detail.admin-sale-pos-detail-index', [
            'transaction'=>Transaction::find($this->transaction_id),
            'products'=>$products->orderBy('name', 'asc')->paginate($this->perPageProduct, ['*'], 'pageProduct'),
        ])
        ->extends('layout.pos.app')
        ->section('content');
    }
}
