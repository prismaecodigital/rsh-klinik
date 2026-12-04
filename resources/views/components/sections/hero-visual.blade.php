@props(['image', 'alt', 'badge'])

<div class="absolute inset-0 bg-linear-to-tr from-brand to-teal-300 rounded-[2rem] rotate-3 scale-105 opacity-20 blur-lg"></div>

<img src="{{ asset('images/'.$image) }}" alt="{{ $alt }}" class="relative rounded-[2rem] shadow-2xl object-cover h-[350px] sm:h-[400px] lg:h-[500px] w-full border-4 border-white">

<div class="absolute -bottom-4 sm:-bottom-6 -left-4 sm:-left-6 bg-white p-3 sm:p-4 rounded-2xl shadow-xl border border-slate-100 flex items-center gap-3 sm:gap-4">
    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-green-100 rounded-full flex items-center justify-center text-green-600 shrink-0">
        <i data-lucide="shield-check" class="w-5 h-5 sm:w-6 sm:h-6"></i>
    </div>
    <div>
        <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">{{ $badge['label'] }}</p>
        <p class="font-bold text-slate-900 text-sm">{{ $badge['text'] }}</p>
    </div>
</div>
