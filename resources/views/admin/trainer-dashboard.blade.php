@extends('layouts.admin')

@section('content')
<div class="flex flex-col gap-8 max-w-7xl mx-auto pb-12">
    <!-- Header Title -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Trainer Dashboard</h1>
            <p class="text-slate-500 text-sm">Hello, coach {{ Auth::user()->name }}! Here is your personal coaching hub.</p>
        </div>
        
        <div class="bg-white border border-slate-100 px-4 py-2.5 rounded-2xl shadow-sm text-sm font-semibold flex items-center gap-2">
            <span class="text-slate-400">Coaching Rating:</span>
            <span class="text-amber-500 font-extrabold"><i class="fa-solid fa-star"></i> {{ $trainer->rating }} / 5.0</span>
        </div>
    </div>

    <!-- Quick Stats Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm flex items-center justify-between hover-scale">
            <div>
                <span class="text-xs text-slate-400 font-bold uppercase block mb-1">Assigned Clients</span>
                <span class="text-2xl font-extrabold text-slate-900 mt-1 block">{{ $assignedMembers->count() }}</span>
                <span class="text-[10px] text-slate-400">Active personal trainees</span>
            </div>
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-people-group"></i>
            </div>
        </div>

        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm flex items-center justify-between hover-scale">
            <div>
                <span class="text-xs text-slate-400 font-bold uppercase block mb-1">Workout Routines</span>
                <span class="text-2xl font-extrabold text-slate-900 mt-1 block">{{ $assignedWorkoutsCount }}</span>
                <span class="text-[10px] text-slate-400">Custom plans assigned</span>
            </div>
            <div class="w-12 h-12 bg-cyan-50 text-cyan-600 rounded-2xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-dumbbell"></i>
            </div>
        </div>

        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm flex items-center justify-between hover-scale">
            <div>
                <span class="text-xs text-slate-400 font-bold uppercase block mb-1">Diet Routines</span>
                <span class="text-2xl font-extrabold text-slate-900 mt-1 block">{{ $assignedDietsCount }}</span>
                <span class="text-[10px] text-slate-400">Meal structures created</span>
            </div>
            <div class="w-12 h-12 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-utensils"></i>
            </div>
        </div>
    </div>

    <!-- Assigned Members Listing -->
    <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm">
        <h3 class="text-lg font-bold mb-6 text-slate-900 border-b border-slate-100 pb-3">My Assigned Clients</h3>
        
        <div class="overflow-x-auto w-full">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 uppercase font-bold text-xs">
                        <th class="py-3.5 px-4">Member Name</th>
                        <th class="py-3.5 px-4">Member Code</th>
                        <th class="py-3.5 px-4">Gender</th>
                        <th class="py-3.5 px-4">Goal</th>
                        <th class="py-3.5 px-4">Current Weight</th>
                        <th class="py-3.5 px-4">BMI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-slate-700">
                    @forelse($assignedMembers as $client)
                        <tr>
                            <td class="py-4 px-4 font-bold text-slate-950">{{ $client->user->name }}</td>
                            <td class="py-4 px-4">{{ $client->member_code }}</td>
                            <td class="py-4 px-4">{{ $client->gender }}</td>
                            <td class="py-4 px-4 max-w-xs truncate" title="{{ $client->goals }}">{{ $client->goals ?? 'General fitness' }}</td>
                            <td class="py-4 px-4 font-semibold">{{ $client->weight ?? '--' }} kg</td>
                            <td class="py-4 px-4">
                                <span class="font-bold {{ $client->bmi >= 25 ? 'text-amber-600' : 'text-green-600' }}">{{ $client->bmi ?? '--' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400 font-medium">No clients are currently assigned to you for personal training.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
