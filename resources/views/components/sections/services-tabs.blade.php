@props(['services'])

<section id="layanan" class="py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-12 text-center">Layanan Klinik RUKUN Medika</h2>

        <div class="grid md:grid-cols-2 gap-8 lg:gap-12">
            <div class="flex flex-col gap-2" id="service-tabs">
                @foreach ($services as $service)
                    <button type="button" data-target="tab-{{ $service['id'] }}"
                        class="tab-btn w-full text-left px-6 py-4 rounded-2xl text-lg transition-colors {{ $loop->first ? 'active font-bold bg-brand text-white shadow-md' : 'font-semibold text-slate-600 hover:bg-slate-50' }}">
                        {{ $service['tab'] }}
                    </button>
                @endforeach
            </div>

            <div>
                @foreach ($services as $service)
                    <div id="tab-{{ $service['id'] }}" class="tab-content {{ $loop->first ? 'active' : '' }} bg-slate-50 p-8 md:p-10 rounded-3xl border border-slate-100">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="p-3 {{ $service['tone'] === 'danger' ? 'bg-red-500' : 'bg-brand' }} text-white rounded-xl">
                                <i data-lucide="{{ $service['icon'] }}" class="w-8 h-8"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-slate-900">{{ $service['title'] }}</h3>
                        </div>

                        @foreach ($service['intro'] as $paragraph)
                            <p class="text-lg text-slate-600 {{ $loop->last && $service['items']->isEmpty() ? 'mb-8' : 'mb-6' }}">{{ $paragraph }}</p>
                        @endforeach

                        @if ($service['items']->isNotEmpty())
                            <x-ui.check-list :items="$service['items']" class="{{ isset($service['note']) || isset($service['outro']) ? 'mb-6' : 'mb-8' }}" />
                        @endif

                        @isset($service['note'])
                            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg mb-8">
                                <p class="text-sm text-red-800 font-medium"><strong>{{ $service['note']['title'] }}</strong> {{ $service['note']['text'] }}</p>
                            </div>
                        @endisset

                        @isset($service['outro'])
                            <p class="text-lg text-slate-600 mb-8">{{ $service['outro'] }}</p>
                        @endisset

                        <x-ui.button :href="$service['cta']['href']" :icon="$service['cta']['icon']" :variant="$service['cta']['variant']" class="rounded-full px-8 font-bold text-lg shadow-md w-full sm:w-auto">
                            {{ $service['cta']['label'] }}
                        </x-ui.button>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
