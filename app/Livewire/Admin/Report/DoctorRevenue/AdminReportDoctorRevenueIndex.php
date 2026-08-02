<?php

namespace App\Livewire\Admin\Report\DoctorRevenue;

use App\Models\Transaction\Transaction;
use App\Models\Transaction\TransactionDetail;
use App\Models\User;
use Carbon\CarbonPeriod;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Livewire\Component;
use Livewire\WithPagination;

class AdminReportDoctorRevenueIndex extends Component
{
    use WithPagination;

    public ?string $doctor_id = null;

    public ?string $start_date = null;

    public ?string $end_date = null;

    public string $search = '';

    public int $perPage = 10;

    public array $doctors = [];

    protected $queryString = [
        'doctor_id' => ['except' => null],
        'start_date' => ['except' => null],
        'end_date' => ['except' => null],
        'search' => ['except' => ''],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingDoctorId(): void
    {
        $this->resetPage();
    }

    public function updatingStartDate(): void
    {
        $this->resetPage();
    }

    public function updatingEndDate(): void
    {
        $this->resetPage();
    }

    public function mount(): void
    {
        if (empty($this->start_date)) {
            $this->start_date = Carbon::now()->startOfMonth()->format('Y-m-d');
        }
        if (empty($this->end_date)) {
            $this->end_date = Carbon::now()->endOfMonth()->format('Y-m-d');
        }

        $user = Auth::user();
        if ($user && $user->hasRole('Dokter')) {
            $this->doctor_id = $user->id;
        } else {
            $this->doctors = User::where('company_id', $user->company_id ?? null)
                ->whereHas('roles', function ($query) {
                    $query->where('name', 'Dokter');
                })
                ->select('id', 'name')
                ->orderBy('name')
                ->get()
                ->toArray();
        }
    }

    public function selectDoctor(string $id): void
    {
        if (Auth::user()->hasRole('Dokter')) {
            return;
        }
        $this->doctor_id = $id;
        $this->resetPage();
    }

    public function clearDoctor(): void
    {
        if (Auth::user()->hasRole('Dokter')) {
            return;
        }
        $this->doctor_id = null;
        $this->resetPage();
    }

    public function openTransactionDetail(string $trx_id)
    {
        Session::put('transaction_id', $trx_id);

        return redirect()->route('user.consultation.consultation.detail');
    }

    public function render()
    {
        $user = Auth::user();
        $companyId = $user->company_id ?? null;
        $isDoctor = $user->hasRole('Dokter');

        if ($this->doctor_id) {
            // Security check: Doctor role can only view their own revenue
            if ($isDoctor && $this->doctor_id !== $user->id) {
                abort(403, 'Anda tidak memiliki akses untuk melihat laporan dokter lain.');
            }

            // Stats calculations for single doctor
            $statsQuery = Transaction::query()
                ->where('transactions.doctor_id', $this->doctor_id)
                ->where('transactions.company_id', $companyId)
                ->where('transactions.status', 'completed');

            if ($this->start_date && $this->end_date) {
                $statsQuery->whereBetween('transactions.date', [$this->start_date, $this->end_date]);
            }

            $totalTransactions = $statsQuery->count();
            $totalBilling = $statsQuery->sum('transactions.grand_total_price') ?? 0;

            // Calculate total doctor revenue: Consultation Fees + Action Fees
            $consultationSum = Transaction::query()
                ->where('doctor_id', $this->doctor_id)
                ->where('company_id', $companyId)
                ->where('status', 'completed')
                ->when($this->start_date && $this->end_date, function ($q) {
                    $q->whereBetween('date', [$this->start_date, $this->end_date]);
                })
                ->selectRaw('COALESCE(SUM(first_service_price + second_service_price + service_other_price), 0) as total')
                ->value('total') ?? 0;

            $actionSum = TransactionDetail::query()
                ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
                ->where('transactions.company_id', $companyId)
                ->where('transactions.status', 'completed')
                ->whereNull('transactions.deleted_at')
                ->where('transaction_details.type_transaction', 'action')
                ->whereNull('transaction_details.deleted_at')
                ->where(function ($q) {
                    $q->where('transaction_details.doctor_id', $this->doctor_id)
                        ->orWhere(function ($subQ) {
                            $subQ->whereNull('transaction_details.doctor_id')
                                ->where('transactions.doctor_id', $this->doctor_id);
                        });
                })
                ->when($this->start_date && $this->end_date, function ($q) {
                    $q->whereBetween('transactions.date', [$this->start_date, $this->end_date]);
                })
                ->sum('transaction_details.sub_total_price') ?? 0;

            $totalIncentive = $consultationSum + $actionSum;

            // Detailed transactions table query
            $transactionsQuery = Transaction::query()
                ->where('transactions.doctor_id', $this->doctor_id)
                ->where('transactions.company_id', $companyId)
                ->where('transactions.status', 'completed');

            if ($this->start_date && $this->end_date) {
                $transactionsQuery->whereBetween('transactions.date', [$this->start_date, $this->end_date]);
            }

            if ($this->search) {
                $transactionsQuery->where(function ($q) {
                    $q->where('transactions.code', 'ilike', '%'.$this->search.'%')
                        ->orWhereHas('patient', function ($pq) {
                            $pq->where('name', 'ilike', '%'.$this->search.'%');
                        });
                });
            }

            $transactions = $transactionsQuery
                ->select(
                    'transactions.id',
                    'transactions.code',
                    'transactions.date',
                    'transactions.created_at',
                    'transactions.patient_id',
                    'transactions.location_id',
                    'transactions.grand_total_price',
                    'transactions.first_service_price',
                    'transactions.second_service_price',
                    'transactions.service_other_price',
                    DB::raw('(
                        SELECT COALESCE(SUM(td.sub_total_price), 0)
                        FROM transaction_details td
                        WHERE td.transaction_id = transactions.id
                        AND td.type_transaction = \'action\'
                        AND td.deleted_at IS NULL
                        AND (td.doctor_id = transactions.doctor_id OR td.doctor_id IS NULL)
                    ) as action_total')
                )
                ->with(['patient:id,name', 'location:id,name'])
                ->orderBy('transactions.date', 'desc')
                ->paginate($this->perPage);

            // Map the doctor_incentive attribute dynamically on paginated items
            $transactions->getCollection()->transform(function ($trx) {
                $trx->doctor_incentive = $trx->first_service_price + $trx->second_service_price + $trx->service_other_price + $trx->action_total;

                return $trx;
            });

            // Daily chart data trend
            $chartTransactions = Transaction::query()
                ->where('transactions.doctor_id', $this->doctor_id)
                ->where('transactions.company_id', $companyId)
                ->where('transactions.status', 'completed');

            if ($this->start_date && $this->end_date) {
                $chartTransactions->whereBetween('transactions.date', [$this->start_date, $this->end_date]);
            }

            $rawChartData = $chartTransactions
                ->select(
                    'transactions.date',
                    DB::raw('COALESCE(SUM(transactions.grand_total_price), 0) as total_billing'),
                    DB::raw('COALESCE(SUM(transactions.first_service_price + transactions.second_service_price + transactions.service_other_price), 0) as total_consultation')
                )
                ->groupBy('transactions.date')
                ->orderBy('transactions.date')
                ->get()
                ->keyBy('date');

            // Sum of action sub_total_price grouped by date
            $rawChartActions = TransactionDetail::query()
                ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
                ->where('transactions.company_id', $companyId)
                ->where('transactions.status', 'completed')
                ->whereNull('transactions.deleted_at')
                ->where('transaction_details.type_transaction', 'action')
                ->whereNull('transaction_details.deleted_at')
                ->where(function ($q) {
                    $q->where('transaction_details.doctor_id', $this->doctor_id)
                        ->orWhere(function ($subQ) {
                            $subQ->whereNull('transaction_details.doctor_id')
                                ->where('transactions.doctor_id', $this->doctor_id);
                        });
                })
                ->when($this->start_date && $this->end_date, function ($q) {
                    $q->whereBetween('transactions.date', [$this->start_date, $this->end_date]);
                })
                ->select(
                    'transactions.date',
                    DB::raw('SUM(transaction_details.sub_total_price) as total_action')
                )
                ->groupBy('transactions.date')
                ->get()
                ->keyBy('date');

            // Generate full date range data
            $period = CarbonPeriod::create($this->start_date, $this->end_date);
            $chartLabels = [];
            $chartBillingData = [];
            $chartIncentiveData = [];

            foreach ($period as $date) {
                $dateStr = $date->format('Y-m-d');
                $chartLabels[] = $date->locale('id')->isoFormat('D MMM');

                $billing = 0;
                $incentive = 0;

                if ($rawChartData->has($dateStr)) {
                    $billing = (int) $rawChartData->get($dateStr)->total_billing;
                    $incentive += (int) $rawChartData->get($dateStr)->total_consultation;
                }

                if ($rawChartActions->has($dateStr)) {
                    $incentive += (int) $rawChartActions->get($dateStr)->total_action;
                }

                $chartBillingData[] = $billing;
                $chartIncentiveData[] = $incentive;
            }

            // Dispatch event to update chart on the client side
            $this->dispatch('chartDataUpdated', [
                'labels' => $chartLabels,
                'billing' => $chartBillingData,
                'incentive' => $chartIncentiveData,
            ]);

            $selectedDoctorName = User::find($this->doctor_id)?->name ?? '-';

            return view('livewire.admin.report.doctor-revenue.admin-report-doctor-revenue-index', [
                'isSingleView' => true,
                'selectedDoctorName' => $selectedDoctorName,
                'totalTransactions' => $totalTransactions,
                'totalBilling' => $totalBilling,
                'totalIncentive' => $totalIncentive,
                'transactions' => $transactions,
                'chartLabels' => $chartLabels,
                'chartBillingData' => $chartBillingData,
                'chartIncentiveData' => $chartIncentiveData,
            ])->extends('layout.app')->section('content');
        } else {
            // Overall summary (Super Admin view)
            $transactionCounts = Transaction::query()
                ->where('company_id', $companyId)
                ->where('status', 'completed')
                ->when($this->start_date && $this->end_date, function ($q) {
                    $q->whereBetween('date', [$this->start_date, $this->end_date]);
                })
                ->select('doctor_id', DB::raw('COUNT(*) as count'), DB::raw('SUM(grand_total_price) as total_billing'))
                ->groupBy('doctor_id')
                ->get()
                ->keyBy('doctor_id');

            $consultationTotals = Transaction::query()
                ->where('company_id', $companyId)
                ->where('status', 'completed')
                ->when($this->start_date && $this->end_date, function ($q) {
                    $q->whereBetween('date', [$this->start_date, $this->end_date]);
                })
                ->select('doctor_id', DB::raw('SUM(first_service_price + second_service_price + service_other_price) as total_consultation'))
                ->groupBy('doctor_id')
                ->get()
                ->keyBy('doctor_id');

            $actionTotals = TransactionDetail::query()
                ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
                ->where('transactions.company_id', $companyId)
                ->where('transactions.status', 'completed')
                ->where('transaction_details.type_transaction', 'action')
                ->whereNull('transaction_details.deleted_at')
                ->when($this->start_date && $this->end_date, function ($q) {
                    $q->whereBetween('transactions.date', [$this->start_date, $this->end_date]);
                })
                ->select(
                    DB::raw('COALESCE(transaction_details.doctor_id, transactions.doctor_id) as computed_doctor_id'),
                    DB::raw('SUM(transaction_details.sub_total_price) as total_action')
                )
                ->groupBy(DB::raw('COALESCE(transaction_details.doctor_id, transactions.doctor_id)'))
                ->get()
                ->keyBy('computed_doctor_id');

            // Overall stats
            $overallTransactions = Transaction::query()
                ->where('company_id', $companyId)
                ->where('status', 'completed')
                ->when($this->start_date && $this->end_date, function ($q) {
                    $q->whereBetween('date', [$this->start_date, $this->end_date]);
                })
                ->count();

            $overallBilling = Transaction::query()
                ->where('company_id', $companyId)
                ->where('status', 'completed')
                ->when($this->start_date && $this->end_date, function ($q) {
                    $q->whereBetween('date', [$this->start_date, $this->end_date]);
                })
                ->sum('grand_total_price') ?? 0;

            $overallIncentives = (float) Transaction::query()
                ->where('company_id', $companyId)
                ->where('status', 'completed')
                ->when($this->start_date && $this->end_date, function ($q) {
                    $q->whereBetween('date', [$this->start_date, $this->end_date]);
                })
                ->sum(DB::raw('first_service_price + second_service_price + service_other_price'))
                + (float) TransactionDetail::query()
                    ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
                    ->where('transactions.company_id', $companyId)
                    ->where('transactions.status', 'completed')
                    ->where('transaction_details.type_transaction', 'action')
                    ->whereNull('transaction_details.deleted_at')
                    ->when($this->start_date && $this->end_date, function ($q) {
                        $q->whereBetween('transactions.date', [$this->start_date, $this->end_date]);
                    })
                    ->sum('transaction_details.sub_total_price');

            // Fetch paginated doctor list
            $doctorsPaginated = User::where('company_id', $companyId)
                ->whereHas('roles', function ($query) {
                    $query->where('name', 'Dokter');
                })
                ->when($this->search, function ($q) {
                    $q->where('name', 'ilike', '%'.$this->search.'%');
                })
                ->select('id', 'name')
                ->orderBy('name')
                ->paginate($this->perPage);

            $doctorsData = $doctorsPaginated->through(function ($doc) use ($transactionCounts, $consultationTotals, $actionTotals) {
                $docTrx = $transactionCounts->get($doc->id);
                $consultation = $consultationTotals->get($doc->id)?->total_consultation ?? 0;
                $action = $actionTotals->get($doc->id)?->total_action ?? 0;

                return (object) [
                    'id' => $doc->id,
                    'name' => $doc->name,
                    'transaction_count' => $docTrx ? $docTrx->count : 0,
                    'total_billing' => $docTrx ? $docTrx->total_billing : 0,
                    'total_incentive' => $consultation + $action,
                ];
            });

            // Generate comparison chart data for top 10 doctors
            $topDoctorsList = User::where('company_id', $companyId)
                ->whereHas('roles', function ($query) {
                    $query->where('name', 'Dokter');
                })
                ->select('id', 'name')
                ->get()
                ->map(function ($doc) use ($consultationTotals, $actionTotals) {
                    $consultation = $consultationTotals->get($doc->id)?->total_consultation ?? 0;
                    $action = $actionTotals->get($doc->id)?->total_action ?? 0;

                    return [
                        'name' => $doc->name,
                        'total_incentive' => (int) ($consultation + $action),
                    ];
                })
                ->sortByDesc('total_incentive')
                ->take(10)
                ->values();

            $this->dispatch('comparisonChartDataUpdated', [
                'labels' => $topDoctorsList->pluck('name')->toArray(),
                'incentives' => $topDoctorsList->pluck('total_incentive')->toArray(),
            ]);

            return view('livewire.admin.report.doctor-revenue.admin-report-doctor-revenue-index', [
                'isSingleView' => false,
                'overallTransactions' => $overallTransactions,
                'overallBilling' => $overallBilling,
                'overallIncentives' => $overallIncentives,
                'doctorsData' => $doctorsData,
                'topDoctorsLabels' => $topDoctorsList->pluck('name')->toArray(),
                'topDoctorsIncentives' => $topDoctorsList->pluck('total_incentive')->toArray(),
            ])->extends('layout.app')->section('content');
        }
    }
}
