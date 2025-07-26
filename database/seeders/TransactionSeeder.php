<?php

namespace Database\Seeders;

use App\Helpers\RoleHelper;
use App\Models\Branch\Branch;
use App\Models\PaymentMethod\PaymentMethod;
use App\Models\Product\Product;
use App\Models\Product\ProductPrice;
use App\Models\Product\ProductType;
use App\Models\Transaction\Transaction;
use App\Models\Transaction\TransactionDetail;
use App\Models\Transaction\TransactionPayment;
use App\Models\Transaction\TransactionProduct;
use App\Models\Unit\Unit;
use App\Models\User;
use App\Models\User\UserCompanyRole;
use App\Models\User\UserDetail;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use DB;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus data lama
        Transaction::truncate();
        TransactionDetail::truncate();
        TransactionPayment::truncate();
        TransactionProduct::truncate();

        $company = \App\Models\Company\Company::first();
        $branch = Branch::where('company_id', $company->id)->first();
        $adminUser = User::where('company_id', $company->id)->first();

        // Baca file transaction.csv
        $transactionCsvPath = __DIR__ . '/csvs/transaction.csv';
        $transactionData = array_map('str_getcsv', file($transactionCsvPath));
        $transactionHeader = array_shift($transactionData);

        // Baca file transaction_detail.csv
        $transactionDetailCsvPath = __DIR__ . '/csvs/transaction_detail.csv';
        $transactionDetailData = array_map('str_getcsv', file($transactionDetailCsvPath));
        $transactionDetailHeader = array_shift($transactionDetailData);

        // Kelompokkan detail berdasarkan code_kwintasi
        $groupedDetails = [];
        foreach ($transactionDetailData as $detailRow) {
            $detail = array_combine($transactionDetailHeader, $detailRow);
            $codeKwintasi = $detail['code_kwintasi'];

            if (!isset($groupedDetails[$codeKwintasi])) {
                $groupedDetails[$codeKwintasi] = [];
            }
            $groupedDetails[$codeKwintasi][] = $detail;
        }

        // Proses setiap transaksi
        foreach ($transactionData as $transactionRow) {
            $row = array_combine($transactionHeader, $transactionRow);

            // Skip jika transaksi sudah ada
            if (Transaction::where('code', $row['code'])->exists()) {
                continue;
            }

            // Buat atau temukan user/patient
            $name = strtolower(str_replace(' ', '', $row['patient_name']));
            $username = $name;
            $counter = 1;

            while (User::where('username', $username)->exists()) {
                $username = $name . $counter;
                $counter++;
            }

            $patient_email = $username . '@example.com';
            $user = User::where('name', $row['patient_name'])->first();

            if (!$user) {
                $user = User::create([
                    'name' => $row['patient_name'],
                    'username' => $username,
                    'email' => $patient_email,
                    'password' => Hash::make('12345678'),
                ]);
            }

            $patient = UserDetail::where('user_id', $user->id)->first();
            $administrative_gender = 'Other';

            if (!$patient) {
                $patient = UserDetail::create([
                    'user_id' => $user->id,
                    'administrative_gender' => $administrative_gender,
                ]);
            }

            RoleHelper::assignRoleToUserInCompany($user, 'Pasien', $company->id, 'PMR' . date('ymd') . str_pad(User::where('company_id', $company->id)->whereDate('created_at', date('Y-m-d'))->count() + 1, 5, '0', STR_PAD_LEFT));

            $patient_company = UserCompanyRole::companyRole('Pasien', $company->id)->where('user_id', $user->id)->where('company_id', $company->id)->first();

            // Hitung total harga dari detail transaksi
            $codeKwintasi = $row['code'];
            $totalProductPrice = 0;
            if (isset($groupedDetails[$codeKwintasi])) {
                foreach ($groupedDetails[$codeKwintasi] as $detail) {
                    $totalProductPrice += (float)$detail['sub_total'];
                }
            }

            // Buat transaksi
            $transaction = new Transaction([
                'code' => $row['code'],
                'doctor_id' => null,
                'doctor_name' => null,
                'location_id' => null,
                'location_name' => null,
                'date' => $row['date'],
                'patient_id' => $user->id,
                'patient_name' => $row['patient_name'],
                'patient_company_role_id' => $patient_company ? $patient_company->id : null,
                'type_customer' => 'new',
                'branch_id' => $branch->id,
                'product_price' => $totalProductPrice,
                'sub_total_price' => $totalProductPrice,
                'discount_id' => null,
                'discount_real' => 0,
                'discount' => 0,
                'grand_total_price' => $totalProductPrice,
                'payment_amount' => $row['cash'] + $row['debit'],
                'payment_change' => ($row['cash'] + $row['debit']) - $totalProductPrice,
                'remaining_bill' => 0,
                'pharmacy_id' => null,
                'pharmacy_name' => null,
                'company_id' => $company->id,
                'created_by' => $adminUser->id, // admin user ID
                'status' => 'completed',
                'type' => 'non-resep',
                'order' => Transaction::max('order') ? Transaction::max('order') + 1 : 1,
                'created_at' => date('Y-m-d H:i:s', strtotime($row['date'])),
                'updated_at' => date('Y-m-d H:i:s', strtotime($row['date'])),
            ]);

            // Simpan tanpa trigger event creating
            $transaction->saveQuietly();

            // Buat payment methods
            if ($row['cash'] > 0) {
                $paymentMethodTunai = PaymentMethod::where('name', 'Tunai')->where('company_id', $company->id)->first();
                if ($paymentMethodTunai) {
                    $transactionPayment = new TransactionPayment([
                        'transaction_id' => $transaction->id,
                        'payment_method_id' => $paymentMethodTunai->id,
                        'payment_amount' => $row['cash'],
                        'company_id' => $company->id,
                        'order' => TransactionPayment::max('order') ? TransactionPayment::max('order') + 1 : 1,
                    ]);
                    $transactionPayment->saveQuietly();
                }
            }

            if ($row['debit'] > 0) {
                $paymentMethodDebit = PaymentMethod::where('name', 'Kartu Debit')->where('company_id', $company->id)->first();
                if ($paymentMethodDebit) {
                    $transactionPayment = new TransactionPayment([
                        'transaction_id' => $transaction->id,
                        'payment_method_id' => $paymentMethodDebit->id,
                        'payment_amount' => $row['debit'],
                        'company_id' => $company->id,
                        'order' => TransactionPayment::max('order') ? TransactionPayment::max('order') + 1 : 1,
                    ]);
                    $transactionPayment->saveQuietly();
                }
            }

            // Proses detail transaksi berdasarkan code_kwintasi
            $codeKwintasi = $row['code'];
            if (isset($groupedDetails[$codeKwintasi])) {
                foreach ($groupedDetails[$codeKwintasi] as $detail) {
                    $product = Product::where('name', $detail['keterangan'])->first();

                    if ($product) {
                        $productPrice = ProductPrice::where('product_id', $product->id)
                            ->where('company_id', $company->id)
                            ->first();
                        $hpp_average = $productPrice ? $productPrice->hpp_average : 0;
                        $sub_total_price_hpp = $hpp_average * $detail['Qty'];

                        $transactionDetail = new TransactionDetail([
                            'transaction_id' => $transaction->id,
                            'product_id' => $product->id,
                            'name' => $detail['keterangan'],
                            'quantity' => $detail['Qty'],
                            'price' => $detail['price'],
                            'sub_total_price' => $detail['sub_total'],
                            'price_hpp' => $hpp_average,
                            'sub_total_price_hpp' => $sub_total_price_hpp,
                            'type_transaction' => 'medicine',
                            'company_id' => $company->id,
                            'order' => TransactionDetail::max('order') ? TransactionDetail::max('order') + 1 : 1,
                            'created_at' => date('Y-m-d H:i:s', strtotime($row['date'])),
                            'updated_at' => date('Y-m-d H:i:s', strtotime($row['date'])),
                        ]);
                        $transactionDetail->saveQuietly();
                    } else {
                        // Buat produk baru jika tidak ditemukan
                        $productType = ProductType::where('name', 'Jasa')->first();
                        $productUnit = Unit::where('name', 'Pcs')->first();

                        $product = Product::create([
                            'name' => $detail['keterangan'],
                            'company_id' => $company->id,
                            'numerator_value' => 0,
                            'medicine_dosage' => 0,
                            'product_type_id' => $productType ? $productType->id : null,
                            'unit_id' => $productUnit ? $productUnit->id : null,
                            'normal' => 0,
                        ]);

                        $transactionDetail = new TransactionDetail([
                            'transaction_id' => $transaction->id,
                            'product_id' => $product->id,
                            'name' => $detail['keterangan'],
                            'quantity' => $detail['Qty'],
                            'price' => $detail['price'],
                            'sub_total_price' => $detail['sub_total'],
                            'price_hpp' => 0,
                            'sub_total_price_hpp' => 0,
                            'type_transaction' => 'medicine',
                            'company_id' => $company->id,
                            'order' => TransactionDetail::max('order') ? TransactionDetail::max('order') + 1 : 1,
                            'created_at' => date('Y-m-d H:i:s', strtotime($row['date'])),
                            'updated_at' => date('Y-m-d H:i:s', strtotime($row['date'])),
                        ]);
                        $transactionDetail->saveQuietly();
                    }

                    TransactionProduct::create([
                        'transaction_id' => $transaction->id,
                        'transaction_detail_id' => $transactionDetail->id,
                        'product_id' => $product->id,
                        'product_name' => $detail['keterangan'],
                        'quantity' => $detail['Qty'],
                        'price' => $detail['price'],
                        'total' => $detail['sub_total'],
                        'hpp_average' => $hpp_average,
                        'hpp_total' => $sub_total_price_hpp,
                        'profit' => ($detail['price'] - $hpp_average) * $detail['Qty'],
                        'margin' => $detail['price'] > 0 ? (($detail['price'] - $hpp_average) / $detail['price'] * 100) : 0,
                        'company_id' => $company->id,
                        'order' => TransactionProduct::max('order') ? TransactionProduct::max('order') + 1 : 1,
                        'created_at' => date('Y-m-d H:i:s', strtotime($row['date'])),
                        'updated_at' => date('Y-m-d H:i:s', strtotime($row['date'])),
                    ]);
                }
            }
        }
    }
}
