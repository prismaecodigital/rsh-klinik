@props(['trust'])

@php
    $accreditation = $trust['accreditation'];
@endphp

<section id="tentang-kami" class="py-20 bg-slate-50 border-y border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-3xl font-bold text-slate-900 mb-4">{{ $trust['title'] }}</h2>
            @foreach ($trust['paragraphs'] as $paragraph)
                <p class="{{ $loop->first ? '' : 'mt-4' }} text-lg text-slate-600">{{ $paragraph }}</p>
            @endforeach
        </div>

        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <div class="bg-white p-8 rounded-3xl shadow-soft border border-slate-100">
                    <div class="w-14 h-14 bg-brand-light rounded-2xl flex items-center justify-center text-brand mb-6">
                        <i data-lucide="{{ $accreditation['icon'] }}" class="w-7 h-7"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-3">{{ $accreditation['title'] }}</h3>
                    <p class="text-slate-600 leading-relaxed text-lg">{{ $accreditation['text'] }}</p>
                </div>
            </div>

            <div>
                <div class="rounded-3xl overflow-hidden shadow-soft border border-slate-100">
                    <img src="{{ asset('images/'.$accreditation['image']) }}" alt="{{ $accreditation['image_alt'] }}" class="w-full h-auto object-cover">
                </div>
            </div>
        </div>
    </div>
</section>
