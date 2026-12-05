@extends('layouts.app')

@section('title', 'Rumah Dijual di Tangerang Selatan & Bogor | KITA Property')
@section('meta_description', 'Cari rumah dijual di Serpong, Pamulang, Ciputat, dan Bogor. Lihat listing, project perumahan baru, dan simulasi KPR bersama KITA Property.')

@section('content')

{{-- 1. HERO & SEARCH SECTION --}}
<section class="relative overflow-hidden pt-8 pb-14 bg-gradient-to-b from-[#fbfcfd] via-white to-[#f4f7fb]/60">
    <!-- Ambient Background Depth & Subtle Glow -->
    <div class="absolute -top-32 -left-32 w-[520px] h-[520px] bg-red-500/10 rounded-full blur-[140px] pointer-events-none"></div>
    <div class="absolute top-1/4 -right-32 w-[520px] h-[520px] bg-blue-600/10 rounded-full blur-[150px] pointer-events-none"></div>
    <div class="absolute bottom-10 left-1/3 w-80 h-80 bg-rose-400/5 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-[1280px] mx-auto px-6 sm:px-8 relative z-10">
        <!-- Top Part: Two Column Hero -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center mb-12">
            <!-- Left: Big Bold Headline & Description -->
            <div class="lg:col-span-6 flex flex-col justify-center">
                <!-- Status Badge -->
                <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-red-50 border border-red-200/80 mb-6 shadow-sm w-fit">
                    <span class="flex h-2 w-2 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-red opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-red"></span>
                    </span>
                    <span class="text-[11.5px] font-black uppercase tracking-wider text-brand-red">Mitra Properti Resmi & Terpercaya</span>
                </div>

                <!-- Headline -->
                <h1 class="text-brand-navy font-black text-[42px] sm:text-[52px] lg:text-[58px] leading-[1.08] tracking-tight mb-5">
                    Ruang baru.<br>
                    Cerita baru.<br>
                    Bersama <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-red via-rose-600 to-red-500">KITA.</span>
                    <span class="block text-[18px] mt-4 text-brand-red font-bold leading-snug tracking-tight">Rumah dijual di Tangerang Selatan &amp; Bogor</span>
                </h1>

                <!-- Subheadline -->
                <p class="text-gray-500 text-[15px] sm:text-[16px] font-medium leading-relaxed mb-8 max-w-lg">
                    Temukan rumah, investasi, dan ruang usaha pilihan bersama <strong class="text-brand-navy font-bold">KITA Property</strong>, mitra properti terpercaya untuk setiap langkah hidup Anda.
                </p>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center gap-3.5 mb-10">
                    <a href="{{ route('listings.index') }}" class="group inline-flex items-center gap-2.5 px-7 h-[52px] rounded-xl bg-gradient-to-r from-brand-red via-red-600 to-rose-600 hover:from-red-700 hover:to-rose-700 text-white text-[14px] font-black shadow-lg shadow-brand-red/30 hover:shadow-xl hover:scale-[1.02] active:scale-[0.98] transition-all">
                        <span>Jelajahi Listing</span>
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('whatsapp_number', '6289680781999')) }}?text={{ urlencode('Halo KITA Property, saya ingin konsultasi kebutuhan properti.') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-6 h-[52px] rounded-xl bg-white border border-gray-200 hover:border-brand-red/40 text-brand-navy hover:text-brand-red font-bold text-[14px] shadow-sm hover:shadow transition-all">
                        <svg class="w-4 h-4 text-emerald-500" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                        <span>Konsultasi Gratis</span>
                    </a>
                </div>

                <!-- Trust Metrics Strip -->
                <div class="flex items-center gap-5 pt-6 border-t border-gray-200/70">
                    <div class="flex -space-x-2.5 shrink-0">
                        <div class="w-9 h-9 rounded-full border-2 border-white overflow-hidden bg-gray-200 shadow-sm"><img src="{{ asset('images/customer-dewi.jpg') }}" alt="Klien" class="w-full h-full object-cover"></div>
                        <div class="w-9 h-9 rounded-full border-2 border-white overflow-hidden bg-[#01276e] text-white text-[10px] font-black flex items-center justify-center shadow-sm">AK</div>
                        <div class="w-9 h-9 rounded-full border-2 border-white overflow-hidden bg-brand-red text-white text-[10px] font-black flex items-center justify-center shadow-sm">10k+</div>
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5 text-amber-500 text-xs font-black">
                            <span>★★★★★</span>
                            <span class="text-brand-navy font-black ml-0.5">4.9 / 5.0</span>
                        </div>
                        <div class="text-[12px] font-bold text-gray-500">Dipercaya ribuan pembeli & pemilik properti</div>
                    </div>
                </div>
            </div>

            <!-- Right: Luxury Layered Frame with Floating Badges -->
            <div class="lg:col-span-6 relative">
                <div class="relative rounded-[32px] p-2 sm:p-2.5 bg-gradient-to-b from-white via-gray-50 to-gray-200/60 shadow-[0_30px_70px_-15px_rgba(2,11,28,0.18)] border border-gray-200/80">
                    <div class="relative rounded-[26px] overflow-hidden aspect-[16/10] sm:aspect-[16/11]">
                        <img fetchpriority="high" src="{{ asset('images/hero-modern-house.jpg') }}" alt="Rumah Impian KITA Property" class="w-full h-full object-cover select-none">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/25 via-transparent to-transparent pointer-events-none"></div>
                    </div>

                    <!-- Floating Glass Badge 1 (Top Left): Verified Listing -->
                    <div class="absolute top-6 left-6 px-4 py-2.5 rounded-2xl bg-white/95 backdrop-blur-md shadow-xl border border-white/80 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-emerald-500/10 border border-emerald-400/30 flex items-center justify-center text-emerald-600 font-black text-sm">✓</div>
                        <div>
                            <div class="text-[12px] font-black text-brand-navy leading-tight">Properti Terverifikasi</div>
                            <div class="text-[10px] font-semibold text-gray-500">Legalitas SHM & PBG Aman</div>
                        </div>
                    </div>

                    <!-- Floating Glass Badge 2 (Bottom Right): Low KPR Rate -->
                    <div class="absolute bottom-6 right-6 px-4 py-2.5 rounded-2xl bg-[#051329]/95 backdrop-blur-md shadow-2xl border border-white/10 text-white flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-brand-red flex items-center justify-center text-white text-xs font-black shadow-inner">⚡</div>
                        <div>
                            <div class="text-[12px] font-black leading-tight text-white">Promo Bunga KPR</div>
                            <div class="text-[10px] font-semibold text-amber-300">Mulai 2,65% Fixed 3 Thn</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Bar Dark Navy Container -->
        <div class="relative bg-gradient-to-r from-[#03132c] via-[#061b3d] to-[#03132c] rounded-[28px] p-6 sm:p-8 shadow-[0_30px_70px_rgba(3,19,44,0.35)] border border-white/10 mb-6 overflow-hidden">
            <!-- Subtle ambient red/blue aura inside search box -->
            <div class="absolute -top-12 -right-12 w-64 h-64 bg-brand-red/15 rounded-full blur-[80px] pointer-events-none"></div>
            <div class="absolute -bottom-12 -left-12 w-64 h-64 bg-blue-500/10 rounded-full blur-[80px] pointer-events-none"></div>

            <!-- Tabs on Top -->
            <div class="relative z-10 flex items-center gap-2 mb-5">
                <button type="button" data-target="beli" class="search-tab px-6 py-2 rounded-xl text-[13.5px] font-black transition-all bg-white text-brand-navy shadow-md shadow-black/10 flex items-center gap-2">
                    <span>🏠</span> Beli
                </button>
                <button type="button" data-target="sewa" class="search-tab px-6 py-2 rounded-xl text-[13.5px] font-bold text-white/80 hover:text-white hover:bg-white/10 transition-all flex items-center gap-2">
                    <span>🔑</span> Sewa
                </button>
                <button type="button" data-target="project" class="search-tab px-6 py-2 rounded-xl text-[13.5px] font-bold text-white/80 hover:text-white hover:bg-white/10 transition-all flex items-center gap-2">
                    <span>🏗️</span> Project
                </button>
            </div>

            <!-- White Filter Bar -->
            <form id="search-form" action="{{ route('listings.index') }}" method="GET" class="relative z-10 bg-white rounded-2xl p-2 sm:p-2.5 shadow-xl border border-gray-100 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[1.5fr_1.3fr_1.3fr_1.3fr_auto] gap-2 items-center">
                <input type="hidden" name="status" id="search-status-input" value="beli">

                <!-- 1. Lokasi -->
                <div class="relative flex items-center gap-3 px-3.5 py-2.5 rounded-xl hover:bg-gray-50/80 transition-colors border-b sm:border-b-0 sm:border-r border-gray-100 group">
                    <div class="w-9 h-9 rounded-xl bg-red-50 flex items-center justify-center text-brand-red shrink-0 group-hover:scale-105 transition-transform">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Lokasi Properti</div>
                        <select name="q" class="w-full bg-transparent outline-none text-[13.5px] font-bold text-brand-navy cursor-pointer appearance-none pt-0.5">
                            <option value="">Pilih lokasi</option>
                            @foreach($areas as $area)
                                <option value="{{ $area->name }}">{{ $area->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <span class="text-gray-400 text-xs pointer-events-none pr-1">▼</span>
                </div>

                <!-- 2. Jenis Properti -->
                <div class="relative flex items-center gap-3 px-3.5 py-2.5 rounded-xl hover:bg-gray-50/80 transition-colors border-b sm:border-b-0 sm:border-r border-gray-100 group">
                    <div class="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center text-[#01276e] shrink-0 group-hover:scale-105 transition-transform">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Tipe Properti</div>
                        <select name="type[]" class="w-full bg-transparent outline-none text-[13.5px] font-bold text-brand-navy cursor-pointer appearance-none pt-0.5">
                            <option value="">Semua jenis</option>
                            @foreach($propertyTypes as $pt)
                                <option value="{{ $pt->id }}">{{ $pt->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <span class="text-gray-400 text-xs pointer-events-none pr-1">▼</span>
                </div>

                <!-- 3. Rentang Harga -->
                <div class="relative flex items-center gap-3 px-3.5 py-2.5 rounded-xl hover:bg-gray-50/80 transition-colors border-b sm:border-b-0 sm:border-r border-gray-100 group">
                    <div class="w-9 h-9 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600 shrink-0 group-hover:scale-105 transition-transform">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Rentang Harga</div>
                        <select name="price_range" class="w-full bg-transparent outline-none text-[13.5px] font-bold text-brand-navy cursor-pointer appearance-none pt-0.5">
                            <option value="">Semua harga</option>
                            <option value="-1000000000">< Rp 1 Miliar</option>
                            <option value="1000000000-3000000000">Rp 1 M - Rp 3 M</option>
                            <option value="3000000000-5000000000">Rp 3 M - Rp 5 M</option>
                            <option value="5000000000-">> Rp 5 Miliar</option>
                        </select>
                    </div>
                    <span class="text-gray-400 text-xs pointer-events-none pr-1">▼</span>
                </div>

                <!-- 4. Luas Tanah -->
                <div class="relative flex items-center gap-3 px-3.5 py-2.5 rounded-xl hover:bg-gray-50/80 transition-colors group">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 shrink-0 group-hover:scale-105 transition-transform">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="2 2" d="M4 4h16v16H4z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Luas Tanah</div>
                        <select name="luas_tanah" class="w-full bg-transparent outline-none text-[13.5px] font-bold text-brand-navy cursor-pointer appearance-none pt-0.5">
                            <option value="">Semua luas</option>
                            <option value="-60">< 60 m²</option>
                            <option value="60-90">60 - 90 m²</option>
                            <option value="90-150">90 - 150 m²</option>
                            <option value="150-250">150 - 250 m²</option>
                            <option value="250-">> 250 m²</option>
                        </select>
                    </div>
                    <span class="text-gray-400 text-xs pointer-events-none pr-1">▼</span>
                </div>

                <!-- 5. Submit Button -->
                <button type="submit" class="h-13 min-w-[150px] px-6 py-3.5 rounded-xl bg-gradient-to-r from-brand-red via-red-600 to-rose-600 hover:from-red-700 hover:to-rose-700 text-white font-black text-[14px] flex items-center justify-center gap-2.5 transition-all shadow-lg shadow-brand-red/35 hover:scale-[1.02] active:scale-[0.98]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span>Cari Properti</span>
                </button>
            </form>
        </div>

        <!-- Layanan Cepat Links as Refined Pills -->
        <div class="flex items-center gap-2.5 flex-wrap text-[13px] px-2">
            <span class="font-black text-brand-navy mr-1">Layanan Cepat:</span>
            <a href="{{ route('listings.index', ['type' => [1]]) }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white border border-gray-200/90 text-gray-600 font-bold hover:text-brand-red hover:border-brand-red/40 hover:bg-red-50/40 shadow-sm transition-all">
                <span>🏠 Cari Rumah</span> <span class="text-xs text-gray-400">›</span>
            </a>
            <a href="{{ route('listings.index', ['type' => [2]]) }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white border border-gray-200/90 text-gray-600 font-bold hover:text-brand-red hover:border-brand-red/40 hover:bg-red-50/40 shadow-sm transition-all">
                <span>🏢 Cari Apartemen</span> <span class="text-xs text-gray-400">›</span>
            </a>
            <a href="{{ route('listings.index', ['type' => [3]]) }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white border border-gray-200/90 text-gray-600 font-bold hover:text-brand-red hover:border-brand-red/40 hover:bg-red-50/40 shadow-sm transition-all">
                <span>🏪 Cari Ruko</span> <span class="text-xs text-gray-400">›</span>
            </a>
            <a href="{{ route('titip-properti.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white border border-gray-200/90 text-gray-600 font-bold hover:text-brand-red hover:border-brand-red/40 hover:bg-red-50/40 shadow-sm transition-all">
                <span>📝 Titip Properti</span> <span class="text-xs text-gray-400">›</span>
            </a>
            <a href="{{ route('kpr.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white border border-gray-200/90 text-gray-600 font-bold hover:text-brand-red hover:border-brand-red/40 hover:bg-red-50/40 shadow-sm transition-all">
                <span>📊 Simulasi KPR</span> <span class="text-xs text-gray-400">›</span>
            </a>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('whatsapp_number', '6289680781999')) }}?text={{ urlencode('Halo KITA Property, saya ingin konsultasi properti.') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-700 font-bold hover:bg-emerald-100 shadow-sm transition-all">
                <span>💬 Konsultasi Sekarang</span> <span class="text-xs text-emerald-500">›</span>
            </a>
        </div>
    </div>
</section>


{{-- 2. PROMO PILIHAN HARI INI --}}
<section class="max-w-[1280px] mx-auto px-6 sm:px-8 mb-16">
    <div class="bg-[#f8fafc] border border-gray-200/80 rounded-2xl overflow-hidden flex flex-col md:flex-row items-stretch justify-between shadow-sm">
        <!-- Left: Red Accent Slash & Title -->
        <div class="p-6 sm:p-8 flex items-center gap-4 shrink-0">
            <div class="w-2.5 h-14 bg-brand-red rounded-full -rotate-12 shrink-0"></div>
            <div>
                <h2 class="text-brand-navy font-black text-[26px] sm:text-[30px] leading-[1.15]">
                    Promo<br>Pilihan Hari Ini
                </h2>
            </div>
        </div>

        <!-- Middle: Description & Button -->
        <div class="px-6 py-6 sm:py-8 flex flex-col justify-center gap-4 max-w-lg">
            <p class="text-gray-600 text-[14px] sm:text-[14.5px] font-medium leading-relaxed">
                Temukan penawaran spesial dari pilihan properti terbaik, hanya di KITA Property.
            </p>
            <div>
                <a href="{{ route('listings.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-brand-red hover:bg-brand-red-hover text-white text-[13px] font-bold shadow-md shadow-brand-red/20 hover:scale-[1.02] transition-all">
                    <span>Lihat Promo</span>
                    <span class="text-xs">›</span>
                </a>
            </div>
        </div>

        <!-- Right: Modern Living Room Photo -->
        <div class="w-full md:w-[40%] min-h-[190px] md:min-h-full shrink-0 relative overflow-hidden">
            <img loading="lazy" decoding="async" src="{{ asset('images/promo-living-room.jpg') }}" alt="Promo Pilihan Hari Ini" class="w-full h-full object-cover">
        </div>
    </div>
</section>


{{-- 3. PROJECT TERBARU --}}
<section class="max-w-[1280px] mx-auto px-6 sm:px-8 mb-16">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-brand-navy font-black text-[22px] sm:text-[24px]">Project Terbaru</h2>
            <p class="text-gray-400 text-[13px] font-medium hidden sm:block">Kawasan residensial & komersial pilihan dari developer terpercaya</p>
        </div>
        <a href="{{ route('projects.index') }}" class="text-[13.5px] font-bold text-brand-red hover:underline flex items-center gap-1 shrink-0">
            Lihat Semua Project <span class="text-xs">›</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse ($projects->take(2) as $project)
            <div class="bg-[#f0f4f9] rounded-2xl overflow-hidden flex flex-col sm:flex-row items-stretch border border-gray-200/70 shadow-sm hover:shadow-md transition-all group">
                <div class="p-6 sm:p-7 flex flex-col justify-between flex-1">
                    <div>
                        <div class="flex items-center gap-2 mb-2 flex-wrap">
                            @if ($project->status)
                                <span class="inline-block px-2.5 py-0.5 rounded-full bg-brand-red/10 text-brand-red text-[11px] font-black uppercase tracking-wide">
                                    {{ $project->status }}
                                </span>
                            @endif
                            @if ($project->developer)
                                <span class="text-[11px] font-extrabold text-gray-400 uppercase tracking-wide">
                                    by {{ $project->developer->name }}
                                </span>
                            @endif
                        </div>
                        <h3 class="text-brand-navy font-black text-[20px] leading-snug mb-2 group-hover:text-brand-red transition-colors">
                            <a href="{{ route('projects.show', $project->slug) }}">{{ $project->name }}</a>
                        </h3>
                        @php
                            $cleanProjectDesc = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(str_replace(['</p>', '<br>', '<br/>', '<br />', '</li>'], ' ', $project->description ?? '')), ENT_QUOTES, 'UTF-8')));
                        @endphp
                        @if ($cleanProjectDesc !== '')
                            <p class="text-gray-500 text-[13px] font-medium leading-relaxed mb-4 line-clamp-2">
                                {{ $cleanProjectDesc }}
                            </p>
                        @endif
                        @if ($project->price_from)
                            <div class="text-[11.5px] font-bold text-gray-400">Mulai dari</div>
                            <div class="text-brand-red font-black text-[18px] mb-4">
                                {{ $project->formatted_price_from }}
                            </div>
                        @endif
                    </div>
                    <div>
                        <a href="{{ route('projects.show', $project->slug) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg border border-brand-red text-brand-red hover:bg-brand-red hover:text-white text-[12.5px] font-extrabold transition-all">
                            <span>Lihat Project</span>
                            <span class="text-xs">›</span>
                        </a>
                    </div>
                </div>
                <div class="w-full sm:w-[50%] min-h-[190px] sm:min-h-full shrink-0 relative overflow-hidden bg-gray-200">
                    <a href="{{ route('projects.show', $project->slug) }}" class="block w-full h-full">
                        <img loading="lazy" decoding="async" src="{{ $project->primary_image_url }}" alt="{{ $project->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-gray-200 p-8 text-center text-gray-500">
                Belum ada project terbaru saat ini.
            </div>
        @endforelse
    </div>
</section>


{{-- 4. PILIHAN PROPERTI --}}
<section class="max-w-[1280px] mx-auto px-6 sm:px-8 mb-16">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-brand-navy font-black text-[22px] sm:text-[24px]">Pilihan Properti</h2>
            <p class="text-gray-400 text-[13px] font-medium hidden sm:block">Rekomendasi properti terbaik siap huni dan investasi</p>
        </div>
        <a href="{{ route('listings.index') }}" class="text-[13.5px] font-bold text-brand-red hover:underline flex items-center gap-1 shrink-0">
            Lihat Semua Listing <span class="text-xs">›</span>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @forelse ($listings->take(4) as $listing)
            <div class="bg-white rounded-2xl border border-gray-200/80 overflow-hidden shadow-sm hover:shadow-md hover:border-brand-red/30 transition-all group flex flex-col h-full">
                <!-- Thumbnail with Wishlist Heart & Badges -->
                <div class="relative aspect-[16/10] overflow-hidden bg-gray-100 shrink-0">
                    <a href="{{ route('listings.show', $listing->slug) }}" class="block w-full h-full">
                        <img loading="lazy" decoding="async" src="{{ $listing->primary_image_url }}" alt="{{ $listing->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </a>

                    @if ($listing->badge)
                        <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full bg-gradient-to-r from-brand-red to-red-600 text-white text-[10px] font-black uppercase tracking-wide shadow-md z-10 pointer-events-none">
                            {{ $listing->badge }}
                        </span>
                    @endif

                    <!-- Wishlist Heart -->
                    @auth
                        <form action="{{ route('listings.toggle-save', $listing) }}" method="POST" class="absolute top-3 right-3 z-10">
                            @csrf
                            <button type="submit" aria-label="Simpan Properti" class="w-8 h-8 rounded-full {{ in_array($listing->id, $savedIds ?? []) ? 'bg-brand-red text-white' : 'bg-white/90 text-gray-600 hover:text-brand-red' }} backdrop-blur flex items-center justify-center hover:scale-110 shadow-sm transition-all" title="Simpan Properti">
                                <svg class="w-4 h-4" fill="{{ in_array($listing->id, $savedIds ?? []) ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="absolute top-3 right-3 z-10 w-8 h-8 rounded-full bg-white/90 backdrop-blur flex items-center justify-center text-gray-600 hover:text-brand-red hover:scale-110 shadow-sm transition-all" title="Masuk untuk Simpan">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </a>
                    @endauth
                </div>

                <!-- Info -->
                <div class="p-4 flex flex-col flex-1">
                    @if ($listing->propertyType)
                        <span class="text-[10.5px] font-black text-brand-red uppercase tracking-wider mb-1">
                            {{ $listing->propertyType->name }}
                        </span>
                    @endif
                    <h3 class="text-brand-navy font-black text-[15px] leading-snug mb-1 group-hover:text-brand-red transition-colors line-clamp-1">
                        <a href="{{ route('listings.show', $listing->slug) }}">{{ $listing->title }}</a>
                    </h3>
                    <p class="text-gray-400 text-[12px] font-medium mb-3 line-clamp-1">
                        {{ $listing->area->name ?? 'Tangerang' }}, {{ $listing->area->city ?? 'Banten' }}
                    </p>
                    <div class="text-brand-red font-black text-[17px] mb-4">
                        {{ $listing->formatted_price }}
                    </div>

                    <!-- Specs Row -->
                    <div class="flex items-center gap-3 text-[11.5px] font-bold text-gray-500 pt-3 border-t border-gray-100 mt-auto">
                        <div class="flex items-center gap-1" title="Kamar Tidur">
                            <span>🛏</span>
                            <span>{{ $listing->bedrooms ?? '-' }}</span>
                        </div>
                        <div class="flex items-center gap-1" title="Kamar Mandi">
                            <span>🛁</span>
                            <span>{{ $listing->bathrooms ?? '-' }}</span>
                        </div>
                        <div class="flex items-center gap-1 ml-auto" title="Luas Tanah">
                            <span>📐</span>
                            <span>{{ $listing->land_area ?? $listing->land_size ?? '-' }} m²</span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-gray-200 p-8 text-center text-gray-500">
                Belum ada properti pilihan saat ini.
            </div>
        @endforelse
    </div>
</section>


{{-- 5. LAYANAN KITA PROPERTY --}}
<section class="max-w-[1280px] mx-auto px-6 sm:px-8 mb-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Side: Title & Description -->
        <div class="lg:col-span-3">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-2.5 h-12 bg-brand-red rounded-full -rotate-12 shrink-0"></div>
                <h2 class="text-brand-navy font-black text-[24px] leading-tight">
                    Layanan<br>KITA Property
                </h2>
            </div>
            <p class="text-gray-500 text-[13.5px] font-medium leading-relaxed">
                Beragam fitur untuk membantu keputusan properti Anda, lebih mudah, cepat, dan tepat.
            </p>
        </div>

        <!-- Right Side: 4 Feature Boxes -->
        <div class="lg:col-span-9 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Feature 1: Kalkulator KPR -->
            <div class="bg-white rounded-2xl border border-gray-200/80 p-5 shadow-sm hover:shadow-md transition-all group flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 rounded-xl border border-brand-red/30 bg-red-50/50 flex items-center justify-center text-brand-red mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-brand-navy font-black text-[15px] mb-1.5">Kalkulator KPR</h3>
                    <p class="text-gray-500 text-[12px] font-medium leading-relaxed mb-4">Hitung estimasi cicilan sesuai rencana Anda.</p>
                </div>
                <a href="{{ route('kpr.index') }}" class="text-brand-red text-[12.5px] font-black inline-flex items-center gap-1 group-hover:underline">
                    Coba Sekarang <span class="text-xs">›</span>
                </a>
            </div>

            <!-- Feature 2: Estimasi Nilai Properti -->
            <div class="bg-white rounded-2xl border border-gray-200/80 p-5 shadow-sm hover:shadow-md transition-all group flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 rounded-xl border border-brand-red/30 bg-red-50/50 flex items-center justify-center text-brand-red mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <h3 class="text-brand-navy font-black text-[15px] mb-1.5">Estimasi Nilai Properti</h3>
                    <p class="text-gray-500 text-[12px] font-medium leading-relaxed mb-4">Ketahui perkiraan nilai properti Anda secara cepat.</p>
                </div>
                <a href="{{ route('listings.index') }}" class="text-brand-red text-[12.5px] font-black inline-flex items-center gap-1 group-hover:underline">
                    Cek Sekarang <span class="text-xs">›</span>
                </a>
            </div>

            <!-- Feature 3: Jadwalkan Survey -->
            <div class="bg-white rounded-2xl border border-gray-200/80 p-5 shadow-sm hover:shadow-md transition-all group flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 rounded-xl border border-brand-red/30 bg-red-50/50 flex items-center justify-center text-brand-red mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-brand-navy font-black text-[15px] mb-1.5">Jadwalkan Survey</h3>
                    <p class="text-gray-500 text-[12px] font-medium leading-relaxed mb-4">Atur kunjungan ke properti pilihan Anda.</p>
                </div>
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('whatsapp_number', '6289680781999')) }}?text={{ urlencode('Halo KITA Property, saya ingin menjadwalkan survey properti.') }}" target="_blank" rel="noopener" class="text-brand-red text-[12.5px] font-black inline-flex items-center gap-1 group-hover:underline">
                    Buat Jadwal <span class="text-xs">›</span>
                </a>
            </div>

            <!-- Feature 4: Asisten AI KITA -->
            <div class="bg-white rounded-2xl border border-gray-200/80 p-5 shadow-sm hover:shadow-md transition-all group flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 rounded-xl border border-brand-red/30 bg-red-50/50 flex items-center justify-center text-brand-red mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                    </div>
                    <h3 class="text-brand-navy font-black text-[15px] mb-1.5">Asisten AI KITA</h3>
                    <p class="text-gray-500 text-[12px] font-medium leading-relaxed mb-4">Dapatkan rekomendasi properti sesuai kebutuhan Anda.</p>
                </div>
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('whatsapp_number', '6289680781999')) }}?text={{ urlencode('Halo KITA Property, saya ingin rekomendasi properti terbaik.') }}" target="_blank" rel="noopener" class="text-brand-red text-[12.5px] font-black inline-flex items-center gap-1 group-hover:underline">
                    Coba Sekarang <span class="text-xs">›</span>
                </a>
            </div>
        </div>
    </div>
