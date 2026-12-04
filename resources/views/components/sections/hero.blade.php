@props(['hero'])

<section id="beranda" class="pt-16 pb-24 lg:pt-24 lg:pb-32 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 items-center">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-light text-brand font-semibold text-sm mb-6 border border-brand/20">
                    <i data-lucide="clock" class="w-4 h-4 text-brand"></i> {{ $hero['hoursLabel'] }}
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-slate-900 leading-tight mb-6">{{ $hero['title'] }}</h1>
                <p class="text-2xl font-bold text-brand mb-5 leading-tight">{{ $hero['tagline'] }}</p>

                <div class="relative block lg:hidden mb-12">
                    <x-sections.hero-visual :image="$hero['image']" :alt="$hero['image_alt']" :badge="$hero['badge']" />
                </div>

                @foreach ($hero['paragraphs'] as $paragraph)
                    <p class="text-lg text-slate-600 {{ $loop->last ? 'mb-8' : 'mb-5' }} leading-relaxed">{{ $paragraph }}</p>
                @endforeach

                <div class="flex flex-col sm:flex-row gap-4 mb-8">
                    <x-ui.button :href="$hero['cta']['href']" :icon="$hero['cta']['icon']" class="rounded-full px-8 font-bold text-lg shadow-lg shadow-brand/30 w-full sm:w-auto">
                        {{ $hero['cta']['label'] }}
                    </x-ui.button>
                </div>
            </div>

            <div class="relative hidden lg:block">
                <x-sections.hero-visual :image="$hero['image']" :alt="$hero['image_alt']" :badge="$hero['badge']" />
            </div>
        </div>
    </div>
</section>
