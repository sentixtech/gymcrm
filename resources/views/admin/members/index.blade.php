@extends('layouts.admin')

@section('content')
<div class="flex flex-col gap-8 max-w-7xl mx-auto pb-12">
    <!-- Header Title -->
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Members Directory</h1>
            <p class="text-slate-500 text-sm">Review, filter, and add members registered across branches.</p>
        </div>
        
        <button onclick="toggleModal('modal_add_member')" class="primary-bg text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow-md shadow-blue-500/20 hover:opacity-90 flex items-center gap-2">
            <i class="fa-solid fa-user-plus"></i> Add New Member
        </button>
    </div>

    <!-- Members Table Card -->
    <div class="bg-white border border-slate-100 rounded-3xl shadow-sm p-6">
        <div class="overflow-x-auto w-full">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 uppercase font-bold text-xs">
                        <th class="py-4 px-4">Member Name</th>
                        <th class="py-4 px-4">Code</th>
                        <th class="py-4 px-4">Email</th>
                        <th class="py-4 px-4">Branch</th>
                        <th class="py-4 px-4">Role / Permissions</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-4">Joined Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-slate-700">
                    @forelse($members as $m)
                        <tr>
                            <td class="py-4 px-4 font-bold text-slate-950">{{ $m->user->name }}</td>
                            <td class="py-4 px-4 font-mono text-xs">{{ $m->member_code }}</td>
                            <td class="py-4 px-4">{{ $m->user->email }}</td>
                            <td class="py-4 px-4 font-semibold text-slate-600">{{ $m->branch->name ?? 'N/A' }}</td>
                            <td class="py-4 px-4">
                                <span class="bg-slate-100 text-slate-700 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">Member</span>
                            </td>
                            <td class="py-4 px-4">
                                <span class="text-xs font-bold uppercase px-2 py-0.5 rounded-full {{ $m->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $m->status }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-slate-400 font-medium">{{ $m->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400 font-medium">No members found in the directory.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 border-t border-slate-50 pt-4">
            {{ $members->links() }}
        </div>
    </div>
</div>

<!-- Add Member Modal Reference -->
@include('admin.dashboard-modals-partial')
@endsection