</section>


{{-- 6. KENAPA PILIH KITA PROPERTY? --}}
<section class="max-w-[1280px] mx-auto px-6 sm:px-8 mb-16">
    <div class="bg-[#051329] rounded-2xl p-6 sm:p-8 text-white grid grid-cols-1 lg:grid-cols-12 gap-6 items-center shadow-lg">
        <!-- Left: Red Slash & Title -->
        <div class="lg:col-span-3 flex items-center gap-3">
            <div class="w-2.5 h-12 bg-brand-red rounded-full -rotate-12 shrink-0"></div>
            <h2 class="text-white font-black text-[22px] sm:text-[24px] leading-tight">
                Kenapa<br>Pilih KITA<br>Property?
            </h2>
        </div>

        <!-- Right: 4 Highlights in a Row -->
        <div class="lg:col-span-9 grid grid-cols-2 sm:grid-cols-4 gap-6 text-center sm:text-left">
            <!-- 1 -->
            <div class="flex flex-col sm:flex-row items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                </div>
                <span class="text-[13px] font-bold text-white/90 leading-tight">Diskon Developer Pilihan</span>
            </div>

            <!-- 2 -->
            <div class="flex flex-col sm:flex-row items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                </div>
                <span class="text-[13px] font-bold text-white/90 leading-tight">Virtual Tour Properti</span>
            </div>

            <!-- 3 -->
            <div class="flex flex-col sm:flex-row items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <span class="text-[13px] font-bold text-white/90 leading-tight">Properti Terverifikasi</span>
            </div>

            <!-- 4 -->
            <div class="flex flex-col sm:flex-row items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="text-[13px] font-bold text-white/90 leading-tight">Bantuan Proses KPR</span>
            </div>
        </div>
    </div>
