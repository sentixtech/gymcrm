@extends('layouts.app')

@section('content')
<section class="py-24 bg-slate-50 flex items-center justify-center px-6">
    <div class="bg-white border border-slate-100 shadow-xl rounded-3xl p-8 md:p-10 max-w-lg w-full hover-scale">
        <div class="text-center mb-8">
            <span class="primary-bg text-white px-3 py-1.5 rounded-xl text-lg font-black shadow-md shadow-blue-500/20">S</span>
            <h2 class="text-2xl font-extrabold text-slate-900 mt-4 mb-1">Create Member Account</h2>
            <p class="text-sm text-slate-400">Join Sentix Gym and begin logging your custom fitness journey.</p>
        </div>

        <form action="{{ route('register') }}" method="POST" class="flex flex-col gap-4">
            @csrf
            
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Full Name</label>
                <input type="text" name="name" required placeholder="John Doe" class="w-full bg-slate-50 border border-slate-200 px-4 py-3 rounded-xl focus:border-blue-500 outline-none text-slate-700 transition-colors" value="{{ old('name') }}" />
                @error('name') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Email Address</label>
                <input type="email" name="email" required placeholder="john@example.com" class="w-full bg-slate-50 border border-slate-200 px-4 py-3 rounded-xl focus:border-blue-500 outline-none text-slate-700 transition-colors" value="{{ old('email') }}" />
                @error('email') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Gender</label>
                    <select name="gender" required class="w-full bg-slate-50 border border-slate-200 px-4 py-3 rounded-xl focus:border-blue-500 outline-none text-slate-700 transition-colors">
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Date of Birth</label>
                    <input type="date" name="dob" required class="w-full bg-slate-50 border border-slate-200 px-4 py-3 rounded-xl focus:border-blue-500 outline-none text-slate-700 transition-colors" value="{{ old('dob') }}" />
                    @error('dob') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Contact Number</label>
                <input type="text" name="phone" required placeholder="+1 (555) 012-3456" class="w-full bg-slate-50 border border-slate-200 px-4 py-3 rounded-xl focus:border-blue-500 outline-none text-slate-700 transition-colors" value="{{ old('phone') }}" />
                @error('phone') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Password</label>
                    <input type="password" name="password" required placeholder="••••••••" class="w-full bg-slate-50 border border-slate-200 px-4 py-3 rounded-xl focus:border-blue-500 outline-none text-slate-700 transition-colors" />
                    @error('password') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Confirm Password</label>
                    <input type="password" name="password_confirmation" required placeholder="••••••••" class="w-full bg-slate-50 border border-slate-200 px-4 py-3 rounded-xl focus:border-blue-500 outline-none text-slate-700 transition-colors" />
                </div>
            </div>

            <button type="submit" class="primary-bg text-white font-bold py-4 rounded-xl mt-4 hover:opacity-95 shadow-lg shadow-blue-500/20">
                Register & Pick Membership
            </button>
        </form>

        <div class="text-center mt-8 text-sm text-slate-500">
            Already registered? 
            <a href="{{ route('login') }}" class="text-blue-600 font-bold hover:underline">Log In Here</a>
        </div>
    </div>
</section>
@endsection
