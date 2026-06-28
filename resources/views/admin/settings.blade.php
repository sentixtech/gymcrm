@extends('layouts.admin')

@section('content')
<div class="flex flex-col gap-8 max-w-7xl mx-auto pb-12">
    <!-- Header Title -->
    <div>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">System Settings & CMS</h1>
        <p class="text-slate-500 text-sm">Customize general business attributes, SMTP credentials, payment states, and dynamic web components.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- 1. General & Business Settings Form -->
        <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm">
            <h3 class="text-lg font-bold mb-6 text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i class="fa-solid fa-building text-blue-500"></i> Business Configuration
            </h3>
            
            <form action="{{ route('admin.settings.update') }}" method="POST" class="flex flex-col gap-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Gym Name</label>
                        <input type="text" name="gym_name" required value="{{ $generalSettings['gym_name'] ?? '' }}" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Support Email</label>
                        <input type="email" name="gym_email" required value="{{ $generalSettings['gym_email'] ?? '' }}" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm" />
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Support Phone</label>
                        <input type="text" name="gym_phone" required value="{{ $generalSettings['gym_phone'] ?? '' }}" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Tax Percentage (%)</label>
                        <input type="number" name="tax_percentage" required value="{{ $generalSettings['tax_percentage'] ?? '18' }}" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm" />
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Currency (Code)</label>
                        <input type="text" name="currency" required value="{{ $generalSettings['currency'] ?? 'INR' }}" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Currency Symbol</label>
                        <input type="text" name="currency_symbol" required value="{{ $generalSettings['currency_symbol'] ?? '₹' }}" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm" />
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Gym Address</label>
                    <textarea name="gym_address" rows="3" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm">{{ $generalSettings['gym_address'] ?? '' }}</textarea>
                </div>

                <button type="submit" class="primary-bg text-white font-bold py-3.5 rounded-xl mt-2 hover:opacity-95 shadow-md shadow-blue-500/10">Save Business Settings</button>
            </form>
        </div>

        <!-- 2. Dynamic Website CMS Customizer Form -->
        <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm">
            <h3 class="text-lg font-bold mb-6 text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i class="fa-solid fa-palette text-amber-500"></i> Dynamic Web CMS Customizer
            </h3>
            
            <form action="{{ route('admin.settings.cms') }}" method="POST" class="flex flex-col gap-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Hero Title</label>
                    <input type="text" name="hero_title" required value="{{ $cmsSettings['hero_title'] ?? '' }}" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm" />
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Hero Subtitle</label>
                    <textarea name="hero_subtitle" rows="3" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm">{{ $cmsSettings['hero_subtitle'] ?? '' }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Primary Color (Hex)</label>
                        <div class="flex gap-2 items-center">
                            <input type="color" name="primary_color" value="{{ $cmsSettings['primary_color'] ?? '#2563EB' }}" class="w-10 h-10 border border-slate-200 rounded-lg cursor-pointer shrink-0" />
                            <input type="text" readonly value="{{ $cmsSettings['primary_color'] ?? '#2563EB' }}" class="w-full bg-slate-50 border border-slate-200 px-4 py-2 rounded-xl text-slate-700 text-sm outline-none" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Secondary Color (Hex)</label>
                        <div class="flex gap-2 items-center">
                            <input type="color" name="secondary_color" value="{{ $cmsSettings['secondary_color'] ?? '#0F172A' }}" class="w-10 h-10 border border-slate-200 rounded-lg cursor-pointer shrink-0" />
                            <input type="text" readonly value="{{ $cmsSettings['secondary_color'] ?? '#0F172A' }}" class="w-full bg-slate-50 border border-slate-200 px-4 py-2 rounded-xl text-slate-700 text-sm outline-none" />
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Homepage About Text Preview</label>
                    <textarea name="about_content" rows="4" class="w-full bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 text-sm">{{ $cmsSettings['about_content'] ?? '' }}</textarea>
                </div>

                <button type="submit" class="bg-amber-600 text-white font-bold py-3.5 rounded-xl mt-2 hover:opacity-95 shadow-md shadow-amber-500/10">Save Web CMS Settings</button>
            </form>
        </div>
    </div>
</div>
@endsection