</section>


{{-- 7. ARTIKEL PROPERTI --}}
<section class="max-w-[1280px] mx-auto px-6 sm:px-8 mb-16">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-brand-navy font-black text-[22px] sm:text-[24px]">Artikel Properti</h2>
            <p class="text-gray-400 text-[13px] font-medium hidden sm:block">Wawasan, tips legalitas, dan panduan KPR terbaru</p>
        </div>
        <a href="{{ route('articles.index') }}" class="text-[13.5px] font-bold text-brand-red hover:underline flex items-center gap-1 shrink-0">
            Lihat Semua Artikel <span class="text-xs">›</span>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse ($articles->take(4) as $article)
            <a href="{{ route('articles.show', $article->slug) }}" class="bg-white border border-gray-200/90 rounded-2xl overflow-hidden p-4 sm:p-5 shadow-sm hover:shadow-lg hover:border-brand-red/40 hover:-translate-y-1 transition-all duration-300 group flex flex-col justify-between h-full">
                <div>
                    <div class="relative aspect-[16/10] rounded-xl overflow-hidden bg-gray-100 mb-4 shadow-inner">
                        <img loading="lazy" decoding="async" src="{{ $article->cover_image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <span class="absolute top-2.5 left-2.5 px-3 py-1 rounded-full bg-white/95 backdrop-blur text-brand-red text-[10.5px] font-black uppercase tracking-wide shadow-sm">
                            {{ $article->category ?? 'Tips Properti' }}
                        </span>
                    </div>
                    <div class="px-0.5">
                        <h3 class="text-brand-navy font-black text-[15px] leading-snug mb-3 group-hover:text-brand-red transition-colors line-clamp-2">
                            {{ $article->title }}
                        </h3>
                    </div>
                </div>
                <div class="pt-3.5 border-t border-gray-100 flex items-center justify-between text-[12px] font-bold text-gray-400 mt-2 px-0.5">
                    <span>{{ $article->published_at ? $article->published_at->translatedFormat('d M Y') : $article->created_at->translatedFormat('d M Y') }}</span>
                    <span class="text-brand-red text-xs font-black group-hover:translate-x-1 transition-transform inline-flex items-center gap-0.5">Baca <span>›</span></span>
                </div>
            </a>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-gray-200 p-8 text-center text-gray-500">
                Belum ada artikel saat ini.
            </div>
        @endforelse
    </div>
