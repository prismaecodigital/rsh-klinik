@props(['name', 'image', 'schedule'])

<div class="group relative rounded-3xl shadow-soft overflow-hidden border border-brand/10 hover:-translate-y-1 transition-transform bg-white">
    <img src="{{ asset('images/'.$image) }}" alt="{{ $name }}" class="w-full h-auto block">

    <div class="absolute top-3 right-3 w-8 h-8 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-brand shadow-sm border border-brand/10 group-hover:scale-110 transition-transform">
        <i data-lucide="clock" class="w-4 h-4"></i>
    </div>

    <div class="absolute bottom-4 left-4 right-4 opacity-0 translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300 pointer-events-none">
        <div class="bg-brand text-white p-3 rounded-2xl shadow-xl text-center">
            <p class="text-[10px] font-bold">{{ $schedule }}</p>
        </div>
    </div>
</div>
