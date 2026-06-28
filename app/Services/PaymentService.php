<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    /**
     * Collect payment for a given invoice.
     */
    public function collectPayment(Invoice $invoice, float $amount, string $method = 'cash', ?string $transactionId = null): Payment
    {
        return DB::transaction(function () use ($invoice, $amount, $method, $transactionId) {
            $payment = Payment::create([
                'invoice_id' => $invoice->id,
                'amount' => $amount,
                'method' => $method,
                'transaction_id' => $transactionId,
                'status' => 'completed',
            ]);

            // Recalculate invoice status
            $totalPaid = $invoice->payments()->where('status', 'completed')->sum('amount');

            if ($totalPaid >= $invoice->grand_total) {
                $invoice->update(['status' => 'paid']);
            } else if ($totalPaid > 0) {
                $invoice->update(['status' => 'partial']);
            } else {
                $invoice->update(['status' => 'unpaid']);
            }

            return $payment;
        });
    }
}
