<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Branch;
use App\Models\Member;
use App\Models\Trainer;
use App\Models\Membership;
use App\Models\Subscription;
use App\Models\Attendance;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Expense;
use App\Models\Lead;
use App\Models\Equipment;
use App\Models\Blog;
use App\Models\Setting;
use App\Models\CmsSetting;
use App\Models\WorkoutPlan;
use App\Models\DietPlan;
use App\Services\MembershipService;
use App\Services\AttendanceService;
use App\Services\PaymentService;
use App\Services\InvoiceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    // 1. Dashboard Landing page
    public function index()
    {
        $user = Auth::user();

        // Check if user is Member
        if ($user->hasRole('Member')) {
            return $this->memberDashboard($user);
        }

        // Check if user is Trainer
        if ($user->hasRole('Trainer')) {
            return $this->trainerDashboard($user);
        }

        // Admin/Staff Dashboard
        $stats = [
            'total_members' => Member::count(),
            'active_members' => Member::where('status', 'active')->count(),
            'expired_members' => Member::where('status', 'expired')->count(),
            'today_attendance' => Attendance::where('date', Carbon::today())->count(),
            'today_revenue' => Payment::whereDate('created_at', Carbon::today())->sum('amount'),
            'monthly_revenue' => Payment::whereMonth('created_at', Carbon::now()->month)->whereYear('created_at', Carbon::now()->year)->sum('amount'),
            'pending_payments' => Invoice::whereIn('status', ['unpaid', 'partial'])->sum('grand_total') - Payment::whereHas('invoice', function($q){
                $q->whereIn('status', ['unpaid', 'partial']);
            })->sum('amount'),
            'today_expenses' => Expense::whereDate('date', Carbon::today())->sum('amount'),
            'monthly_expenses' => Expense::whereMonth('date', Carbon::now()->month)->whereYear('date', Carbon::now()->year)->sum('amount'),
            'trainers' => Trainer::count(),
            'branches' => Branch::count(),
            'equipment' => Equipment::count(),
            'workout_plans' => WorkoutPlan::count(),
            'diet_plans' => DietPlan::count(),
        ];

        $stats['monthly_profit'] = $stats['monthly_revenue'] - $stats['monthly_expenses'];

        // Get recent members, invoices, and attendance logs
        $recentMembers = Member::with('user')->orderBy('created_at', 'desc')->take(5)->get();
        $recentInvoices = Invoice::with('member.user')->orderBy('created_at', 'desc')->take(5)->get();
        $recentLeads = Lead::orderBy('created_at', 'desc')->take(5)->get();

        // Chart Data (last 6 months)
        $chartMonths = [];
        $chartRevenue = [];
        $chartExpenses = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::today()->subMonths($i);
            $chartMonths[] = $month->format('M Y');
            $chartRevenue[] = Payment::whereMonth('created_at', $month->month)->whereYear('created_at', $month->year)->sum('amount');
            $chartExpenses[] = Expense::whereMonth('date', $month->month)->whereYear('date', $month->year)->sum('amount');
        }

        // Attendance stats for past 7 days
        $attendanceDays = [];
        $attendanceCounts = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $attendanceDays[] = $day->format('D');
            $attendanceCounts[] = Attendance::whereDate('date', $day)->count();
        }

        // Dropdowns for quick actions
        $members = Member::with('user')->get();
        $activeMemberships = Membership::where('status', 'active')->get();
        $unpaidInvoices = Invoice::with('member.user')->whereIn('status', ['unpaid', 'partial'])->get();
        $trainersDropdown = Trainer::with('user')->get();
        $branchesDropdown = Branch::all();

        return view('admin.dashboard', compact(
            'stats', 'recentMembers', 'recentInvoices', 'recentLeads',
            'chartMonths', 'chartRevenue', 'chartExpenses',
            'attendanceDays', 'attendanceCounts',
            'members', 'activeMemberships', 'unpaidInvoices', 'trainersDropdown', 'branchesDropdown'
        ));
    }

    // Member dashboard view
    protected function memberDashboard($user)
    {
        $member = $user->member;
        if (!$member) {
            abort(403, 'Member profile not found.');
        }

        $activeSubscription = $member->activeSubscription()->with('membership', 'trainer.user')->first();
        $attendanceCount = Attendance::where('user_id', $user->id)->count();
        $invoices = $member->invoices()->orderBy('created_at', 'desc')->get();
        
        $workoutPlans = $member->workoutPlans()->where('status', 'active')->orderBy('created_at', 'desc')->get();
        $dietPlans = $member->dietPlans()->where('status', 'active')->orderBy('created_at', 'desc')->get();

        $waterIntake = $member->waterIntakes()->where('date', Carbon::today())->first();
        $todayWater = $waterIntake ? $waterIntake->amount_ml : 0;

        $weightLogs = $member->weightLogs()->orderBy('date', 'desc')->take(5)->get();

        return view('admin.member-dashboard', compact('member', 'activeSubscription', 'attendanceCount', 'invoices', 'workoutPlans', 'dietPlans', 'todayWater', 'weightLogs'));
    }

    // Trainer dashboard view
    protected function trainerDashboard($user)
    {
        $trainer = $user->trainer;
        if (!$trainer) {
            abort(403, 'Trainer profile not found.');
        }

        // Assigned members
        $assignedMembers = Member::with('user')
            ->whereHas('subscriptions', function($q) use ($trainer) {
                $q->where('trainer_id', $trainer->id)->where('status', 'active');
            })->get();

        $assignedWorkoutsCount = WorkoutPlan::where('trainer_id', $trainer->id)->count();
        $assignedDietsCount = DietPlan::where('trainer_id', $trainer->id)->count();

        return view('admin.trainer-dashboard', compact('trainer', 'assignedMembers', 'assignedWorkoutsCount', 'assignedDietsCount'));
    }

    // 2. Members Management
    public function members()
    {
        $members = Member::with('user.roles', 'branch')->paginate(10);
        return view('admin.members.index', compact('members'));
    }

    public function memberStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'branch_id' => 'required|exists:branches,id',
            'gender' => 'required|string',
            'dob' => 'required|date',
            'membership_id' => 'required|exists:memberships,id',
            'trainer_id' => 'nullable|exists:trainers,id',
        ]);

        DB::transaction(function() use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'branch_id' => $request->branch_id,
                'status' => 'active',
            ]);
            $user->assignRole('Member');

            $member = Member::create([
                'user_id' => $user->id,
                'branch_id' => $request->branch_id,
                'member_code' => 'MEM-' . strtoupper(uniqid()),
                'dob' => $request->dob,
                'gender' => $request->gender,
                'status' => 'active',
            ]);

            // Setup active subscription
            $membership = Membership::findOrFail($request->membership_id);
            $memService = new MembershipService();
            $memService->renew($member, $membership, $request->trainer_id);
        });

        return back()->with('success', 'Member added successfully with default invoice generated!');
    }

    // 3. Invoices & Billing
    public function invoices()
    {
        $invoices = Invoice::with('member.user', 'branch')->paginate(10);
        return view('admin.invoices.index', compact('invoices'));
    }

    public function invoiceStore(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'sub_total' => 'required|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $member = Member::findOrFail($request->member_id);
        $invoiceService = new InvoiceService();
        $invoiceService->createInvoice($member, $request->sub_total, $request->discount_amount ?? 0.00, $request->notes);

        return back()->with('success', 'Invoice created successfully!');
    }

    public function collectPayment(Request $request, Invoice $invoice)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'method' => 'required|string',
            'transaction_id' => 'nullable|string',
        ]);

        $paymentService = new PaymentService();
        $paymentService->collectPayment($invoice, $request->amount, $request->method, $request->transaction_id);

        return back()->with('success', 'Payment collected successfully!');
    }

    // 4. Attendances Logs
    public function attendances()
    {
        $attendances = Attendance::with('user')->orderBy('date', 'desc')->orderBy('check_in', 'desc')->paginate(10);
        return view('admin.attendances.index', compact('attendances'));
    }

    public function attendanceScan(Request $request)
    {
        $request->validate([
            'member_code' => 'required|string',
        ]);

        $member = Member::where('member_code', $request->member_code)->first();
        if (!$member) {
            return back()->with('error', 'Invalid Member Code!');
        }

        $user = $member->user;
        $attendanceService = new AttendanceService();
        $attendanceService->checkIn($user, 'qr');

        return back()->with('success', 'Check-in registered successfully for ' . $user->name);
    }

    // 5. Settings & CMS
    public function settings()
    {
        $generalSettings = Setting::all()->pluck('value', 'key')->toArray();
        $cmsSettings = CmsSetting::all()->pluck('value', 'key')->toArray();
        return view('admin.settings', compact('generalSettings', 'cmsSettings'));
    }

    public function settingsUpdate(Request $request)
    {
        $data = $request->except('_token');
        foreach ($data as $key => $val) {
            Setting::setVal($key, $val);
        }
        return back()->with('success', 'General settings updated successfully!');
    }

    public function cmsUpdate(Request $request)
    {
        $data = $request->except('_token');
        foreach ($data as $key => $val) {
            CmsSetting::setVal($key, $val);
        }
        return back()->with('success', 'CMS Configuration updated successfully!');
    }

    public function waterIntake(Request $request)
    {
        $request->validate([
            'amount_ml' => 'required|integer|min:50',
        ]);

        $member = Auth::user()->member;
        if (!$member) {
            return back()->with('error', 'Member profile not found.');
        }

        $today = Carbon::today()->toDateString();
        $intake = $member->waterIntakes()->firstOrCreate(
            ['date' => $today],
            ['amount_ml' => 0]
        );

        $intake->increment('amount_ml', $request->amount_ml);

        return back()->with('success', 'Hydration logged! Keep drinking water.');
    }

    public function weightLog(Request $request)
    {
        $request->validate([
            'weight' => 'required|numeric|min:20',
        ]);

        $member = Auth::user()->member;
        if (!$member) {
            return back()->with('error', 'Member profile not found.');
        }

        $today = Carbon::today()->toDateString();
        
        // Calculate new BMI if height is available
        $bmi = null;
        if ($member->height > 0) {
            $heightM = $member->height / 100;
            $bmi = $request->weight / ($heightM * heightM);
            $bmi = round($bmi, 2);
        }

        $member->weightLogs()->create([
            'date' => $today,
            'weight' => $request->weight,
            'height' => $member->height,
            'bmi' => $bmi,
        ]);

        // Update current member bodyweight
        $member->update([
            'weight' => $request->weight,
            'bmi' => $bmi,
        ]);

        return back()->with('success', 'Weight metrics updated successfully!');
    }
}