</section>


{{-- 8. CERITA DARI KLIEN KAMI --}}
@if ($testimonials->isNotEmpty())
<section class="max-w-[1280px] mx-auto px-6 sm:px-8 mb-16">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-brand-navy font-black text-[22px] sm:text-[24px]">Cerita dari Klien Kami</h2>
            <p class="text-gray-400 text-[13px] font-medium hidden sm:block">Pengalaman nyata para pembeli & pemilik properti bersama KITA Property</p>
        </div>
        <div class="flex items-center gap-2">
            <span id="testi-counter" class="text-xs font-bold text-gray-400 mr-1 select-none">1 / {{ $testimonials->count() }}</span>
            <button type="button" id="testi-prev-btn" aria-label="Sebelumnya" class="w-8 h-8 rounded-lg border border-gray-300 bg-white flex items-center justify-center text-gray-600 hover:text-brand-red hover:border-brand-red/40 hover:bg-red-50/40 active:scale-95 transition-all shadow-sm">
                <span class="text-sm font-bold">‹</span>
            </button>
            <button type="button" id="testi-next-btn" aria-label="Berikutnya" class="w-8 h-8 rounded-lg border border-gray-300 bg-white flex items-center justify-center text-gray-600 hover:text-brand-red hover:border-brand-red/40 hover:bg-red-50/40 active:scale-95 transition-all shadow-sm">
                <span class="text-sm font-bold">›</span>
            </button>
        </div>
    </div>

    <!-- Testimonial Slides Container -->
    <div id="testimonial-slider-container" class="relative">
        @foreach ($testimonials as $index => $testimonial)
            <div class="testimonial-slide bg-[#f8fafc] border border-gray-200/90 rounded-2xl p-6 sm:p-8 flex flex-col sm:flex-row items-center gap-6 sm:gap-8 shadow-sm transition-all duration-300 {{ $index === 0 ? 'block' : 'hidden opacity-0' }}" data-slide="{{ $index }}">
                <!-- Client Avatar -->
                <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl overflow-hidden shrink-0 shadow-sm border border-gray-200 bg-white">
                    <img loading="lazy" decoding="async" src="{{ $testimonial->photo_url }}" alt="{{ $testimonial->name }}" class="w-full h-full object-cover">
                </div>

                <!-- Quote Content -->
                <div class="flex-1 text-center sm:text-left">
                    <div class="flex items-center justify-center sm:justify-start gap-1 text-amber-400 text-sm mb-2 select-none">
                        @for ($i = 0; $i < ($testimonial->rating ?? 5); $i++)
                            <span>★</span>
                        @endfor
                    </div>
                    <div class="flex items-start gap-3 mb-3">
                        <span class="text-brand-red text-[36px] font-serif leading-none shrink-0 select-none hidden sm:inline-block">“</span>
                        <p class="text-gray-700 text-[14.5px] sm:text-[15.5px] font-medium leading-relaxed italic">
                            {{ $testimonial->quote }}
                        </p>
                    </div>
                    <div class="sm:pl-8">
                        <div class="text-brand-navy font-black text-[15px] sm:text-[16px]">{{ $testimonial->name }}</div>
                        <div class="text-gray-400 text-[12px] font-bold">{{ $testimonial->city ?? 'Klien Properti' }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if ($testimonials->count() > 1)
        <!-- Dot Indicators -->
        <div class="flex items-center justify-center gap-2 mt-4" id="testi-dots">
            @foreach ($testimonials as $index => $testimonial)
                <button type="button" class="testi-dot h-2 rounded-full transition-all duration-300 {{ $index === 0 ? 'bg-brand-red w-6' : 'bg-gray-300 hover:bg-gray-400 w-2' }}" data-dot="{{ $index }}" aria-label="Testimoni {{ $index + 1 }}"></button>
            @endforeach
        </div>
    @endif
</section>
@endif


{{-- 9. KONSULTASI PROPERTI SEKARANG BANNER --}}
<section class="max-w-[1280px] mx-auto px-6 sm:px-8 mb-8">
    <div class="bg-brand-red rounded-xl py-5 px-6 sm:px-8 text-white flex flex-col md:flex-row items-center justify-between gap-4 shadow-lg shadow-brand-red/25">
        <!-- Title -->
        <div class="text-center md:text-left">
            <h2 class="text-white font-black text-[20px] sm:text-[22px] tracking-tight">
                Konsultasi Properti Sekarang
            </h2>
        </div>

        <!-- Subtitle -->
        <div class="text-center md:text-left flex-1 md:px-6">
            <p class="text-white/90 text-[13.5px] font-medium">
                Diskusikan kebutuhan properti Anda dengan tim profesional KITA Property.
            </p>
        </div>

        <!-- Action Button -->
        <div class="shrink-0">
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('whatsapp_number', '6289680781999')) }}?text={{ urlencode('Halo KITA Property, saya ingin konsultasi kebutuhan properti.') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2.5 px-6 py-2.5 rounded-lg bg-white text-brand-red hover:bg-red-50 text-[13px] font-black shadow-md hover:scale-[1.02] active:scale-[0.98] transition-all">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                <span>Konsultasi Sekarang</span>
            </a>
        </div>
    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tabs = document.querySelectorAll('.search-tab');
        const statusInput = document.getElementById('search-status-input');
        
        tabs.forEach(tab => {
            tab.addEventListener('click', function() {
                // Remove active styling from all tabs
                tabs.forEach(t => {
                    t.classList.remove('bg-white', 'text-brand-navy', 'font-black', 'shadow-sm');
                    t.classList.add('text-white/80', 'font-bold');
                });
                
                // Add active styling to clicked tab
                this.classList.remove('text-white/80', 'font-bold');
                this.classList.add('bg-white', 'text-brand-navy', 'font-black', 'shadow-sm');

                if (statusInput) {
                    statusInput.value = this.dataset.target;
                }
            });
        });
    });
</script>
@endpush

@endsection
