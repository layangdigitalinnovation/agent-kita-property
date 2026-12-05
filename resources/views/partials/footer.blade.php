<footer class="bg-[#051329] text-white mt-16 pt-16 pb-8 border-t border-white/10">
    <div class="max-w-[1280px] mx-auto px-6 sm:px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-6">
        
        <!-- Kolom 1: Logo & Deskripsi -->
        <div class="lg:col-span-3 lg:pr-4">
            <a href="{{ route('home') }}" class="inline-flex items-center mb-4 group py-1">
                <img loading="lazy" decoding="async" src="{{ asset('images/akp-logo-white.png') }}" alt="Agent KITA Property" class="h-9 sm:h-10 w-auto object-contain group-hover:scale-[1.02] transition-transform">
            </a>
            <p class="text-[13px] font-medium text-white/70 leading-relaxed mb-6">
                Mitra properti terpercaya untuk hunian, investasi, dan ruang usaha di Indonesia.
            </p>
            <div class="text-[11px] font-semibold text-white/40">
                PT. Cipta Kreativitas Persada
            </div>
        </div>
        
        <!-- Kolom 2: Navigasi -->
        <div class="lg:col-span-2">
            <strong class="block text-[14px] font-black mb-4 text-white">Navigasi</strong>
            <ul class="space-y-2.5 text-[13px] font-medium text-white/70">
                <li><a href="{{ route('home') }}" class="hover:text-brand-red transition-colors">Beranda</a></li>
                <li><a href="{{ route('listings.index') }}" class="hover:text-brand-red transition-colors">Listing</a></li>
                <li><a href="{{ route('titip-properti.create') }}" class="hover:text-brand-red transition-colors">Titip Properti</a></li>
                <li><a href="{{ route('projects.index') }}" class="hover:text-brand-red transition-colors">Project</a></li>
            </ul>
        </div>
        
        <!-- Kolom 3: Layanan -->
        <div class="lg:col-span-2">
            <strong class="block text-[14px] font-black mb-4 text-white">Layanan</strong>
            <ul class="space-y-2.5 text-[13px] font-medium text-white/70">
                <li><a href="{{ route('kpr.index') }}" class="hover:text-brand-red transition-colors">KPR</a></li>
                <li><a href="{{ route('kpr.index') }}" class="hover:text-brand-red transition-colors">Kalkulator KPR</a></li>
                <li><a href="{{ route('listings.index') }}" class="hover:text-brand-red transition-colors">Estimasi Nilai Properti</a></li>
                <li><a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('whatsapp_number', '6289680781999')) }}?text={{ urlencode('Halo Agent Kita Property, saya ingin menjadwalkan survey.') }}" target="_blank" rel="noopener" class="hover:text-brand-red transition-colors">Jadwalkan Survey</a></li>
            </ul>
        </div>
        
        <!-- Kolom 4: Tentang Kami -->
        <div class="lg:col-span-2">
            <strong class="block text-[14px] font-black mb-4 text-white">Tentang Kami</strong>
            <ul class="space-y-2.5 text-[13px] font-medium text-white/70">
                <li><a href="{{ route('about.index') }}" class="hover:text-brand-red transition-colors">Tentang KITA Property</a></li>
                <li><a href="{{ route('articles.index') }}" class="hover:text-brand-red transition-colors">Artikel Properti</a></li>
                <li><a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('whatsapp_number', '6289680781999')) }}" target="_blank" rel="noopener" class="hover:text-brand-red transition-colors">Kontak Kami</a></li>
            </ul>
        </div>
        
        <!-- Kolom 5: Hubungi Kami -->
        <div class="lg:col-span-3">
            <strong class="block text-[14px] font-black mb-4 text-white">Hubungi Kami</strong>
            <ul class="space-y-3 text-[13px] font-medium text-white/70">
                <li class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-white/60 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    <a href="tel:{{ preg_replace('/[^0-9]/', '', setting('whatsapp_number', '089680781999')) }}" class="hover:text-white transition-colors">
                        {{ setting('office_phone', '0896-8078-1999') }}
                    </a>
                </li>
                <li class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-white/60 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <a href="mailto:{{ setting('contact_email', 'ciptakreativitaspersada@gmail.com') }}" class="text-[12.5px] sm:text-[13px] hover:text-white transition-colors whitespace-nowrap" title="{{ setting('contact_email', 'ciptakreativitaspersada@gmail.com') }}">
                        {{ setting('contact_email', 'ciptakreativitaspersada@gmail.com') }}
                    </a>
                </li>
                <li class="flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-white/60 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span>Tangerang Selatan, Indonesia</span>
                </li>
            </ul>

            <!-- Media Sosial -->
            @php
                $socials = [
                    [
                        'name' => 'Facebook',
                        'url' => setting('facebook_url', 'https://facebook.com/agentkitaproperty'),
                        'type' => 'facebook',
                        'hover' => 'hover:bg-[#1877F2] hover:border-[#1877F2] hover:shadow-[#1877F2]/40',
                    ],
                    [
                        'name' => 'Instagram',
                        'url' => setting('instagram_url', 'https://instagram.com/agentkitaproperty'),
                        'type' => 'instagram',
                        'hover' => 'hover:bg-gradient-to-tr hover:from-[#f09433] hover:via-[#dc2743] hover:to-[#bc1888] hover:border-transparent hover:shadow-[#dc2743]/40',
                    ],
                    [
                        'name' => 'TikTok',
                        'url' => setting('tiktok_url', 'https://tiktok.com/@agentkitaproperty'),
                        'type' => 'tiktok',
                        'hover' => 'hover:bg-black hover:border-white/50 hover:shadow-cyan-400/20',
                    ],
                    [
                        'name' => 'Twitter / X',
                        'url' => setting('twitter_url', 'https://twitter.com/agentkitaproperty'),
                        'type' => 'twitter',
                        'hover' => 'hover:bg-black hover:border-white/50 hover:shadow-white/20',
                    ],
                    [
                        'name' => 'YouTube',
                        'url' => setting('youtube_url', 'https://youtube.com/@agentkitaproperty'),
                        'type' => 'youtube',
                        'hover' => 'hover:bg-[#FF0000] hover:border-[#FF0000] hover:shadow-[#FF0000]/40',
                    ],
                ];
            @endphp
            <div class="mt-5 pt-4 border-t border-white/10">
                <span class="block text-[12px] font-bold text-white/90 uppercase tracking-wider mb-2.5">Media Sosial</span>
                <div class="flex items-center gap-2 flex-wrap">
                    @foreach($socials as $soc)
                        @if(!empty($soc['url']))
                            <a href="{{ $soc['url'] }}" 
                               target="_blank" 
                               rel="noopener noreferrer" 
                               class="w-9 h-9 rounded-xl bg-white/[0.08] border border-white/10 flex items-center justify-center text-white/80 hover:text-white transition-all duration-300 hover:scale-110 hover:-translate-y-0.5 shadow-sm {{ $soc['hover'] }}" 
                               title="{{ $soc['name'] }}" 
                               aria-label="{{ $soc['name'] }}">
                                @if($soc['type'] === 'facebook')
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                @elseif($soc['type'] === 'instagram')
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                @elseif($soc['type'] === 'tiktok')
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1.04-.1z"/></svg>
                                @elseif($soc['type'] === 'twitter')
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                @elseif($soc['type'] === 'youtube')
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                                @endif
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
        
    </div>
    <div class="max-w-[1280px] mx-auto px-6 sm:px-8 mt-12 pt-6 border-t border-white/10 text-center text-[12px] font-medium text-white/40">
        &copy; {{ date('Y') }} AKP | KITA Property • PT. Cipta kreativitas persada. All rights reserved.
    </div>
</footer>