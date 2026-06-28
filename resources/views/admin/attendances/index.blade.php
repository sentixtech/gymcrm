@extends('layouts.admin')

@section('content')
<div class="flex flex-col gap-8 max-w-7xl mx-auto pb-12">
    <!-- Header Title -->
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Attendance Logs</h1>
            <p class="text-slate-500 text-sm">Review real-time member check-ins, check-outs, and late statuses.</p>
        </div>
        
        <!-- Quick scan card inline -->
        <form action="{{ route('admin.attendances.scan') }}" method="POST" class="bg-white border border-slate-100 p-2.5 rounded-2xl flex items-center gap-2.5 shadow-sm max-w-sm w-full">
            @csrf
            <input type="text" name="member_code" required placeholder="Scan Member Code (MEM-XXXXX)..." class="bg-slate-50 border border-slate-200 px-3.5 py-2.5 rounded-xl text-xs outline-none text-slate-700 w-full focus:border-blue-500" />
            <button type="submit" class="primary-bg text-white px-4 py-2.5 rounded-xl font-bold text-xs shrink-0 shadow-md shadow-blue-500/10">Log Entrance</button>
        </form>
    </div>

    <!-- Attendance Table -->
    <div class="bg-white border border-slate-100 rounded-3xl shadow-sm p-6">
        <div class="overflow-x-auto w-full">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 uppercase font-bold text-xs">
                        <th class="py-4 px-4">User Name</th>
                        <th class="py-4 px-4">Role</th>
                        <th class="py-4 px-4">Log Date</th>
                        <th class="py-4 px-4">Check In</th>
                        <th class="py-4 px-4">Check Out</th>
                        <th class="py-4 px-4">Method</th>
                        <th class="py-4 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-slate-700">
                    @forelse($attendances as $att)
                        <tr>
                            <td class="py-4 px-4 font-bold text-slate-950">{{ $att->user->name }}</td>
                            <td class="py-4 px-4">
                                <span class="bg-slate-100 text-slate-600 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">
                                    {{ $att->user->roles->first()->name ?? 'Member' }}
                                </span>
                            </td>
                            <td class="py-4 px-4 font-semibold text-slate-600">{{ $att->date->format('d M Y') }}</td>
                            <td class="py-4 px-4 font-bold text-blue-600">{{ $att->check_in }}</td>
                            <td class="py-4 px-4 font-bold text-slate-400">{{ $att->check_out ?? '--:--' }}</td>
                            <td class="py-4 px-4 uppercase font-bold text-[10px] text-slate-400">{{ $att->check_in_method }}</td>
                            <td class="py-4 px-4">
                                <span class="text-xs font-bold uppercase px-2 py-0.5 rounded-full {{ $att->status === 'present' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $att->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400 font-medium">No check-in entries logged today.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 border-t border-slate-50 pt-4">
            {{ $attendances->links() }}
        </div>
    </div>
</div>
@endsection
