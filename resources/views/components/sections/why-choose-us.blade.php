@props(['whyUs'])

<section id="fasilitas" class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-linear-to-b from-white to-slate-50 -z-10"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4 text-center">{{ $whyUs['title'] }}</h2>
            <p class="text-lg text-slate-600 text-center">{{ $whyUs['subtitle'] }}</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
            @foreach ($whyUs['pillars'] as $pillar)
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 {{ isset($pillar['wide']) ? 'sm:col-span-2 lg:col-span-2' : '' }}">
                    <span class="text-3xl block mb-3">{{ $pillar['emoji'] }}</span>
                    <h4 class="font-bold text-slate-900 mb-1">{{ $pillar['title'] }}</h4>
                    <p class="text-sm text-slate-600">{{ $pillar['text'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="bg-brand text-white rounded-[2rem] p-8 md:p-12 shadow-xl shadow-brand/20">
            <h3 class="text-2xl font-bold mb-8 text-center border-b border-white/20 pb-6">{{ $whyUs['ccrc']['title'] }}</h3>

            <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-6 text-center">
                @foreach ($whyUs['ccrc']['highlights'] as $highlight)
                    <div class="flex flex-col items-center">
                        <div class="bg-white/20 p-4 rounded-full mb-4">
                            <i data-lucide="{{ $highlight['icon'] }}" class="w-8 h-8"></i>
                        </div>
                        <span class="font-semibold text-lg">{{ $highlight['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
