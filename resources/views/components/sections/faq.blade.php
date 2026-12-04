@props(['faq'])

<section id="faq" class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-slate-900 mb-10 text-center">{{ $faq['title'] }}</h2>

        <div class="flex flex-col gap-4">
            @foreach ($faq['items'] as $item)
                <details class="group bg-slate-50 border border-slate-100 rounded-2xl open:bg-brand-light transition-colors">
                    <summary class="flex justify-between items-center font-bold cursor-pointer list-none p-6 text-slate-900 group-open:text-brand">
                        <span>{{ $item['question'] }}</span>
                        <span class="transition group-open:rotate-180">
                            <i data-lucide="chevron-down" class="w-5 h-5"></i>
                        </span>
                    </summary>
                    <div class="text-slate-600 pb-6 px-6 leading-relaxed">{{ $item['answer'] }}</div>
                </details>
            @endforeach
        </div>
    </div>
</section>
