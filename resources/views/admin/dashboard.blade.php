@extends('layouts.admin')

@section('content')
<div class="flex flex-col gap-8 max-w-7xl mx-auto pb-12">
    <!-- Header Title -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">System Dashboard</h1>
            <p class="text-slate-500 text-sm">Welcome back, Admin! Here is your gym statistics overview.</p>
        </div>
        
        <!-- Quick Action Trigger buttons -->
        <div class="flex flex-wrap gap-3">
            <button onclick="toggleModal('modal_add_member')" class="primary-bg text-white px-4 py-2.5 rounded-xl font-bold text-sm shadow-md shadow-blue-500/20 hover:opacity-90 transition-all flex items-center gap-2">
                <i class="fa-solid fa-user-plus"></i> Add Member
            </button>
            <button onclick="toggleModal('modal_create_invoice')" class="bg-emerald-600 text-white px-4 py-2.5 rounded-xl font-bold text-sm shadow-md shadow-emerald-600/25 hover:bg-emerald-500 transition-all flex items-center gap-2">
                <i class="fa-solid fa-file-invoice"></i> Create Invoice
            </button>
            <button onclick="toggleModal('modal_collect_payment')" class="bg-amber-600 text-white px-4 py-2.5 rounded-xl font-bold text-sm shadow-md shadow-amber-600/25 hover:bg-amber-500 transition-all flex items-center gap-2">
                <i class="fa-solid fa-money-bill-wave"></i> Collect Payment
            </button>
        </div>
    </div>

    <!-- Quick Stats Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1 -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm flex items-center justify-between hover:shadow-md transition-shadow">
            <div>
                <span class="text-xs text-slate-400 font-semibold block uppercase">Active Members</span>
                <span class="text-2xl font-extrabold text-slate-900 mt-1 block">{{ $stats['active_members'] }}</span>
                <span class="text-[10px] text-slate-400">Out of {{ $stats['total_members'] }} total registered</span>
            </div>
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-user-check"></i>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm flex items-center justify-between hover:shadow-md transition-shadow">
            <div>
                <span class="text-xs text-slate-400 font-semibold block uppercase">Today's Attendance</span>
                <span class="text-2xl font-extrabold text-slate-900 mt-1 block">{{ $stats['today_attendance'] }}</span>
                <span class="text-[10px] text-green-500"><i class="fa-solid fa-arrow-trend-up"></i> Present users</span>
            </div>
            <div class="w-12 h-12 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm flex items-center justify-between hover:shadow-md transition-shadow">
            <div>
                <span class="text-xs text-slate-400 font-semibold block uppercase">Monthly Revenue</span>
                <span class="text-2xl font-extrabold text-slate-900 mt-1 block">₹{{ number_format($stats['monthly_revenue'], 0) }}</span>
                <span class="text-[10px] text-red-500 font-semibold">₹{{ number_format($stats['pending_payments'], 0) }} pending dues</span>
            </div>
            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-hand-holding-dollar"></i>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm flex items-center justify-between hover:shadow-md transition-shadow">
            <div>
                <span class="text-xs text-slate-400 font-semibold block uppercase">Monthly Profit</span>
                <span class="text-2xl font-extrabold text-slate-900 mt-1 block">₹{{ number_format($stats['monthly_profit'], 0) }}</span>
                <span class="text-[10px] text-slate-400">Expense: ₹{{ number_format($stats['monthly_expenses'], 0) }}</span>
            </div>
            <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-chart-line"></i>
            </div>
        </div>
    </div>

    <!-- Charts Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Revenue & Expense Chart -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm lg:col-span-2">
            <h3 class="text-lg font-bold mb-6 text-slate-900">Financial Reports (Last 6 Months)</h3>
            <div class="h-64">
                <canvas id="financialChart"></canvas>
            </div>
        </div>

        <!-- Attendance Stats Chart -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm">
            <h3 class="text-lg font-bold mb-6 text-slate-900">Attendance Statistics (Past 7 Days)</h3>
            <div class="h-64">
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Lists Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Invoices -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-3">
                <h4 class="font-bold text-slate-900">Recent Billing</h4>
                <a href="{{ route('admin.invoices') }}" class="text-xs text-blue-600 font-bold hover:underline">View All</a>
            </div>
            <div class="flex flex-col gap-3.5">
                @forelse($recentInvoices as $inv)
                    <div class="flex items-center justify-between text-sm">
                        <div>
                            <span class="font-bold text-slate-800 block">{{ $inv->member->user->name }}</span>
                            <span class="text-xs text-slate-400 font-medium">{{ $inv->invoice_number }}</span>
                        </div>
                        <div class="text-right">
                            <span class="font-extrabold text-slate-900 block">₹{{ number_format($inv->grand_total, 0) }}</span>
                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full {{ $inv->status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $inv->status }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-4">No billing records generated.</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Inquiries (Leads) -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-3">
                <h4 class="font-bold text-slate-900">Recent Leads</h4>
                <span class="text-xs text-slate-400">Live Inquiries</span>
            </div>
            <div class="flex flex-col gap-3.5">
                @forelse($recentLeads as $lead)
                    <div class="flex items-center justify-between text-sm">
                        <div>
                            <span class="font-bold text-slate-800 block">{{ $lead->name }}</span>
                            <span class="text-xs text-slate-400">{{ $lead->email }}</span>
                        </div>
                        <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-blue-100 text-blue-700">{{ $lead->source }}</span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-4">No website leads received yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Quick Scan Attendance Code -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm">
            <h4 class="font-bold text-slate-900 mb-4 border-b border-slate-100 pb-3">Scan Check-in Code</h4>
            <form action="{{ route('admin.attendances.scan') }}" method="POST" class="flex flex-col gap-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Enter Member Card Code</label>
                    <input type="text" name="member_code" required placeholder="MEM-XXXXX" class="w-full bg-slate-50 border border-slate-200 px-4 py-3 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm transition-colors" />
                </div>
                <button type="submit" class="primary-bg text-white font-bold py-3 rounded-xl hover:opacity-95 shadow-md shadow-blue-500/10">
                    <i class="fa-solid fa-qrcode mr-2"></i> Register Check-in
                </button>
            </form>
        </div>
    </div>
</div>

<!-- ==================== MODALS ==================== -->
<!-- 1. Add Member Modal -->
<div id="modal_add_member" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-3xl w-full max-w-lg p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <button onclick="toggleModal('modal_add_member')" class="absolute top-6 right-6 text-slate-400 hover:text-slate-600 text-lg"><i class="fa-solid fa-xmark"></i></button>
        <h3 class="text-xl font-extrabold text-slate-900 mb-6 flex items-center gap-2"><i class="fa-solid fa-user-plus text-blue-500"></i> Add New Member Profile</h3>
        <form action="{{ route('admin.members.store') }}" method="POST" class="flex flex-col gap-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Member Full Name</label>
                <input type="text" name="name" required placeholder="John Doe" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Email Address</label>
                <input type="email" name="email" required placeholder="john@example.com" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm" />
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Gender</label>
                    <select name="gender" required class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm">
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Date of Birth</label>
                    <input type="date" name="dob" required class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm" />
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Password</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm" />
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Membership Plan</label>
                    <select name="membership_id" required class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm">
                        @foreach($activeMemberships as $plan)
                            <option value="{{ $plan->id }}">{{ $plan->name }} (₹{{ $plan->price }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Branch</label>
                    <select name="branch_id" required class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm">
                        @foreach($branchesDropdown as $br)
                            <option value="{{ $br->id }}">{{ $br->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Assign Trainer (Optional)</label>
                <select name="trainer_id" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm">
                    <option value="">No personal trainer</option>
                    @foreach($trainersDropdown as $tr)
                        <option value="{{ $tr->id }}">{{ $tr->user->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="primary-bg text-white font-bold py-3.5 rounded-xl mt-2 hover:opacity-95 shadow-md shadow-blue-500/10">Add & Seed Subscription</button>
        </form>
    </div>
</div>

<!-- 2. Create Invoice Modal -->
<div id="modal_create_invoice" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-3xl w-full max-w-md p-8 shadow-2xl relative">
        <button onclick="toggleModal('modal_create_invoice')" class="absolute top-6 right-6 text-slate-400 hover:text-slate-600 text-lg"><i class="fa-solid fa-xmark"></i></button>
        <h3 class="text-xl font-extrabold text-slate-900 mb-6 flex items-center gap-2"><i class="fa-solid fa-file-invoice text-emerald-500"></i> Generate Billing Invoice</h3>
        <form action="{{ route('admin.invoices.store') }}" method="POST" class="flex flex-col gap-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Select Member</label>
                <select name="member_id" required class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm">
                    @foreach($members as $m)
                        <option value="{{ $m->id }}">{{ $m->user->name }} ({{ $m->member_code }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Sub Total (₹)</label>
                    <input type="number" step="0.01" name="sub_total" required placeholder="1000" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Discount (₹)</label>
                    <input type="number" step="0.01" name="discount_amount" placeholder="0" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm" />
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Invoice Notes</label>
                <textarea name="notes" placeholder="Locker rental fee, registration charge..." class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm"></textarea>
            </div>
            <button type="submit" class="bg-emerald-600 text-white font-bold py-3 rounded-xl hover:opacity-95 shadow-md shadow-emerald-500/10">Generate PDF Invoice</button>
        </form>
    </div>
</div>

<!-- 3. Collect Payment Modal -->
<div id="modal_collect_payment" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-3xl w-full max-w-md p-8 shadow-2xl relative">
        <button onclick="toggleModal('modal_collect_payment')" class="absolute top-6 right-6 text-slate-400 hover:text-slate-600 text-lg"><i class="fa-solid fa-xmark"></i></button>
        <h3 class="text-xl font-extrabold text-slate-900 mb-6 flex items-center gap-2"><i class="fa-solid fa-money-bill-wave text-amber-500"></i> Record Payment Transaction</h3>
        <form id="payment_collection_form" method="POST" class="flex flex-col gap-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Select Pending Invoice</label>
                <select id="select_invoice_to_pay" required class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm">
                    @foreach($unpaidInvoices as $uInv)
                        <option value="{{ $uInv->id }}" data-grand-total="{{ $uInv->grand_total }}">{{ $uInv->invoice_number }} - {{ $uInv->member->user->name }} (₹{{ $uInv->grand_total }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Collection Amount (₹)</label>
                <input type="number" step="0.01" name="amount" id="collection_amount_input" required placeholder="500" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm" />
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Method</label>
                    <select name="method" required class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm">
                        <option value="cash">Cash</option>
                        <option value="upi">UPI / QR Scan</option>
                        <option value="card">Card Swipe</option>
                        <option value="stripe">Stripe Sandbox</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Transaction ID (Optional)</label>
                    <input type="text" name="transaction_id" placeholder="TXN-982832" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm" />
                </div>
            </div>
            <button type="submit" class="bg-amber-600 text-white font-bold py-3 rounded-xl hover:opacity-95 shadow-md shadow-amber-500/10">Log Payment Receipt</button>
        </form>
    </div>
</div>

<!-- Scripts for Modal Controls and Chart Configurations -->
<script>
    function toggleModal(id) {
        $('#' + id).toggleClass('hidden');
    }

    $(document).ready(function() {
        // Setup initial payment collect route action on invoice select
        function updatePaymentFormAction() {
            let invId = $('#select_invoice_to_pay').val();
            if (invId) {
                $('#payment_collection_form').attr('action', `/admin/invoices/${invId}/payments`);
                let total = $('#select_invoice_to_pay option:selected').data('grand-total');
                $('#collection_amount_input').val(total);
            }
        }
        updatePaymentFormAction();
        $('#select_invoice_to_pay').change(updatePaymentFormAction);

        // Chart 1: Financial report
        const ctxFinancial = document.getElementById('financialChart').getContext('2d');
        new Chart(ctxFinancial, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartMonths) !!},
                datasets: [
                    {
                        label: 'Revenue (₹)',
                        data: {!! json_encode($chartRevenue) !!},
                        borderColor: '#2563EB',
                        backgroundColor: 'rgba(37, 99, 235, 0.1)',
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Expenses (₹)',
                        data: {!! json_encode($chartExpenses) !!},
                        borderColor: '#EF4444',
                        backgroundColor: 'rgba(239, 68, 68, 0.05)',
                        fill: true,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' }
                },
                scales: {
                    y: { grid: { color: '#F1F5F9' } },
                    x: { grid: { display: false } }
                }
            }
        });

        // Chart 2: Attendance statistics
        const ctxAttendance = document.getElementById('attendanceChart').getContext('2d');
        new Chart(ctxAttendance, {
            type: 'bar',
            data: {
                labels: {!! json_encode($attendanceDays) !!},
                datasets: [{
                    label: 'Check-ins count',
                    data: {!! json_encode($attendanceCounts) !!},
                    backgroundColor: '#22C55E',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { 
                        beginAtZero: true,
                        ticks: { stepSize: 1 },
                        grid: { color: '#F1F5F9' } 
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    });
</script>
@endsection
