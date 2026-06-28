@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-[85vh] flex items-center justify-center overflow-hidden py-24 bg-gradient-to-br from-slate-900 via-slate-800 to-blue-950 text-white px-6 md:px-12">
    <!-- Visual background graphic blobs -->
    <div class="absolute top-1/4 left-1/10 w-96 h-96 bg-blue-600/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-1/4 right-1/10 w-96 h-96 bg-cyan-500/10 rounded-full blur-3xl"></div>

    <div class="max-w-6xl mx-auto w-full grid grid-cols-1 md:grid-cols-2 gap-12 items-center relative z-10">
        <div class="flex flex-col gap-6 text-left">
            <span class="inline-flex items-center gap-2 bg-blue-500/10 border border-blue-500/30 text-blue-400 text-xs font-bold uppercase tracking-widest px-3.5 py-1.5 rounded-full w-fit">
                <i class="fa-solid fa-bolt animate-pulse text-amber-400"></i> Premium Fitness SaaS System
            </span>
            <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight leading-tight">
                {{ \App\Models\CmsSetting::getVal('hero_title', 'Transform Your Mind, Body, and Life') }}
            </h1>
            <p class="text-slate-300 md:text-lg max-w-lg leading-relaxed">
                {{ \App\Models\CmsSetting::getVal('hero_subtitle', 'Join the ultimate fitness destination. Professional trainers, customized plans, and state-of-the-art facilities.') }}
            </p>
            <div class="flex flex-wrap gap-4 mt-2">
                <a href="{{ route('register') }}" class="primary-bg text-white px-8 py-4 rounded-2xl font-bold hover:opacity-95 shadow-lg shadow-blue-500/30 hover-scale">
                    {{ \App\Models\CmsSetting::getVal('hero_cta_text', 'Get Started Today') }}
                </a>
                <a href="#plans" class="border border-slate-700 hover:border-slate-500 text-white px-8 py-4 rounded-2xl font-bold transition-colors hover-scale">
                    View Plans
                </a>
            </div>
        </div>
        
        <!-- Hero Right Side Stats Grid/Mockup -->
        <div class="relative flex justify-center">
            <div class="bg-white/10 backdrop-blur-xl border border-white/10 rounded-3xl p-8 max-w-md w-full shadow-2xl relative">
                <h3 class="text-xl font-bold mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-chart-line text-blue-400"></i> Elite Fitness Dashboard
                </h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white/5 border border-white/5 p-4 rounded-2xl">
                        <span class="text-xs text-slate-400 block mb-1">Active Members</span>
                        <span class="text-3xl font-extrabold text-blue-400">1.2K+</span>
                    </div>
                    <div class="bg-white/5 border border-white/5 p-4 rounded-2xl">
                        <span class="text-xs text-slate-400 block mb-1">Expert Trainers</span>
                        <span class="text-3xl font-extrabold text-green-400">12+</span>
                    </div>
                    <div class="bg-white/5 border border-white/5 p-4 rounded-2xl col-span-2 flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-400 block mb-1">Personal Workouts</span>
                            <span class="text-sm font-semibold">Custom Assigned Plans</span>
                        </div>
                        <i class="fa-solid fa-dumbbell text-2xl text-cyan-400"></i>
                    </div>
                </div>

                <!-- Small float badge -->
                <div class="absolute -top-6 -right-6 bg-blue-600 px-4 py-2.5 rounded-2xl shadow-xl font-bold text-sm flex items-center gap-2 animate-bounce">
                    <i class="fa-solid fa-award text-yellow-400"></i> #1 Gym Hub
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="py-24 px-6 md:px-12 max-w-7xl mx-auto">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
        <div>
            <div class="relative">
                <!-- Placeholder Image utilizing styles -->
                <div class="bg-gradient-to-tr from-slate-900 to-blue-600 w-full h-[400px] rounded-3xl shadow-xl flex items-center justify-center text-white">
                    <i class="fa-solid fa-dumbbell text-8xl opacity-30 animate-pulse"></i>
                </div>
                <div class="absolute -bottom-8 -right-8 bg-white border border-slate-100 rounded-3xl p-6 shadow-xl hidden sm:flex items-center gap-4 max-w-xs">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-xl font-bold">
                        10+
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800">Years Experience</h4>
                        <p class="text-xs text-slate-400">Helping members grow</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex flex-col gap-6">
            <span class="text-blue-600 font-bold uppercase tracking-wider text-xs">About Our Gym</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900">
                Crush Your Fitness Goals with Elite Training
            </h2>
            <p class="text-slate-600 leading-relaxed">
                {{ \App\Models\CmsSetting::getVal('about_content', 'Sentix Gym is dedicated to giving you an elite fitness journey. Our certified trainers and premium equipment keep you motivated to crush your limits.') }}
            </p>
            <div class="grid grid-cols-2 gap-6 mt-2">
                <div class="flex gap-3">
                    <i class="fa-solid fa-check-double text-blue-600 text-xl mt-1"></i>
                    <div>
                        <h5 class="font-bold text-slate-800">Modern Equipment</h5>
                        <p class="text-xs text-slate-400">Premium cardio and strength systems.</p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <i class="fa-solid fa-check-double text-blue-600 text-xl mt-1"></i>
                    <div>
                        <h5 class="font-bold text-slate-800">Professional Staff</h5>
                        <p class="text-xs text-slate-400">Certified trainers for custom meal/workout logs.</p>
                    </div>
                </div>
            </div>
            <a href="{{ route('about') }}" class="primary-bg text-white px-6 py-3 rounded-xl font-bold w-fit mt-4 hover:opacity-90 shadow-md shadow-blue-500/10">
                Read More About Us
            </a>
        </div>
    </div>
