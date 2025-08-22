<?php

namespace App\Http\Controllers\Print;

use App\Http\Controllers\Controller;
use App\Models\Transaction\Transaction;
use Illuminate\Http\Request;

class PrintController extends Controller
{
    //
    public function invoice($id)
    {
        $transaction_id = $id;
        $transaction = Transaction::findOrFail($id);
        return view('print.invoice', compact('transaction', 'transaction_id'));
    }
}
