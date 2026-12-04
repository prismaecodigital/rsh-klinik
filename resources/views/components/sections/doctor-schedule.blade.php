@props(['doctors'])

<section id="dokter" class="py-20 bg-brand-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-slate-900 mb-10 text-center">{{ $doctors['title'] }}</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($doctors['items'] as $doctor)
                <x-sections.doctor-card :name="$doctor['name']" :image="$doctor['image']" :schedule="$doctor['schedule']" />
            @endforeach
        </div>

        <div class="mt-8 text-center">
            <p class="text-sm text-slate-500 font-medium mb-4">{{ $doctors['note'] }}</p>
            <x-ui.button :href="$doctors['cta']['href']" target="_blank" rel="noopener noreferrer" class="rounded-xl px-8 py-3 font-bold">
                {{ $doctors['cta']['label'] }}
            </x-ui.button>
        </div>
    </div>
</section>
