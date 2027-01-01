@props(['links', 'cta', 'brandName'])

<nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-lg border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <div class="shrink-0 flex items-center">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('images/logo-rsh-klinik.png') }}" alt="{{ $brandName }}" class="h-12 w-auto">
                </a>
            </div>

            <div class="hidden lg:flex items-center gap-8">
                @foreach ($links as $link)
                    @if (isset($link['children']))
                        <div class="relative" data-dropdown>
                            <button type="button" data-dropdown-toggle aria-expanded="false" class="gap-1 text-slate-600 hover:text-brand font-medium cursor-pointer">
                                {{ $link['label'] }}
                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                            </button>
                            <div data-dropdown-menu class="hidden absolute left-1/2 -translate-x-1/2 top-full w-48 rounded-2xl bg-white border border-slate-100 shadow-lg p-2">
                                @foreach ($link['children'] as $child)
                                    <a href="{{ $child['href'] }}" data-nav-link class="block rounded-xl px-4 py-3 text-slate-600 hover:bg-brand-light hover:text-brand font-medium">{{ $child['label'] }}</a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <a href="{{ $link['href'] }}" data-nav-link class="text-slate-600 hover:text-brand font-medium">{{ $link['label'] }}</a>
                    @endif
                @endforeach
            </div>

            <div class="hidden lg:flex items-center gap-4">
                <x-ui.button :href="$cta['href']" :icon="$cta['icon']" class="px-6 rounded-full font-semibold shadow-lg shadow-brand/30">
                    {{ $cta['label'] }}
                </x-ui.button>
            </div>

            <div class="lg:hidden flex items-center gap-4">
                <button id="mobile-menu-btn" type="button" class="text-slate-900">
                    <i data-lucide="menu" class="w-8 h-8"></i>
                </button>
            </div>
        </div>
    </div>

    <div id="mobile-menu" class="hidden lg:hidden bg-white border-b border-slate-100 p-4 absolute w-full shadow-lg">
        <div class="flex flex-col gap-4 text-lg">
            @foreach ($links as $link)
                @if (isset($link['children']))
                    <span class="text-sm font-semibold uppercase tracking-wide text-slate-400">{{ $link['label'] }}</span>
                    @foreach ($link['children'] as $child)
                        <a href="{{ $child['href'] }}" class="pl-4 font-medium text-slate-700">{{ $child['label'] }}</a>
                    @endforeach
                @else
                    <a href="{{ $link['href'] }}" class="font-medium text-slate-700">{{ $link['label'] }}</a>
                @endif
            @endforeach
        </div>
    </div>
</nav>
