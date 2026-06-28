<!-- Reusable Modal Forms Partial -->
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
                        @foreach(\App\Models\Membership::where('status', 'active')->get() as $plan)
                            <option value="{{ $plan->id }}">{{ $plan->name }} (₹{{ $plan->price }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Branch</label>
                    <select name="branch_id" required class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm">
                        @foreach(\App\Models\Branch::all() as $br)
                            <option value="{{ $br->id }}">{{ $br->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Assign Trainer (Optional)</label>
                <select name="trainer_id" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm">
                    <option value="">No personal trainer</option>
                    @foreach(\App\Models\Trainer::with('user')->get() as $tr)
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
                    @foreach(\App\Models\Member::with('user')->get() as $m)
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
                    @foreach(\App\Models\Invoice::with('member.user')->whereIn('status', ['unpaid', 'partial'])->get() as $uInv)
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

<script>
    function toggleModal(id) {
        $('#' + id).toggleClass('hidden');
    }

    $(document).ready(function() {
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
    });
</script>
