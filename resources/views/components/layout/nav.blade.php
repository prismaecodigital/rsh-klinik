@props(['links', 'cta', 'brandName'])

<nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-lg border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <div class="shrink-0 flex items-center">
                <img src="{{ asset('images/logo-rsh-klinik.png') }}" alt="{{ $brandName }}" class="h-12 w-auto">
            </div>

            <div class="hidden md:flex items-center gap-8">
                @foreach ($links as $link)
                    <a href="{{ $link['href'] }}" data-nav-link class="text-slate-600 hover:text-brand font-medium">{{ $link['label'] }}</a>
                @endforeach
            </div>

            <div class="hidden md:flex items-center gap-4">
                <x-ui.button :href="$cta['href']" :icon="$cta['icon']" class="px-6 rounded-full font-semibold shadow-lg shadow-brand/30">
                    {{ $cta['label'] }}
                </x-ui.button>
            </div>

            <div class="md:hidden flex items-center gap-4">
                <button id="mobile-menu-btn" type="button" class="text-slate-900">
                    <i data-lucide="menu" class="w-8 h-8"></i>
                </button>
            </div>
        </div>
    </div>

    <div id="mobile-menu" class="hidden md:hidden bg-white border-b border-slate-100 p-4 absolute w-full shadow-lg">
        <div class="flex flex-col gap-4 text-lg">
            @foreach ($links as $link)
                <a href="{{ $link['href'] }}" class="font-medium text-slate-700">{{ $link['label'] }}</a>
            @endforeach
        </div>
    </div>
</nav>
