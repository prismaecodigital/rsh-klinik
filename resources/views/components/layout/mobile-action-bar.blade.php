@props(['telUrl', 'whatsappUrl'])

<div class="md:hidden fixed bottom-0 left-0 w-full z-50 bg-white border-t border-slate-200 shadow-[0_-4px_20px_rgba(0,0,0,0.05)] p-2">
    <div class="grid grid-cols-2 gap-2">
        <a href="{{ $telUrl }}" class="btn flex flex-col items-center justify-center bg-slate-50 text-slate-800 rounded-xl py-2 active:bg-slate-100">
            <i data-lucide="phone" class="w-5 h-5 mb-1"></i>
            <span class="text-xs font-bold">Telepon</span>
        </a>
        <a href="{{ $whatsappUrl }}" class="btn flex flex-col items-center justify-center bg-brand text-white rounded-xl py-2 active:bg-brand-hover shadow-md">
            <i data-lucide="message-circle" class="w-5 h-5 mb-1"></i>
            <span class="text-xs font-bold">WhatsApp</span>
        </a>
    </div>
</div>
