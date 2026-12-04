@props(['location', 'contact'])

<section id="lokasi" class="py-20 bg-slate-50 border-t border-slate-100 pb-32 md:pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-8 items-center bg-white rounded-3xl p-4 md:p-8 shadow-soft border border-slate-100">
            <div class="rounded-2xl overflow-hidden h-[400px] bg-slate-200">
                <iframe src="{{ $contact['map_embed_url'] }}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

            <div class="p-4 md:p-8">
                <h2 class="text-3xl font-bold text-slate-900 mb-6">{{ $location['title'] }}</h2>

                <div class="flex flex-col gap-6 mb-8">
                    <div class="flex gap-4 items-start">
                        <div class="mt-1 text-brand"><i data-lucide="map-pin" class="w-6 h-6"></i></div>
                        <div>
                            <h4 class="font-bold text-slate-900">Alamat Lengkap</h4>
                            <p class="text-slate-600 mt-1">{{ $contact['address'] }}</p>
                        </div>
                    </div>

                    <div class="flex gap-4 items-start">
                        <div class="mt-1 text-brand"><i data-lucide="clock" class="w-6 h-6"></i></div>
                        <div>
                            <h4 class="font-bold text-slate-900">Jam Operasional</h4>
                            <p class="text-slate-600 mt-1">{{ $location['hoursLabel'] }}</p>
                            <p class="text-sm font-semibold mt-1 {{ $location['openNow'] ? 'text-green-600' : 'text-red-600' }}">{{ $location['openNow'] ? 'Saat ini buka' : 'Saat ini tutup' }}</p>
                        </div>
                    </div>

                    <div class="flex gap-4 items-start">
                        <div class="mt-1 text-brand"><i data-lucide="car" class="w-6 h-6"></i></div>
                        <div>
                            <h4 class="font-bold text-slate-900">Info Area Parkir</h4>
                            <p class="text-slate-600 mt-1">{{ $contact['parking'] }}</p>
                        </div>
                    </div>

                    <div class="flex gap-4 items-start">
                        <div class="mt-1 text-brand"><i data-lucide="camera" class="w-6 h-6"></i></div>
                        <div>
                            <h4 class="font-bold text-slate-900">Instagram</h4>
                            <p class="text-slate-600 mt-1">
                                <a href="{{ $contact['instagram_url'] }}" target="_blank" rel="noopener noreferrer" class="text-brand hover:text-slate-900 transition-colors font-semibold">{{ $contact['instagram_handle'] }}</a>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-4">
                    <x-ui.button :href="$contact['maps_url']" variant="dark" icon="navigation" target="_blank" rel="noopener noreferrer" class="rounded-xl px-6 py-3 font-bold">
                        {{ $location['maps_label'] }}
                    </x-ui.button>
                    <x-ui.button :href="$contact['telUrl']" variant="outline" icon="phone" class="rounded-xl px-6 py-3 font-bold">
                        {{ $contact['phone_display'] }}
                    </x-ui.button>
                </div>
            </div>
        </div>
    </div>
</section>
