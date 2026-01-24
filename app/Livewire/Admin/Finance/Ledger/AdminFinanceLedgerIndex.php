<?php

namespace App\Livewire\Admin\Finance\Ledger;

use App\Models\Account\Account;
use App\Models\Account\AccountTransaction;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;

class AdminFinanceLedgerIndex extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
    ];
    public $search = '';
    public $perPage = 5;
    public $start_date;
    public $end_date;
    public $account_id;

    public $accounts = [];

    public function mount()
    {
        $this->accounts = Account::where('company_id', auth()->user()->company_id)
            ->orderBy('code', 'asc')
            ->get()
            ->pluck('name', 'id')
            ->toArray();

        $this->start_date = now()->startOfMonth()->toDateString();
        $this->end_date = now()->endOfMonth()->toDateString();
    }

    public function hydrate()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->start_date = now()->startOfMonth()->toDateString();
        $this->end_date = now()->endOfMonth()->toDateString();
        $this->account_id = null;
        $this->search = '';
        $this->resetPage();
    }

    private function getBaseQuery()
    {
        $query = AccountTransaction::where('company_id', auth()->user()->company_id)
            ->search($this->search)
            ->select([
                'id',
                'description',
                'date',
                'debit',
                'credit',
                'account_id',
                'journal_id',
                'journal_item_id'
            ])
            ->with(['account', 'journal', 'journalItem'])
            ->orderBy('date', 'desc');

        if ($this->start_date && $this->end_date) {
            $query->whereBetween('date', [$this->start_date, $this->end_date]);
        }

        if ($this->account_id) {
            $query->where('account_id', $this->account_id);
        }

        return $query;
    }

    #[Computed]
    public function totalTransactions()
    {
        return $this->getBaseQuery()->count();
    }

    #[Computed]
    public function totalDebit()
    {
        return $this->getBaseQuery()->sum('debit') ?? 0;
    }

    #[Computed]
    public function totalCredit()
    {
        return $this->getBaseQuery()->sum('credit') ?? 0;
    }

    #[Computed]
    public function balance()
    {
        return $this->totalDebit - $this->totalCredit;
    }

    public function render()
    {
        return view('livewire.admin.finance.ledger.admin-finance-ledger-index', [
            'accountTransactions' => $this->getBaseQuery()->paginate($this->perPage),
        ])
            ->extends('layout.app')
            ->section('content');
    }
}
