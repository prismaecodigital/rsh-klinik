@props(['items'])

<ul {{ $attributes->merge(['class' => 'space-y-3']) }}>
    @foreach ($items as $item)
        <li class="flex items-start gap-3 text-slate-700 font-medium">
            <i data-lucide="check" class="w-5 h-5 text-brand shrink-0 mt-0.5"></i>
            <span>{{ $item }}</span>
        </li>
    @endforeach
</ul>
