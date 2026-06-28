<?php

namespace App\Services;

use App\Models\Member;
use App\Models\Invoice;
use App\Models\Setting;
use Carbon\Carbon;

class InvoiceService
{
    /**
     * Create a standard invoice for a member.
     */
    public function createInvoice(Member $member, float $subTotal, float $discountAmount = 0.00, ?string $notes = null): Invoice
    {
        $taxPercentage = (float) Setting::getVal('tax_percentage', 18);
        $gstAmount = (($subTotal - $discountAmount) * $taxPercentage) / 100;
        $grandTotal = ($subTotal - $discountAmount) + $gstAmount;

        return Invoice::create([
            'member_id' => $member->id,
            'branch_id' => $member->branch_id,
            'invoice_number' => 'INV-' . strtoupper(uniqid()),
            'sub_total' => $subTotal,
            'gst_amount' => $gstAmount,
            'discount_amount' => $discountAmount,
            'grand_total' => $grandTotal,
            'status' => 'unpaid',
            'due_date' => Carbon::today()->addDays(7),
            'notes' => $notes,
        ]);
    }
}
