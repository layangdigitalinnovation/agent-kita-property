<footer class="bg-[#051329] text-white mt-16 pt-16 pb-8 border-t border-white/10">
    <div class="max-w-[1280px] mx-auto px-6 sm:px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-6">
        
        <!-- Kolom 1: Logo & Deskripsi -->
        <div class="lg:col-span-3 lg:pr-4">
            <a href="{{ route('home') }}" class="inline-flex items-center mb-4 group py-1">
                <img src="{{ asset('images/akp-logo-white.png') }}" alt="Agent KITA Property" class="h-9 sm:h-10 w-auto object-contain group-hover:scale-[1.02] transition-transform">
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
        </div>
        
    </div>
    <div class="max-w-[1280px] mx-auto px-6 sm:px-8 mt-12 pt-6 border-t border-white/10 text-center text-[12px] font-medium text-white/40">
        &copy; {{ date('Y') }} AKP | KITA Property • PT. Cipta kreativitas persada. All rights reserved.
    </div>
</footer>