</section>

<!-- Membership Pricing Section -->
<section id="plans" class="py-24 bg-slate-50 border-y border-slate-100 px-6 md:px-12">
    <div class="max-w-7xl mx-auto flex flex-col items-center gap-12">
        <div class="text-center flex flex-col gap-3">
            <span class="text-blue-600 font-bold uppercase tracking-wider text-xs">Pricing & Plans</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900">Choose Your Membership</h2>
            <p class="text-slate-500 max-w-md">No hidden fees. Select a package that fits your training volume.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 w-full">
            @foreach($memberships as $plan)
                <div class="bg-white border border-slate-100 rounded-3xl p-8 flex flex-col justify-between shadow-sm hover:shadow-xl transition-all duration-300 hover-scale relative overflow-hidden">
                    @if($plan->duration_type === 'yearly')
                        <div class="absolute top-0 right-0 bg-blue-600 text-white text-xs font-extrabold uppercase px-4 py-1.5 rounded-bl-2xl">
                            Best Value
                        </div>
                    @endif
                    <div>
                        <h4 class="font-extrabold text-xl text-slate-900 mb-2">{{ $plan->name }}</h4>
                        <div class="flex items-baseline gap-1 my-6">
                            <span class="text-4xl font-extrabold text-slate-900">₹{{ number_format($plan->price, 0) }}</span>
                            <span class="text-xs text-slate-400 font-semibold">/ {{ $plan->duration_count }} {{ $plan->duration_type }}</span>
                        </div>
                        <p class="text-xs text-slate-400 mb-6">+ {{ number_format($plan->gst_percent, 0) }}% GST applied at checkout</p>
                        
                        <hr class="border-slate-100 mb-6" />

                        <ul class="flex flex-col gap-3 text-sm text-slate-600 mb-8">
                            <li class="flex items-center gap-2.5">
                                <i class="fa-solid fa-circle-check text-green-500 text-base"></i>
                                <span>{{ $plan->benefits }}</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <i class="fa-solid fa-circle-check text-green-500 text-base"></i>
                                <span>Full Branch floor access</span>
                            </li>
                            @if(isset($plan->freeze_rules['allow_freeze']) && $plan->freeze_rules['allow_freeze'])
                                <li class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-circle-check text-green-500 text-base"></i>
                                    <span>Freeze allowed (up to {{ $plan->freeze_rules['max_days'] }} days)</span>
                                </li>
                            @else
                                <li class="flex items-center gap-2.5 text-slate-400">
                                    <i class="fa-solid fa-circle-xmark text-slate-300 text-base"></i>
                                    <span>No freeze allowed</span>
                                </li>
                            @endif
                        </ul>
                    </div>

                    <a href="{{ route('register') }}" class="block text-center w-full py-3.5 rounded-2xl font-bold {{ $plan->duration_type === 'yearly' ? 'primary-bg text-white shadow-lg shadow-blue-500/20' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }} transition-colors">
                        Select Package
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- BMI Calculator Section -->
<section class="py-24 px-6 md:px-12 max-w-7xl mx-auto">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
        <div class="flex flex-col gap-6">
            <span class="text-blue-600 font-bold uppercase tracking-wider text-xs">Health Tools</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900">Calculate Your BMI Index</h2>
            <p class="text-slate-600 leading-relaxed">
                Body Mass Index (BMI) is a measure of body fat based on height and weight that applies to adult men and women. Use our live calculator to check your status instantly.
            </p>
            
            <div class="bg-slate-50 border border-slate-100 rounded-3xl p-8 flex flex-col gap-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Height (cm)</label>
                        <input type="number" id="bmi_height" placeholder="175" class="w-full bg-white border border-slate-200 px-4 py-3 rounded-xl focus:border-blue-500 outline-none text-slate-700" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Weight (kg)</label>
                        <input type="number" id="bmi_weight" placeholder="70" class="w-full bg-white border border-slate-200 px-4 py-3 rounded-xl focus:border-blue-500 outline-none text-slate-700" />
                    </div>
                </div>
                <button type="button" id="btn_calc_bmi" class="primary-bg text-white font-bold py-3.5 rounded-xl mt-2 hover:opacity-95 shadow-md shadow-blue-500/10">
                    Calculate BMI Status
                </button>
            </div>
        </div>

        <div class="flex justify-center">
            <div id="bmi_result_card" class="bg-white border border-slate-100 shadow-xl rounded-3xl p-8 max-w-sm w-full text-center hidden">
                <div class="w-20 h-20 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-3xl font-extrabold mx-auto mb-6" id="bmi_value">
                    --
                </div>
                <h4 class="font-extrabold text-xl text-slate-900 mb-2">Your BMI Status</h4>
                <p class="text-sm font-semibold mb-4" id="bmi_status">Status</p>
                <p class="text-xs text-slate-400" id="bmi_desc">BMI descriptions here.</p>
            </div>
            
            <div id="bmi_placeholder" class="bg-slate-100 w-full max-w-sm h-64 rounded-3xl flex items-center justify-center text-slate-400 border border-slate-200 border-dashed">
                <p class="text-sm text-center px-6"><i class="fa-solid fa-calculator text-3xl mb-3 block text-blue-500"></i> Submit details on the left to see BMI classification details.</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-24 bg-slate-900 text-white px-6 md:px-12">
    <div class="max-w-7xl mx-auto flex flex-col items-center gap-12">
        <div class="text-center flex flex-col gap-3">
            <span class="text-blue-400 font-bold uppercase tracking-wider text-xs">Reviews</span>
            <h2 class="text-3xl md:text-4xl font-extrabold">What Members Say</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 w-full">
            @foreach(\App\Models\CmsSetting::getVal('testimonials', []) as $testi)
                <div class="bg-white/5 border border-white/5 rounded-3xl p-8 flex flex-col justify-between hover:border-white/10 transition-colors">
                    <p class="text-slate-300 italic mb-6">
                        "{{ $testi['quote'] }}"
                    </p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold">
                            {{ substr($testi['name'], 0, 1) }}
                        </div>
                        <div>
                            <h5 class="font-bold">{{ $testi['name'] }}</h5>
                            <span class="text-xs text-slate-500">{{ $testi['role'] }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Blog Section -->
<section class="py-24 px-6 md:px-12 max-w-7xl mx-auto">
    <div class="flex flex-col items-center gap-12">
        <div class="text-center flex flex-col gap-3">
            <span class="text-blue-600 font-bold uppercase tracking-wider text-xs">Blogs & News</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900">Latest Articles</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 w-full">
            @forelse($blogs as $blog)
                <div class="bg-white border border-slate-100 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-shadow duration-300">
                    <div class="h-48 bg-slate-900 flex items-center justify-center text-white">
                        <i class="fa-solid fa-newspaper text-5xl opacity-20"></i>
                    </div>
                    <div class="p-6">
                        <span class="text-xs text-blue-600 font-bold uppercase">{{ $blog->category->name }}</span>
                        <h4 class="font-extrabold text-lg text-slate-900 mt-2 mb-3">{{ $blog->title }}</h4>
                        <p class="text-slate-500 text-sm line-clamp-2 mb-4">{{ strip_tags($blog->content) }}</p>
                        <a href="{{ route('blog.detail', $blog->slug) }}" class="text-blue-600 font-bold text-sm flex items-center gap-1.5 hover:underline">
                            Read Article <i class="fa-solid fa-arrow-right-long"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center text-slate-400 py-12">
                    No articles published yet. Check back soon!
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Live BMI Calculation Script -->
<script>
    $(document).ready(function() {
        $('#btn_calc_bmi').click(function() {
            let height = parseFloat($('#bmi_height').val());
            let weight = parseFloat($('#bmi_weight').val());

            if (!height || !weight || height <= 0 || weight <= 0) {
                Swal.fire({
                    title: 'Invalid Input',
                    text: 'Please provide positive numerical values for height and weight.',
                    icon: 'warning',
                    confirmButtonColor: '#2563EB'
                });
                return;
            }

            // BMI = weight(kg) / (height(m)^2)
            let heightM = height / 100;
            let bmi = weight / (heightM * heightM);
            bmi = Math.round(bmi * 100) / 100;

            let status = '';
            let desc = '';
            let color = '';

            if (bmi < 18.5) {
                status = 'Underweight';
                desc = 'You fall within the underweight range. Consider speaking with a dietitian to establish healthy weight-gain goals.';
                color = '#06B6D4'; // Info Cyan
            } else if (bmi >= 18.5 && bmi < 24.9) {
                status = 'Normal Weight';
                desc = 'You fall within the normal/healthy weight range. Great job! Keep up the balanced diet and regular physical training.';
                color = '#22C55E'; // Success Green
            } else if (bmi >= 24.9 && bmi < 29.9) {
                status = 'Overweight';
                desc = 'You fall within the overweight range. Standard cardio training, strength cycles, and calorie-deficit plans can assist.';
                color = '#F59E0B'; // Warning Orange
            } else {
                status = 'Obese';
                desc = 'You fall within the obese range. We recommend planning a structured weight loss regime with one of our certified trainers.';
                color = '#EF4444'; // Danger Red
            }

            $('#bmi_value').text(bmi).css('background-color', color + '15').css('color', color);
            $('#bmi_status').text(status).css('color', color);
            $('#bmi_desc').text(desc);

            $('#bmi_placeholder').addClass('hidden');
            $('#bmi_result_card').removeClass('hidden');
        });
    });
</script>
@endsection
