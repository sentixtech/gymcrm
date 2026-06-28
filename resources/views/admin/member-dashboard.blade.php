@extends('layouts.admin')

@section('content')
<div class="flex flex-col gap-8 max-w-7xl mx-auto pb-12">
    <!-- Header Title -->
    <div>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Member Portal</h1>
        <p class="text-slate-500 text-sm">Hello, {{ Auth::user()->name }}! Track your workout cycles, meals, and body metrics.</p>
    </div>

    <!-- Top Grid: Membership & Water Tracker -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Membership Card -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm flex flex-col justify-between hover-scale">
            <div>
                <span class="text-xs text-slate-400 font-bold uppercase block mb-1">Active Subscription</span>
                @if($activeSubscription)
                    <h3 class="text-xl font-extrabold text-slate-900">{{ $activeSubscription->membership->name }}</h3>
                    <p class="text-xs text-slate-400 mt-1">Valid: {{ $activeSubscription->start_date->format('d M Y') }} - {{ $activeSubscription->end_date->format('d M Y') }}</p>
                    <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4 mt-4">
                        <span class="text-[10px] text-blue-600 font-bold uppercase block">Benefits Included</span>
                        <p class="text-xs text-slate-600 mt-1">{{ $activeSubscription->membership->benefits }}</p>
                    </div>
                @else
                    <h3 class="text-xl font-extrabold text-red-500">No Active Plan</h3>
                    <p class="text-xs text-slate-400 mt-1">Renew or upgrade to regain gym floor check-in access.</p>
                @endif
            </div>
            
            <div class="mt-6 flex items-center gap-3">
                <span class="text-xs font-bold uppercase px-3 py-1 rounded-full {{ $member->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    Status: {{ $member->status }}
                </span>
                <span class="text-xs text-slate-400 font-semibold">Code: {{ $member->member_code }}</span>
            </div>
        </div>

        <!-- Water Intake Logger -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm flex flex-col justify-between hover-scale">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs text-slate-400 font-bold uppercase">Daily Water Intake</span>
                    <i class="fa-solid fa-glass-water text-xl text-blue-500 animate-bounce"></i>
                </div>
                <h3 class="text-3xl font-extrabold text-blue-600" id="current_water_display">{{ $todayWater }} <span class="text-sm text-slate-400">ml</span></h3>
                <p class="text-xs text-slate-400 mt-1">Target hydration standard: 3000ml / day.</p>

                <form action="/admin/water-intake" method="POST" class="mt-4 flex gap-2">
                    @csrf
                    <input type="number" name="amount_ml" required min="50" step="50" placeholder="250" class="w-full bg-slate-50 border border-slate-200 px-3 py-2 rounded-xl focus:border-blue-500 outline-none text-sm text-slate-700" />
                    <button type="submit" class="primary-bg text-white px-4 py-2 rounded-xl text-xs font-bold shrink-0">Add Intake</button>
                </form>
            </div>
            
            <div class="w-full bg-slate-100 h-2.5 rounded-full mt-4 overflow-hidden">
                <div class="primary-bg h-full" style="width: {{ min(($todayWater / 3000) * 100, 100) }}%"></div>
            </div>
        </div>

        <!-- Body Weight Progress Log -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm flex flex-col justify-between hover-scale">
            <div>
                <span class="text-xs text-slate-400 font-bold uppercase block mb-1">Bodyweight Log</span>
                <h3 class="text-2xl font-extrabold text-slate-900">{{ $member->weight ?? '--' }} <span class="text-xs text-slate-400 font-normal">kg (Current)</span></h3>
                <p class="text-xs text-slate-400 mt-1">Height: {{ $member->height ?? '--' }}cm | BMI: {{ $member->bmi ?? '--' }}</p>

                <form action="/admin/weight-log" method="POST" class="mt-4 flex gap-2">
                    @csrf
                    <input type="number" step="0.1" name="weight" required placeholder="80.5" class="w-full bg-slate-50 border border-slate-200 px-3 py-2 rounded-xl focus:border-blue-500 outline-none text-sm text-slate-700" />
                    <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-xl text-xs font-bold shrink-0">Log Weight</button>
                </form>
            </div>
            
            <div class="text-xs text-slate-400 mt-4 flex justify-between border-t border-slate-100 pt-2.5">
                <span>Total check-ins: <strong>{{ $attendanceCount }}</strong></span>
                <span>Blood: <strong>{{ $member->blood_group }}</strong></span>
            </div>
        </div>
    </div>

    <!-- Workout & Diet Plans Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Assigned Workout Plan -->
        <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm">
            <h3 class="text-lg font-bold mb-6 text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i class="fa-solid fa-dumbbell text-blue-500"></i> Active Workout Plan
            </h3>
            
            @forelse($workoutPlans as $plan)
                <div class="flex flex-col gap-4">
                    <div class="flex justify-between items-center bg-slate-50 p-4 rounded-2xl">
                        <span class="font-extrabold text-slate-800">{{ $plan->name }}</span>
                        <span class="text-[10px] bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full font-bold">Assigned</span>
                    </div>
                    @if(is_array($plan->details))
                        <div class="flex flex-col gap-3">
                            @foreach($plan->details as $item)
                                <div class="border-b border-slate-50 pb-2.5">
                                    <h5 class="text-xs font-bold text-slate-400 uppercase">{{ $item['day'] ?? 'General' }}</h5>
                                    <ul class="flex flex-col gap-1 mt-1 text-sm text-slate-700">
                                        @foreach($item['exercises'] ?? [] as $ex)
                                            <li class="flex items-center justify-between">
                                                <span>{{ $ex['name'] ?? 'Exercise' }}</span>
                                                <span class="text-xs font-semibold text-slate-400">{{ $ex['sets'] ?? 3 }} sets x {{ $ex['reps'] ?? 10 }} reps</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-slate-500">Details: {{ $plan->details }}</p>
                    @endif
                </div>
            @empty
                <p class="text-xs text-slate-400 text-center py-6">No custom workout plans assigned. Consult your trainer.</p>
            @endforelse
        </div>

        <!-- Assigned Diet Plan -->
        <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm">
            <h3 class="text-lg font-bold mb-6 text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i class="fa-solid fa-seedling text-green-500"></i> Active Nutrition Diet Plan
            </h3>

            @forelse($dietPlans as $plan)
                <div class="flex flex-col gap-4">
                    <div class="flex justify-between items-center bg-slate-50 p-4 rounded-2xl">
                        <span class="font-extrabold text-slate-800">{{ $plan->name }}</span>
                        <span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-bold">Assigned</span>
                    </div>
                    @if(is_array($plan->details))
                        <div class="flex flex-col gap-3">
                            @foreach($plan->details as $item)
                                <div class="border-b border-slate-50 pb-2.5 flex justify-between items-start gap-4">
                                    <div>
                                        <h5 class="text-xs font-bold text-slate-400 uppercase">{{ $item['meal'] ?? 'Meal' }}</h5>
                                        <ul class="text-sm text-slate-700 mt-1">
                                            @foreach($item['items'] ?? [] as $food)
                                                <li>{{ $food['name'] ?? 'Food item' }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs text-slate-400 block">{{ $item['time'] ?? '' }}</span>
                                        <span class="text-xs font-bold text-green-600 block">{{ $item['calories'] ?? 0 }} kcal</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-slate-500">Details: {{ $plan->details }}</p>
                    @endif
                </div>
            @empty
                <p class="text-xs text-slate-400 text-center py-6">No custom diet plans assigned. Consult your trainer.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
