@extends('layouts.app')

@section('content')
<section class="py-20 bg-slate-50 border-b border-slate-100 px-6">
    <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 bg-white rounded-3xl p-8 md:p-12 shadow-sm border border-slate-100 items-center">
        <div>
            <span class="text-blue-600 font-bold uppercase tracking-wider text-xs">Get In Touch</span>
            <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 mt-2 mb-6">Contact Sentix Gym</h1>
            <p class="text-slate-500 mb-8 leading-relaxed">
                Have questions about our plans, personal training availability, or corporate packages? Drop us a line and our receptionist team will reach out.
            </p>
            
            <ul class="flex flex-col gap-6 text-slate-600">
                <li class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800">Branch Address</h4>
                        <p class="text-sm text-slate-400">{{ \App\Models\Setting::getVal('gym_address', '123 Health Ave, Suite 100, Metropolis') }}</p>
                    </div>
                </li>
                <li class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-phone-volume"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800">Phone Support</h4>
                        <p class="text-sm text-slate-400">{{ \App\Models\Setting::getVal('gym_phone', '+1 (555) 000-1122') }}</p>
                    </div>
                </li>
                <li class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-envelope-open-text"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800">Email Help</h4>
                        <p class="text-sm text-slate-400">{{ \App\Models\Setting::getVal('gym_email', 'support@sentixgym.com') }}</p>
                    </div>
                </li>
            </ul>
        </div>

        <!-- Contact Form -->
        <form action="{{ route('contact.submit') }}" method="POST" class="flex flex-col gap-5">
            @csrf
            <input type="hidden" name="source" value="website" />
            
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Your Full Name</label>
                <input type="text" name="name" required placeholder="John Doe" class="w-full bg-slate-50 border border-slate-200 px-4 py-3.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 transition-colors" />
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Email Address</label>
                <input type="email" name="email" required placeholder="john@example.com" class="w-full bg-slate-50 border border-slate-200 px-4 py-3.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 transition-colors" />
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Contact Number</label>
                <input type="text" name="phone" placeholder="+1 (555) 000-0000" class="w-full bg-slate-50 border border-slate-200 px-4 py-3.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 transition-colors" />
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Your Message / Query</label>
                <textarea name="notes" rows="4" placeholder="Tell us about your fitness goals..." class="w-full bg-slate-50 border border-slate-200 px-4 py-3.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 transition-colors"></textarea>
            </div>

            <button type="submit" class="primary-bg text-white font-bold py-4 rounded-xl mt-2 hover:opacity-95 shadow-md shadow-blue-500/10 hover-scale">
                Submit Inquiry
            </button>
        </form>
    </div>
</section>
@endsection
