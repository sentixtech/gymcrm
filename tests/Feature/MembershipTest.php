<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Branch;
use App\Models\Membership;
use App\Models\Member;
use App\Services\MembershipService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MembershipTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test membership renewal calculation.
     */
    public function test_membership_renewal_creates_subscription_and_invoice(): void
    {
        $branch = Branch::create([
            'name' => 'Test Branch',
        ]);

        $user = User::create([
            'name' => 'Member User',
            'email' => 'membertest@gymcrm.com',
            'password' => bcrypt('password'),
            'branch_id' => $branch->id,
        ]);

        $member = Member::create([
            'user_id' => $user->id,
            'branch_id' => $branch->id,
            'member_code' => 'MEM-TEST1',
            'status' => 'active',
        ]);

        $membership = Membership::create([
            'name' => 'Test Monthly Plan',
            'duration_type' => 'monthly',
            'duration_count' => 1,
            'price' => 1000.00,
            'gst_percent' => 18.00,
        ]);

        $service = new MembershipService();
        $subscription = $service->renew($member, $membership);

        $this->assertNotNull($subscription);
        $this->assertEquals('active', $subscription->status);
        $this->assertEquals('active', $member->fresh()->status);
        
        // Assert invoice was generated
        $this->assertDatabaseHas('invoices', [
            'member_id' => $member->id,
            'sub_total' => 1000.00,
            'gst_amount' => 180.00,
            'grand_total' => 1180.00,
        ]);
    }
}
