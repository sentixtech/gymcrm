<?php

namespace App\Services;

use App\Models\Member;
use App\Models\Membership;
use App\Models\Subscription;
use App\Models\SubscriptionFreeze;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MembershipService
{
    /**
     * Renew or create a membership subscription for a member.
     */
    public function renew(Member $member, Membership $membership, ?int $trainerId = null): Subscription
    {
        return DB::transaction(function () use ($member, $membership, $trainerId) {
            // Deactivate any active subscriptions first
            $member->subscriptions()->where('status', 'active')->update(['status' => 'expired']);

            $startDate = Carbon::today();
            $endDate = $this->calculateEndDate($startDate, $membership->duration_type, $membership->duration_count);

            $subscription = Subscription::create([
                'member_id' => $member->id,
                'membership_id' => $membership->id,
                'trainer_id' => $trainerId,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => 'active',
            ]);

            // Update member status
            $member->update(['status' => 'active']);

            // Create Invoice
            $invoiceService = new InvoiceService();
            $subTotal = $membership->price;
            $gstAmount = ($subTotal * $membership->gst_percent) / 100;
            $grandTotal = $subTotal + $gstAmount;

            $invoice = $member->invoices()->create([
                'branch_id' => $member->branch_id,
                'invoice_number' => 'INV-' . strtoupper(uniqid()),
                'sub_total' => $subTotal,
                'gst_amount' => $gstAmount,
                'discount_amount' => 0.00,
                'grand_total' => $grandTotal,
                'status' => 'unpaid',
                'due_date' => Carbon::today()->addDays(7),
                'notes' => 'Subscription Renewal: ' . $membership->name,
            ]);

            return $subscription;
        });
    }

    /**
     * Freeze a subscription.
     */
    public function freeze(Subscription $subscription, string $startDate, ?string $endDate = null, ?string $reason = null): SubscriptionFreeze
    {
        return DB::transaction(function () use ($subscription, $startDate, $endDate, $reason) {
            $subscription->update([
                'status' => 'frozen',
                'freeze_start' => $startDate,
                'freeze_end' => $endDate,
            ]);

            $subscription->member->update(['status' => 'frozen']);

            return SubscriptionFreeze::create([
                'subscription_id' => $subscription->id,
                'freeze_start' => $startDate,
                'freeze_end' => $endDate,
                'reason' => $reason,
                'status' => 'active',
            ]);
        });
    }

    /**
     * Unfreeze a subscription, calculating end date extensions.
     */
    public function unfreeze(Subscription $subscription): Subscription
    {
        return DB::transaction(function () use ($subscription) {
            $activeFreeze = $subscription->freezes()->where('status', 'active')->first();

            if ($activeFreeze) {
                $freezeStart = Carbon::parse($activeFreeze->freeze_start);
                $today = Carbon::today();
                
                // Calculate frozen days
                $frozenDays = $freezeStart->diffInDays($today);

                // Extend subscription end date by frozen days
                $newEndDate = Carbon::parse($subscription->end_date)->addDays($frozenDays);

                $subscription->update([
                    'end_date' => $newEndDate,
                    'status' => 'active',
                    'freeze_start' => null,
                    'freeze_end' => null,
                ]);

                $activeFreeze->update([
                    'freeze_end' => $today,
                    'status' => 'completed',
                ]);

                $subscription->member->update(['status' => 'active']);
            }

            return $subscription;
        });
    }

    /**
     * Calculate end date based on duration.
     */
    protected function calculateEndDate(Carbon $startDate, string $type, int $count): Carbon
    {
        $date = $startDate->copy();
        switch (strtolower($type)) {
            case 'daily':
                return $date->addDays($count);
            case 'weekly':
                return $date->addWeeks($count);
            case 'monthly':
                return $date->addMonths($count);
            case 'quarterly':
                return $date->addMonths($count * 3);
            case 'half_yearly':
                return $date->addMonths($count * 6);
            case 'yearly':
                return $date->addYears($count);
            case 'lifetime':
                return $date->addYears(99);
            default:
                return $date->addMonths($count);
        }
    }
}
