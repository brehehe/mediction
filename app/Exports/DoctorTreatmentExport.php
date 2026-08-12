<?php

namespace App\Exports;

use App\Models\Transaction\Transaction;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;

class DoctorTreatmentExport implements FromView, ShouldAutoSize, WithTitle
{
    /**
     * Create a new export instance.
     */
    public function __construct(
        protected ?string $startDate,
        protected ?string $endDate,
        protected ?string $doctorId,
        protected ?string $companyId
    ) {}

    /**
     * Get the title of the sheet.
     */
    public function title(): string
    {
        return 'Rekap Perawatan Dokter';
    }

    /**
     * Return the View template for Excel export.
     */
    public function view(): View
    {
        $query = Transaction::query()
            ->where('transactions.company_id', $this->companyId)
            ->whereIn('transactions.status', ['completed', 'process', 'pending', 'take_medicine'])
            ->whereHas('transactionDetails', function ($q) {
                $q->where('type_transaction', 'action')
                    ->whereNull('deleted_at');
            });

        if ($this->startDate && $this->endDate) {
            $query->whereBetween('transactions.date', [$this->startDate, $this->endDate]);
        }

        if ($this->doctorId) {
            $query->where(function ($q) {
                $q->where('transactions.doctor_id', $this->doctorId)
                    ->orWhereHas('transactionDetails', function ($tdq) {
                        $tdq->where('type_transaction', 'action')
                            ->where('doctor_id', $this->doctorId)
                            ->whereNull('deleted_at');
                    });
            });
        }

        $query->withSum(['transactionDetails as total_action_price' => function ($q) {
            $q->where('type_transaction', 'action')
                ->whereNull('deleted_at');
            if ($this->doctorId) {
                $q->where(function ($subQ) {
                    $subQ->where('doctor_id', $this->doctorId)
                        ->orWhere(function ($subQ2) {
                            $subQ2->whereNull('doctor_id')
                                ->whereHas('transaction', function ($tq) {
                                    $tq->where('doctor_id', $this->doctorId);
                                });
                        });
                });
            }
        }], 'sub_total_price');

        $query->withSum(['transactionDetails as total_action_discount' => function ($q) {
            $q->where('type_transaction', 'action')
                ->whereNull('deleted_at');
            if ($this->doctorId) {
                $q->where(function ($subQ) {
                    $subQ->where('doctor_id', $this->doctorId)
                        ->orWhere(function ($subQ2) {
                            $subQ2->whereNull('doctor_id')
                                ->whereHas('transaction', function ($tq) {
                                    $tq->where('doctor_id', $this->doctorId);
                                });
                        });
                });
            }
        }], 'discount');

        $transactions = $query->with([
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
                if ($this->doctorId) {
                    $q->where(function ($subQ) {
                        $subQ->where('doctor_id', $this->doctorId)
                            ->orWhere(function ($subQ2) {
                                $subQ2->whereNull('doctor_id')
                                    ->whereHas('transaction', function ($tq) {
                                        $tq->where('doctor_id', $this->doctorId);
                                    });
                            });
                    });
                }
            },
        ])
            ->orderBy('transactions.date', 'desc')
            ->orderBy('transactions.code', 'asc')
            ->get();

        return view('exports.doctor-treatment-excel', [
            'transactions' => $transactions,
        ]);
    }
}
