@extends('layouts.app')

@section('content')
<section class="py-20 px-6 max-w-4xl mx-auto">
    <div class="bg-white border border-slate-100 rounded-3xl p-8 md:p-12 shadow-sm">
        <span class="text-blue-600 font-bold uppercase tracking-wider text-xs">Official Document</span>
        <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 mt-2 mb-8 border-b border-slate-100 pb-4">
            {{ $title }}
        </h1>
        
        <div class="prose prose-slate max-w-none text-slate-600 leading-relaxed space-y-6">
            {!! nl2br(e($content)) !!}
        </div>
    </div>
</section>
@endsection
