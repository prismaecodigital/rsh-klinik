@props(['href', 'icon' => null, 'variant' => 'brand'])

@php
    $variantClasses = match ($variant) {
        'danger' => 'bg-red-600 hover:bg-red-700 text-white',
        'dark' => 'bg-slate-900 hover:bg-slate-800 text-white',
        'outline' => 'bg-white hover:bg-slate-50 text-slate-800 border-2 border-slate-200',
        default => 'bg-brand hover:bg-brand-hover text-white',
    };
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => "btn inline-flex items-center justify-center gap-2 transition-colors {$variantClasses}"]) }}>
    @if ($icon)
        <i data-lucide="{{ $icon }}"></i>
    @endif
    {{ $slot }}
</a>
