@php
    $navLinks = [
        ['label' => 'Beranda', 'route' => 'home'],
        ['label' => 'Listing', 'route' => 'listings.index'],
        ['label' => 'Titip Properti', 'route' => 'titip-properti.create'],
        ['label' => 'Project', 'route' => 'projects.index'],
        ['label' => 'KPR', 'route' => 'kpr.index'],
        ['label' => 'Tentang Kami', 'route' => 'about.index'],
    ];
@endphp
<header class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-gray-100 shadow-[0_2px_20px_rgba(0,0,0,0.03)]">
    <div class="max-w-[1280px] mx-auto px-6 sm:px-8 h-[74px] flex items-center justify-between gap-6 relative">
        <div class="flex-1 flex items-center">
            <a href="{{ route('home') }}" class="flex items-center shrink-0 group py-1">
                <img src="{{ asset('images/akp-logo-horizontal.png') }}" alt="Agent KITA Property" class="h-9 sm:h-10 w-auto object-contain group-hover:scale-[1.02] transition-transform">
            </a>
        </div>

        <nav class="hidden min-[900px]:flex items-center justify-center gap-7">
            @foreach ($navLinks as $link)
                <a href="{{ route($link['route']) }}"
                   class="text-[13.5px] font-bold pb-1.5 transition-all relative {{ request()->routeIs($link['route']) ? 'text-brand-red font-black after:content-[\'\'] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-brand-red' : 'text-gray-700 hover:text-brand-red' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex-1 flex items-center justify-end gap-3">
            @auth
                <div class="hidden min-[900px]:flex items-center gap-3 text-[13px] font-bold text-brand-navy">
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-xl bg-brand-red text-white font-extrabold hover:bg-brand-red-hover shadow-sm transition-all">Panel Admin</a>
                    @elseif (auth()->user()->isAgent())
                        <a href="{{ route('agent.dashboard') }}" class="px-4 py-2 rounded-xl bg-brand-red text-white font-extrabold hover:bg-brand-red-hover shadow-sm transition-all">Panel Agen</a>
                    @else
                        <a href="{{ route('account.saved-listings.index') }}" class="hover:text-brand-red transition-colors">Favorit Saya</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-brand-muted hover:text-brand-navy text-[13px] font-bold">Keluar</button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="hidden min-[900px]:inline-flex items-center justify-center gap-2 px-5 h-10 rounded-xl border border-gray-300 text-[13px] font-extrabold text-brand-navy hover:border-brand-red hover:text-brand-red hover:bg-red-50/50 shadow-sm transition-all">
                    <svg class="w-4 h-4 text-brand-red" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>Masuk</span>
                </a>
            @endauth

            <button id="mobile-nav-toggle" type="button" aria-label="Menu" class="min-[900px]:hidden w-10 h-10 grid place-items-center rounded-xl border border-gray-200 text-gray-700 hover:text-brand-red transition-colors">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </div>

    <div id="mobile-nav-panel" class="hidden min-[900px]:hidden border-t border-brand-line bg-white px-8 py-4">
        <div class="flex flex-col gap-3">
            @foreach ($navLinks as $link)
                <a href="{{ route($link['route']) }}" class="text-[14px] font-bold {{ request()->routeIs($link['route']) ? 'text-brand-red' : 'text-brand-navy' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach

            <div class="h-px bg-brand-line my-2"></div>

            @auth
                <div class="flex flex-col gap-2">
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center h-11 rounded-[10px] bg-brand-red/10 text-brand-red text-[13px] font-extrabold">Panel Admin</a>
                    @elseif (auth()->user()->isAgent())
                        <a href="{{ route('agent.dashboard') }}" class="inline-flex items-center justify-center h-11 rounded-[10px] bg-brand-red/10 text-brand-red text-[13px] font-extrabold">Panel Agen</a>
                    @else
                        <a href="{{ route('account.saved-listings.index') }}" class="inline-flex items-center justify-center h-11 rounded-[10px] bg-brand-red/10 text-brand-red text-[13px] font-extrabold">Favorit Saya</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="flex flex-col">
                        @csrf
                        <button type="submit" class="inline-flex items-center justify-center h-11 rounded-[10px] border border-brand-line text-brand-muted text-[13px] font-extrabold w-full">Keluar</button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center h-11 rounded-[10px] border-2 border-brand-red text-brand-red text-[13px] font-extrabold">Masuk</a>
            @endauth

            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('whatsapp_number', '6289680781999')) }}" target="_blank" rel="noopener" class="mt-2 inline-flex items-center justify-center h-11 rounded-[10px] bg-brand-red hover:bg-brand-red-hover text-white text-[13px] font-extrabold shadow-md">
                Hubungi Kami
            </a>
        </div>
    </div>
</header>
