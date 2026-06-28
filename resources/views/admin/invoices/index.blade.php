@extends('layouts.admin')

@section('content')
<div class="flex flex-col gap-8 max-w-7xl mx-auto pb-12">
    <!-- Header Title -->
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Billing & Invoices</h1>
            <p class="text-slate-500 text-sm">Review generated invoices, track outstanding dues, and log payments.</p>
        </div>
        
        <div class="flex gap-3">
            <button onclick="toggleModal('modal_create_invoice')" class="bg-emerald-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow-md shadow-emerald-500/20 hover:opacity-90 flex items-center gap-2">
                <i class="fa-solid fa-file-invoice"></i> Create Invoice
            </button>
            <button onclick="toggleModal('modal_collect_payment')" class="bg-amber-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow-md shadow-amber-500/20 hover:opacity-90 flex items-center gap-2">
                <i class="fa-solid fa-money-bill-wave"></i> Collect Payment
            </button>
        </div>
    </div>

    <!-- Invoices Grid -->
    <div class="bg-white border border-slate-100 rounded-3xl shadow-sm p-6">
        <div class="overflow-x-auto w-full">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 uppercase font-bold text-xs">
                        <th class="py-4 px-4">Invoice Number</th>
                        <th class="py-4 px-4">Member Name</th>
                        <th class="py-4 px-4">Sub Total</th>
                        <th class="py-4 px-4">GST (Tax)</th>
                        <th class="py-4 px-4">Grand Total</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-4">Due Date</th>
                        <th class="py-4 px-4">Notes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-slate-700">
                    @forelse($invoices as $inv)
                        <tr>
                            <td class="py-4 px-4 font-mono text-xs font-bold text-slate-900">{{ $inv->invoice_number }}</td>
                            <td class="py-4 px-4 font-bold text-slate-950">{{ $inv->member->user->name }}</td>
                            <td class="py-4 px-4">₹{{ number_format($inv->sub_total, 2) }}</td>
                            <td class="py-4 px-4 text-slate-400">₹{{ number_format($inv->gst_amount, 2) }}</td>
                            <td class="py-4 px-4 font-extrabold text-slate-950">₹{{ number_format($inv->grand_total, 2) }}</td>
                            <td class="py-4 px-4">
                                <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full {{ $inv->status === 'paid' ? 'bg-green-100 text-green-700' : ($inv->status === 'partial' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                                    {{ $inv->status }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-slate-400 font-semibold">{{ $inv->due_date ? $inv->due_date->format('d M Y') : 'N/A' }}</td>
                            <td class="py-4 px-4 text-xs text-slate-400 italic max-w-xs truncate" title="{{ $inv->notes }}">{{ $inv->notes ?? 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400 font-medium">No billing records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 border-t border-slate-50 pt-4">
            {{ $invoices->links() }}
        </div>
    </div>
</div>

<!-- Add Member/Invoice/Payment Modal references -->
@include('admin.dashboard-modals-partial')
@endsection
