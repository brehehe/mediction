<?php

namespace App\Livewire\Admin\Report\DoctorTreatment;

use App\Exports\DoctorTreatmentExport;
use App\Models\Transaction\Transaction;
use App\Models\Transaction\TransactionDetail;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AdminReportDoctorTreatmentIndex extends Component
{
    use WithPagination;

    public ?string $doctor_id = null;

    public ?string $start_date = null;

    public ?string $end_date = null;

    public string $filter_type = 'range';

    public int $month;

    public int $year;

    public int $perPage = 10;

    public array $doctors = [];

    public array $years = [];

    public array $monthsList = [];

    protected $queryString = [
        'doctor_id' => ['except' => null],
        'start_date' => ['except' => null],
        'end_date' => ['except' => null],
        'filter_type' => ['except' => 'range'],
        'month' => ['except' => null],
        'year' => ['except' => null],
    ];

    /**
     * Reset pagination when filters are updated.
     */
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

    public function updatingFilterType(): void
    {
        $this->resetPage();
    }

    public function updatingMonth(): void
    {
        $this->resetPage();
    }

    public function updatingYear(): void
    {
        $this->resetPage();
    }

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->month = (int) Carbon::now()->format('m');
        $this->year = (int) Carbon::now()->format('Y');

        if (empty($this->start_date)) {
            $this->start_date = Carbon::now()->startOfMonth()->format('Y-m-d');
        }
        if (empty($this->end_date)) {
            $this->end_date = Carbon::now()->endOfMonth()->format('Y-m-d');
        }

        $this->years = range(Carbon::now()->year, 2020);

        $this->monthsList = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $user = Auth::user();
        if ($user && $user->hasRole('Dokter')) {
            if ($this->doctor_id && $this->doctor_id !== $user->id) {
                abort(403, 'Anda tidak memiliki akses untuk melihat laporan dokter lain.');
            }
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

    /**
     * Helper to retrieve virtual start and end dates based on filter type.
     */
    protected function getEffectiveDates(): array
    {
        $startDate = null;
        $endDate = null;

        if ($this->filter_type === 'range') {
            $startDate = $this->start_date;
            $endDate = $this->end_date;
        } elseif ($this->filter_type === 'monthly') {
            $startDate = Carbon::create($this->year, $this->month, 1)->startOfMonth()->format('Y-m-d');
            $endDate = Carbon::create($this->year, $this->month, 1)->endOfMonth()->format('Y-m-d');
        } elseif ($this->filter_type === 'yearly') {
            $startDate = Carbon::create($this->year, 1, 1)->startOfYear()->format('Y-m-d');
            $endDate = Carbon::create($this->year, 1, 1)->endOfYear()->format('Y-m-d');
        }

        return [$startDate, $endDate];
    }

    /**
     * Export the treatment recap data to an Excel file.
     */
    public function exportExcel(): BinaryFileResponse
    {
        $user = Auth::user();
        $companyId = $user->company_id ?? null;

        if ($user->hasRole('Dokter') && $this->doctor_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk mengekspor laporan dokter lain.');
        }

        [$startDate, $endDate] = $this->getEffectiveDates();

        $filename = 'rekap_perawatan_dokter_'.Carbon::parse($startDate)->format('Ymd').'_'.Carbon::parse($endDate)->format('Ymd').'.xlsx';

        return Excel::download(
            new DoctorTreatmentExport($startDate, $endDate, $this->doctor_id, $companyId),
            $filename
        );
    }

    /**
     * Render the Livewire component.
     */
    public function render(): View
    {
        $user = Auth::user();
        $companyId = $user->company_id ?? null;
        $isDoctor = $user && $user->hasRole('Dokter');
        if ($isDoctor) {
            if ($this->doctor_id && $this->doctor_id !== $user->id) {
                abort(403, 'Anda tidak memiliki akses untuk melihat laporan dokter lain.');
            }
            $this->doctor_id = $user->id;
        }

        [$startDate, $endDate] = $this->getEffectiveDates();

        // 1. Main recap table query
        $query = Transaction::query()
            ->where('transactions.company_id', $companyId)
            ->whereIn('transactions.status', ['completed', 'process', 'pending', 'take_medicine'])
            ->whereHas('transactionDetails', function ($q) {
                $q->where('type_transaction', 'action')
                    ->whereNull('deleted_at');
            });

        if ($startDate && $endDate) {
            $query->whereBetween('transactions.date', [$startDate, $endDate]);
        }

        if ($this->doctor_id) {
            $query->where(function ($q) {
                $q->where('transactions.doctor_id', $this->doctor_id)
                    ->orWhereHas('transactionDetails', function ($tdq) {
                        $tdq->where('type_transaction', 'action')
                            ->where('doctor_id', $this->doctor_id)
                            ->whereNull('deleted_at');
                    });
            });
        }

        $query->withSum(['transactionDetails as total_action_price' => function ($q) {
            $q->where('type_transaction', 'action')
                ->whereNull('deleted_at');
            if ($this->doctor_id) {
                $q->where(function ($subQ) {
                    $subQ->where('doctor_id', $this->doctor_id)
                        ->orWhere(function ($subQ2) {
                            $subQ2->whereNull('doctor_id')
                                ->whereHas('transaction', function ($tq) {
                                    $tq->where('doctor_id', $this->doctor_id);
                                });
                        });
                });
            }
        }], 'sub_total_price');

        $query->withSum(['transactionDetails as total_action_discount' => function ($q) {
            $q->where('type_transaction', 'action')
                ->whereNull('deleted_at');
            if ($this->doctor_id) {
                $q->where(function ($subQ) {
                    $subQ->where('doctor_id', $this->doctor_id)
                        ->orWhere(function ($subQ2) {
                            $subQ2->whereNull('doctor_id')
                                ->whereHas('transaction', function ($tq) {
                                    $tq->where('doctor_id', $this->doctor_id);
                                });
                        });
                });
            }
        }], 'discount');

        $recap = $query->with([
            'doctor:id,name',
            'patient:id,name',
            'location:id,name',
            'transactionPayments' => function ($q) {
                $q->with('paymentMethod:id,name')->orderBy('order', 'asc')->orderBy('created_at', 'asc');
            },
            'transactionDetails' => function ($q) {
                $q->where('type_transaction', 'action')
                    ->whereNull('deleted_at')
                    ->with('product:id,name');
                if ($this->doctor_id) {
                    $q->where(function ($subQ) {
                        $subQ->where('doctor_id', $this->doctor_id)
                            ->orWhere(function ($subQ2) {
                                $subQ2->whereNull('doctor_id')
                                    ->whereHas('transaction', function ($tq) {
                                        $tq->where('doctor_id', $this->doctor_id);
                                    });
                            });
                    });
                }
            },
        ])
            ->orderBy('transactions.date', 'desc')
            ->orderBy('transactions.code', 'asc')
            ->paginate($this->perPage);

        // 2. Stats calculation
        $statsQuery = TransactionDetail::query()
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->where('transactions.company_id', $companyId)
            ->whereIn('transactions.status', ['completed', 'process', 'pending', 'take_medicine'])
            ->whereNull('transactions.deleted_at')
            ->where('transaction_details.type_transaction', 'action')
            ->whereNull('transaction_details.deleted_at');

        if ($startDate && $endDate) {
            $statsQuery->whereBetween('transactions.date', [$startDate, $endDate]);
        }

        if ($this->doctor_id) {
            $statsQuery->where(function ($q) {
                $q->where('transaction_details.doctor_id', $this->doctor_id)
                    ->orWhere(function ($subQ) {
                        $subQ->whereNull('transaction_details.doctor_id')
                            ->where('transactions.doctor_id', $this->doctor_id);
                    });
            });
        }

        $totalTindakan = (int) $statsQuery->sum('transaction_details.quantity');
        $totalKunjungan = (int) $statsQuery->clone()->distinct('transactions.id')->count('transactions.id');
        $totalNetBilling = (float) $statsQuery->sum('transaction_details.sub_total_price');
        $totalDiscount = (float) $statsQuery->sum('transaction_details.discount');
        $totalBilling = $totalNetBilling + $totalDiscount;

        $trxIds = $statsQuery->clone()->distinct('transactions.id')->pluck('transactions.id');
        $totalTerbayar = (float) Transaction::whereIn('id', $trxIds)->sum('payment_amount');
        $totalSisaPembayaran = (float) Transaction::whereIn('id', $trxIds)->sum('remaining_bill');

        $dokterAktif = (int) $statsQuery->clone()
            ->distinct()
            ->count(DB::raw('COALESCE(transaction_details.doctor_id, transactions.doctor_id)'));

        $pasienBaru = (int) $statsQuery->clone()
            ->where('transactions.type_customer', 'new')
            ->distinct('transactions.id')
            ->count('transactions.id');

        $tindakanTerbanyakRow = $statsQuery->clone()
            ->leftJoin('products', 'products.id', '=', 'transaction_details.product_id')
            ->select(
                DB::raw('COALESCE(products.name, transaction_details.name) as action_name'),
                DB::raw('SUM(transaction_details.quantity) as total_qty')
            )
            ->groupBy('action_name')
            ->orderByDesc('total_qty')
            ->first();

        $tindakanTerbanyak = $tindakanTerbanyakRow ? $tindakanTerbanyakRow->action_name.' ('.(int) $tindakanTerbanyakRow->total_qty.'x)' : '-';

        // 3. Top 5 Perawatan Terlaris (Chart 1)
        $topActions = $statsQuery->clone()
            ->leftJoin('products', 'products.id', '=', 'transaction_details.product_id')
            ->select(
                DB::raw('COALESCE(products.name, transaction_details.name) as action_name'),
                DB::raw('SUM(transaction_details.quantity) as total_qty')
            )
            ->groupBy('action_name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        $chartLabels = $topActions->pluck('action_name')->toArray();
        $chartData = $topActions->pluck('total_qty')->map(fn ($val) => (int) $val)->toArray();

        // 4. Trend (Chart 2)
        $trendQuery = $statsQuery->clone();
        if ($this->filter_type === 'yearly') {
            $trendData = $trendQuery->select(
                DB::raw('EXTRACT(MONTH FROM transactions.date) as period'),
                DB::raw('SUM(transaction_details.sub_total_price) as total')
            )
                ->groupBy('period')
                ->orderBy('period')
                ->get()
                ->keyBy('period');

            $trendLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            $trendValues = [];
            for ($m = 1; $m <= 12; $m++) {
                $trendValues[] = (float) ($trendData->get($m)->total ?? 0);
            }
        } else {
            $trendData = $trendQuery->select(
                DB::raw('DATE(transactions.date) as period'),
                DB::raw('SUM(transaction_details.sub_total_price) as total')
            )
                ->groupBy('period')
                ->orderBy('period')
                ->get()
                ->keyBy('period');

            $start = Carbon::parse($startDate);
            $end = Carbon::parse($endDate);
            $trendLabels = [];
            $trendValues = [];

            for ($dt = $start->copy(); $dt->lte($end); $dt->addDay()) {
                $dateStr = $dt->format('Y-m-d');
                $trendLabels[] = $dt->format('d/m');
                $trendValues[] = (float) ($trendData->get($dateStr)->total ?? 0);
            }
        }

        $this->dispatch('trendChartUpdated', [
            'labels' => $trendLabels,
            'values' => $trendValues,
            'topLabels' => $chartLabels,
            'topValues' => $chartData,
        ]);

        return view('livewire.admin.report.doctor-treatment.admin-report-doctor-treatment-index', [
            'recap' => $recap,
            'isDoctor' => $isDoctor,
            'totalTindakan' => $totalTindakan,
            'totalKunjungan' => $totalKunjungan,
            'totalBilling' => $totalBilling,
            'totalDiscount' => $totalDiscount,
            'totalNetBilling' => $totalNetBilling,
            'totalTerbayar' => $totalTerbayar,
            'totalSisaPembayaran' => $totalSisaPembayaran,
            'dokterAktif' => $dokterAktif,
            'tindakanTerbanyak' => $tindakanTerbanyak,
            'pasienBaru' => $pasienBaru,
            'chartLabels' => $chartLabels,
            'chartData' => $chartData,
            'trendLabels' => $trendLabels,
            'trendValues' => $trendValues,
        ])->extends('layout.app')->section('content');
    }
}
