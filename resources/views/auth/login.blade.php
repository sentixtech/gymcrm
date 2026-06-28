@extends('layouts.app')

@section('content')
<section class="py-24 bg-slate-50 flex items-center justify-center px-6">
    <div class="bg-white border border-slate-100 shadow-xl rounded-3xl p-8 md:p-10 max-w-md w-full hover-scale">
        <div class="text-center mb-8">
            <span class="primary-bg text-white px-3 py-1.5 rounded-xl text-lg font-black shadow-md shadow-blue-500/20">S</span>
            <h2 class="text-2xl font-extrabold text-slate-900 mt-4 mb-1">Unified Portal Login</h2>
            <p class="text-sm text-slate-400">Access your members, schedules, payments, and stats.</p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="flex flex-col gap-5">
            @csrf
            
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Email Address</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input type="email" name="email" required placeholder="name@domain.com" class="w-full bg-slate-50 border border-slate-200 pl-10 pr-4 py-3.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 transition-colors" value="{{ old('email') }}" />
                </div>
                @error('email')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" name="password" required placeholder="••••••••" class="w-full bg-slate-50 border border-slate-200 pl-10 pr-4 py-3.5 rounded-xl focus:border-blue-500 outline-none text-slate-700 transition-colors" />
                </div>
            </div>

            <div class="flex items-center justify-between text-sm mt-1">
                <label class="flex items-center gap-2 cursor-pointer text-slate-600">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300" />
                    Remember Me
                </label>
                <a href="#" class="text-blue-600 font-bold hover:underline">Forgot Password?</a>
            </div>

            <button type="submit" class="primary-bg text-white font-bold py-4 rounded-xl mt-4 hover:opacity-95 shadow-lg shadow-blue-500/20">
                Log In to Portal
            </button>
        </form>

        <div class="text-center mt-8 text-sm text-slate-500">
            Don't have an active membership? 
            <a href="{{ route('register') }}" class="text-blue-600 font-bold hover:underline">Sign Up Now</a>
        </div>
    </div>
</section>
@endsection
