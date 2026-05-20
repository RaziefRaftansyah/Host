@props(['brand'])

@php($navigationItems = [
    ['id' => 'beranda', 'label' => 'Beranda'],
    ['id' => 'keahlian', 'label' => 'Keahlian'],
    ['id' => 'kontak', 'label' => 'Kontak'],
])

{{-- Sticky navigation for section links and mobile navigation. --}}
<nav data-portfolio-nav class="sticky top-0 z-50 border-b border-white/10 bg-slate-950/80 backdrop-blur-xl transition duration-300">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
        <a href="#beranda" class="text-lg font-semibold text-white">
            {{ $brand }}
        </a>

        <x-portfolio.navigation-links :items="$navigationItems" />

        <div class="hidden items-center gap-3 md:flex">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-muted border-white/15 bg-white/5 text-white hover:bg-white/10">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn-muted border-white/15 bg-white/5 text-white hover:bg-white/10">
                    Masuk
                </a>
            @endauth
            <a href="#kontak" class="btn-brand">
                Hubungi Saya
            </a>
        </div>

        <button type="button" data-nav-toggle aria-expanded="false" aria-controls="portfolio-mobile-menu" class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-white/10 bg-white/5 text-white md:hidden">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path data-nav-icon="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16" />
                <path data-nav-icon="close" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 6l12 12M18 6L6 18" />
            </svg>
        </button>
    </div>

    <div id="portfolio-mobile-menu" data-mobile-menu class="hidden border-t border-white/10 bg-slate-950/95 md:hidden">
        <x-portfolio.navigation-links :items="$navigationItems" mobile />

        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 pb-4 sm:px-6 lg:px-8">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-muted border-white/15 bg-white/5 text-white hover:bg-white/10">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn-muted border-white/15 bg-white/5 text-white hover:bg-white/10">
                    Masuk
                </a>
            @endauth
        </div>
    </div>
</nav>
