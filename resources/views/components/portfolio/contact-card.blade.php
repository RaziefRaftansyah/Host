@props(['contact'])

<a
    href="{{ $contact['href'] }}"
    @if (str_starts_with($contact['href'], 'http')) target="_blank" rel="noreferrer" @endif
    class="contact-card"
>
    <div>
        <p class="text-xs uppercase tracking-[0.28em] text-slate-400">{{ $contact['label'] }}</p>
        <p class="mt-2 text-lg font-semibold text-white">{{ $contact['value'] }}</p>
    </div>
    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-semibold text-slate-200">
        Hubungi
    </span>
</a>
