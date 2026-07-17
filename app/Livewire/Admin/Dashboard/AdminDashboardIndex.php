<?php

namespace App\Livewire\Admin\Dashboard;

use App\Helpers\AlertHelper;
use App\Models\Branch\Branch;
use App\Models\PaymentMethod\PaymentMethod;
use App\Models\Transaction\Transaction;
use App\Models\Transaction\TransactionDetail;
use App\Models\Transaction\TransactionPayment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class AdminDashboardIndex extends Component
{
    use WithPagination;

    public $branchId = '';

    public $period = 'today';

    public $startDate = '';

    public $endDate = '';

    // Chart properties
    public $monthlyLabels = [];

    public $monthlyRevenue = [];

    public $transactionTypesLabels = [];

    public $transactionTypesData = [];

    public $dailyLabels = [];

    public $dailyTransactions = [];

    public $paymentMethodsLabels = [];

    public $paymentMethodsData = [];

    public function updatedBranchId()
    {
        $this->resetPage();
    }

    public function updatedPeriod()
    {
        $this->resetPage();
    }

    public function updatedStartDate()
    {
        $this->resetPage();
    }

    public function updatedEndDate()
    {
        $this->resetPage();
    }

    public function mount()
    {
        if (session()->has('saved')) {
            AlertHelper::success(session('saved.title'), session('saved.text'));
            session()->forget('saved');

            return;
        }
    }

    public function render()
    {
        // Resolve date range based on period
        $start = Carbon::today()->startOfDay();
        $end = Carbon::today()->endOfDay();

        switch ($this->period) {
            case 'yesterday':
                $start = Carbon::yesterday()->startOfDay();
                $end = Carbon::yesterday()->endOfDay();
                break;
            case 'this_week':
                $start = Carbon::now()->startOfWeek()->startOfDay();
                $end = Carbon::now()->endOfWeek()->endOfDay();
                break;
            case 'this_month':
                $start = Carbon::now()->startOfMonth()->startOfDay();
                $end = Carbon::now()->endOfMonth()->endOfDay();
                break;
            case 'this_year':
                $start = Carbon::now()->startOfYear()->startOfDay();
                $end = Carbon::now()->endOfYear()->endOfDay();
                break;
            case 'custom':
                if ($this->startDate) {
                    $start = Carbon::parse($this->startDate)->startOfDay();
                }
                if ($this->endDate) {
                    $end = Carbon::parse($this->endDate)->endOfDay();
                }
                break;
            case 'today':
            default:
                $start = Carbon::today()->startOfDay();
                $end = Carbon::today()->endOfDay();
                break;
        }

        // Calculate previous period for growth comparison
        $durationInDays = (int) ($start->diffInDays($end) + 1);
        $prevStart = $start->copy()->subDays($durationInDays);
        $prevEnd = $end->copy()->subDays($durationInDays);

        // Selected Period Stats
        $statsQuery = Transaction::where('status', 'completed')
            ->whereBetween('created_at', [$start, $end]);
        if ($this->branchId) {
            $statsQuery->where('branch_id', $this->branchId);
        } else {
            $statsQuery->where('company_id', auth()->user()->company_id);
        }
        $todayStats = $statsQuery->selectRaw('count(*) as count, sum(grand_total_price - COALESCE(remaining_bill, 0)) as revenue, sum(COALESCE(remaining_bill, 0)) as piutang')
            ->first();

        $todayRevenue = $todayStats->revenue ?? 0;
        $todayPiutang = $todayStats->piutang ?? 0;
        $todayTransactions = $todayStats->count;

        // Previous Period Stats
        $prevStatsQuery = Transaction::where('status', 'completed')
            ->whereBetween('created_at', [$prevStart, $prevEnd]);
        if ($this->branchId) {
            $prevStatsQuery->where('branch_id', $this->branchId);
        } else {
            $prevStatsQuery->where('company_id', auth()->user()->company_id);
        }
        $yesterdayStats = $prevStatsQuery->selectRaw('count(*) as count, sum(grand_total_price - COALESCE(remaining_bill, 0)) as revenue')
            ->first();

        $yesterdayRevenue = $yesterdayStats->revenue ?? 0;
        $yesterdayTransactions = $yesterdayStats->count;

        // Calculate growth percentages
        $revenueGrowth = $yesterdayRevenue > 0
            ? (($todayRevenue - $yesterdayRevenue) / $yesterdayRevenue) * 100
            : 0;

        $transactionGrowth = $yesterdayTransactions > 0
            ? (($todayTransactions - $yesterdayTransactions) / $yesterdayTransactions) * 100
            : 0;

        // Average transaction value
        $avgTransaction = $todayTransactions > 0 ? $todayRevenue / $todayTransactions : 0;
        $yesterdayAvg = $yesterdayTransactions > 0 ? $yesterdayRevenue / $yesterdayTransactions : 0;

        $avgGrowth = $yesterdayAvg > 0
            ? (($avgTransaction - $yesterdayAvg) / $yesterdayAvg) * 100
            : 0;

        // Total customers this period
        $customersQuery = Transaction::distinct('patient_id')
            ->whereBetween('created_at', [$start, $end]);
        if ($this->branchId) {
            $customersQuery->where('branch_id', $this->branchId);
        } else {
            $customersQuery->where('company_id', auth()->user()->company_id);
        }
        $totalCustomers = $customersQuery->count('patient_id');

        $prevCustomersQuery = Transaction::distinct('patient_id')
            ->whereBetween('created_at', [$prevStart, $prevEnd]);
        if ($this->branchId) {
            $prevCustomersQuery->where('branch_id', $this->branchId);
        } else {
            $prevCustomersQuery->where('company_id', auth()->user()->company_id);
        }
        $lastMonthCustomers = $prevCustomersQuery->count('patient_id');

        $customerGrowth = $lastMonthCustomers > 0
            ? (($totalCustomers - $lastMonthCustomers) / $lastMonthCustomers) * 100
            : 0;

        // Monthly revenue data for chart (last 6 months leading to end of period)
        $isSqlite = DB::getDriverName() === 'sqlite';
        $monthlyQuery = Transaction::select(
            $isSqlite ? DB::raw('strftime("%Y", created_at) as year') : DB::raw('EXTRACT(YEAR FROM created_at) as year'),
            $isSqlite ? DB::raw('cast(strftime("%m", created_at) as integer) as month') : DB::raw('EXTRACT(MONTH FROM created_at) as month'),
            DB::raw('SUM(grand_total_price - COALESCE(remaining_bill, 0)) as total_revenue')
        )
            ->where('status', 'completed')
            ->where('created_at', '<=', $end)
            ->where('created_at', '>=', $end->copy()->subMonths(6)->startOfMonth());
        if ($this->branchId) {
            $monthlyQuery->where('branch_id', $this->branchId);
        } else {
            $monthlyQuery->where('company_id', auth()->user()->company_id);
        }
        $monthlyData = $monthlyQuery->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get();

        $this->monthlyLabels = [];
        $this->monthlyRevenue = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = $end->copy()->subMonths($i);
            $this->monthlyLabels[] = $date->format('M Y');

            $revenue = $monthlyData->where('year', $date->year)
                ->where('month', $date->month)
                ->first();

            $this->monthlyRevenue[] = $revenue ? (float) $revenue->total_revenue : 0;
        }

        // Transaction types data
        $transactionTypesQuery = Transaction::select('type', DB::raw('COUNT(*) as count'))
            ->whereBetween('created_at', [$start, $end]);
        if ($this->branchId) {
            $transactionTypesQuery->where('branch_id', $this->branchId);
        } else {
            $transactionTypesQuery->where('company_id', auth()->user()->company_id);
        }
        $transactionTypes = $transactionTypesQuery->groupBy('type')->get();

        $this->transactionTypesLabels = $transactionTypes->pluck('type')->map(function ($type) {
            return ucfirst($type);
        })->toArray();
        $this->transactionTypesData = $transactionTypes->pluck('count')->toArray();

        // Daily transactions for selected period
        $diffDays = (int) $start->diffInDays($end);
        $daysCount = (int) min($diffDays + 1, 14);

        $dailyCountsQuery = Transaction::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count')
        )
            ->whereBetween('created_at', [$end->copy()->subDays($daysCount - 1)->startOfDay(), $end]);
        if ($this->branchId) {
            $dailyCountsQuery->where('branch_id', $this->branchId);
        } else {
            $dailyCountsQuery->where('company_id', auth()->user()->company_id);
        }
        $dailyCounts = $dailyCountsQuery->groupBy(DB::raw('DATE(created_at)'))
            ->pluck('count', 'date');

        $this->dailyLabels = [];
        $this->dailyTransactions = [];

        for ($i = $daysCount - 1; $i >= 0; $i--) {
            $date = $end->copy()->subDays($i);
            $dateKey = $date->format('Y-m-d');

            $this->dailyLabels[] = $date->format('M d');
            $this->dailyTransactions[] = $dailyCounts[$dateKey] ?? 0;
        }

        // Top selling products
        $topProductsQuery = TransactionDetail::select(
            'transaction_details.product_id',
            'products.name as product_name',
            DB::raw('SUM(transaction_details.quantity) as total_quantity'),
            DB::raw('SUM(transaction_details.sub_total_price) as total_revenue')
        )
            ->join('products', 'transaction_details.product_id', '=', 'products.id')
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->where('transactions.status', 'completed')
            ->whereBetween('transactions.created_at', [$start, $end]);
        if ($this->branchId) {
            $topProductsQuery->where('transactions.branch_id', $this->branchId);
        } else {
            $topProductsQuery->where('transactions.company_id', auth()->user()->company_id);
        }
        $topProducts = $topProductsQuery->groupBy('transaction_details.product_id', 'products.name')
            ->orderBy('total_revenue', 'desc')
            ->limit(5)
            ->get();

        // Payment methods analysis from transaction_payments table
        $paymentMethodsQuery = TransactionPayment::select(
            'payment_methods.name as payment_method_name',
            DB::raw('COUNT(*) as transaction_count'),
            DB::raw('SUM(transaction_payments.payment_amount) as total_amount')
        )
            ->join('payment_methods', 'transaction_payments.payment_method_id', '=', 'payment_methods.id')
            ->join('transactions', 'transaction_payments.transaction_id', '=', 'transactions.id')
            ->where('transactions.status', 'completed')
            ->whereBetween('transaction_payments.created_at', [$start, $end]);
        if ($this->branchId) {
            $paymentMethodsQuery->where('transactions.branch_id', $this->branchId);
        } else {
            $paymentMethodsQuery->where('transactions.company_id', auth()->user()->company_id);
        }
        $paymentMethodsDataList = $paymentMethodsQuery->groupBy('payment_methods.id', 'payment_methods.name')
            ->orderBy('total_amount', 'desc')
            ->get();

        $this->paymentMethodsLabels = $paymentMethodsDataList->pluck('payment_method_name')->toArray();
        $this->paymentMethodsData = $paymentMethodsDataList->pluck('total_amount')->map(fn ($val) => (float) $val)->toArray();
        $paymentMethodsCounts = $paymentMethodsDataList->pluck('transaction_count')->toArray();

        // Top patients analysis
        $topPatientsQuery = Transaction::select(
            'transactions.patient_id',
            'transactions.patient_name',
            DB::raw('COUNT(*) as total_transactions'),
            DB::raw('SUM(transactions.grand_total_price - COALESCE(transactions.remaining_bill, 0)) as total_spent')
        )
            ->where('transactions.status', 'completed')
            ->whereNotNull('transactions.patient_id')
            ->whereBetween('transactions.created_at', [$start, $end]);
        if ($this->branchId) {
            $topPatientsQuery->where('transactions.branch_id', $this->branchId);
        } else {
            $topPatientsQuery->where('transactions.company_id', auth()->user()->company_id);
        }
        $topPatients = $topPatientsQuery->groupBy('transactions.patient_id', 'transactions.patient_name')
            ->orderBy('total_spent', 'desc')
            ->limit(5)
            ->get();

        // Additional metrics
        $avgTransactionValueQuery = Transaction::where('status', 'completed')
            ->whereBetween('created_at', [$start, $end]);
        if ($this->branchId) {
            $avgTransactionValueQuery->where('branch_id', $this->branchId);
        } else {
            $avgTransactionValueQuery->where('company_id', auth()->user()->company_id);
        }
        $avgTransactionValue = $avgTransactionValueQuery->selectRaw('avg(grand_total_price - COALESCE(remaining_bill, 0)) as avg_val')
            ->first()
            ->avg_val ?? 0;

        $totalPaymentMethods = PaymentMethod::count();

        $mostUsedPaymentMethod = $paymentMethodsDataList->first();

        // Transaction completion rate
        $totalTransactionsQuery = Transaction::whereBetween('created_at', [$start, $end]);
        if ($this->branchId) {
            $totalTransactionsQuery->where('branch_id', $this->branchId);
        } else {
            $totalTransactionsQuery->where('company_id', auth()->user()->company_id);
        }
        $totalTransactions = $totalTransactionsQuery->count();

        $completedTransactionsQuery = Transaction::where('status', 'completed')
            ->whereBetween('created_at', [$start, $end]);
        if ($this->branchId) {
            $completedTransactionsQuery->where('branch_id', $this->branchId);
        } else {
            $completedTransactionsQuery->where('company_id', auth()->user()->company_id);
        }
        $completedTransactions = $completedTransactionsQuery->count();

        $completionRate = $totalTransactions > 0 ? ($completedTransactions / $totalTransactions) * 100 : 0;

        // Recent transactions
        $recentTransactionsQuery = Transaction::with(['patient'])
            ->select('transactions.*', 'users.name as patient_name')
            ->leftJoin('users', 'transactions.patient_id', '=', 'users.id')
            ->orderBy('created_at', 'desc')
            ->where('transactions.status', 'completed')
            ->whereBetween('transactions.created_at', [$start, $end]);
        if ($this->branchId) {
            $recentTransactionsQuery->where('transactions.branch_id', $this->branchId);
        } else {
            $recentTransactionsQuery->where('transactions.company_id', auth()->user()->company_id);
        }
        $recentTransactions = $recentTransactionsQuery->paginate(5);

        $branches = Branch::where('company_id', auth()->user()->company_id)->get();

        $this->dispatch('charts-updated',
            monthlyLabels: $this->monthlyLabels,
            monthlyRevenue: $this->monthlyRevenue,
            transactionTypesLabels: $this->transactionTypesLabels,
            transactionTypesData: $this->transactionTypesData,
            dailyLabels: $this->dailyLabels,
            dailyTransactions: $this->dailyTransactions,
            paymentMethodsLabels: $this->paymentMethodsLabels,
            paymentMethodsData: $this->paymentMethodsData
        );

        return view('livewire.admin.dashboard.admin-dashboard-index', [
            'todayRevenue' => $todayRevenue,
            'todayPiutang' => $todayPiutang,
            'revenueGrowth' => $revenueGrowth,
            'todayTransactions' => $todayTransactions,
            'transactionGrowth' => $transactionGrowth,
            'avgTransaction' => $avgTransaction,
            'avgGrowth' => $avgGrowth,
            'totalCustomers' => $totalCustomers,
            'customerGrowth' => $customerGrowth,
            'monthlyLabels' => $this->monthlyLabels,
            'monthlyRevenue' => $this->monthlyRevenue,
            'transactionTypesLabels' => $this->transactionTypesLabels,
            'transactionTypesData' => $this->transactionTypesData,
            'dailyLabels' => $this->dailyLabels,
            'dailyTransactions' => $this->dailyTransactions,
            'topProducts' => $topProducts,
            'paymentMethodsLabels' => $this->paymentMethodsLabels,
            'paymentMethodsData' => $this->paymentMethodsData,
            'paymentMethodsAmounts' => $paymentMethodsDataList,
            'paymentMethodsCounts' => $paymentMethodsCounts,
            'topPatients' => $topPatients,
            'avgTransactionValue' => $avgTransactionValue,
            'totalPaymentMethods' => $totalPaymentMethods,
            'mostUsedPaymentMethod' => $mostUsedPaymentMethod,
            'completionRate' => $completionRate,
            'recentTransactions' => $recentTransactions,
            'branches' => $branches,
        ])
            ->extends('layout.app')
            ->section('content');
    }
}
