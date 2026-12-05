@extends('layouts.app')

@section('title', request('page', 1) > 1
    ? 'Listing Properti Dijual — Halaman ' . request('page') . ' | Agent Kita Property'
    : 'Listing Properti Dijual di Jabodetabek — Agent Kita Property')
@section('meta_description', 'Jelajahi listing properti dijual di Jabodetabek. Filter berdasarkan tipe, harga, dan jumlah kamar untuk menemukan rumah impian Anda bersama agen Agent Kita Property.')
{{-- Canonical keeps the page number (so deep pages stay indexable) but drops
     filter/sort params, which would otherwise create near-duplicate URLs. --}}
@section('canonical', request('page', 1) > 1
    ? route('listings.index') . '?page=' . (int) request('page')
    : route('listings.index'))
@section('robots', request('page', 1) > 1 ? 'noindex, follow' : 'index, follow, max-image-preview:large')

@push('schema')
{!! \App\Support\Schema::itemList($listings, 'listings.show', 'title') !!}
@endpush

@section('content')
@php
    $selectedTypes = collect(request('type', []))->map(fn($v) => (int)$v)->all();
    $totalActiveFilters = count($selectedTypes) 
        + (request('bedrooms') ? 1 : 0) 
        + (request('q') ? 1 : 0) 
        + (request('price_range') ? 1 : 0) 
        + (request('luas_tanah') ? 1 : 0);

    $sortedTypes = $propertyTypes->sortBy(function($t) use ($selectedTypes) {
        return in_array($t->id, $selectedTypes) ? '0_' . strtolower($t->name) : '1_' . strtolower($t->name);
    });

    $mainTypeNames = ['Rumah', 'Apartemen', 'Ruko / Rukan', 'Ruko', 'Tanah', 'Villa'];
    $mainTypes = $propertyTypes->filter(fn($t) => in_array($t->name, $mainTypeNames))->values();
    if ($mainTypes->isEmpty()) {
        $mainTypes = $propertyTypes->sortByDesc(fn($t) => $t->listings_count ?? 0)->take(5)->values();
    }

    $priceRangeLabels = [
        '0-500000000' => '< Rp 500 Jt',
        '500000000-1000000000' => 'Rp 500 Jt - 1 M',
        '1000000000-2000000000' => 'Rp 1 M - 2 M',
        '2000000000-5000000000' => 'Rp 2 M - 5 M',
        '5000000000-' => '> Rp 5 M',
    ];
@endphp

<!-- Top Unified Filter Section -->
<section class="bg-white border-b border-brand-line py-5 shadow-xs relative md:sticky md:top-[74px] z-30">
    <div class="max-w-[1280px] mx-auto px-4 sm:px-8">
        <form action="{{ route('listings.index') }}" method="GET" id="listing-filter-form" class="space-y-3.5">
            
            <!-- Primary Filter Bar: Search + Type Selector + Price + Bedrooms + Submit -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
                
                <!-- 1. Search Keyword / Lokasi (lg:col-span-4) -->
                <div class="lg:col-span-4 relative">
                    <label class="h-11 border border-brand-line rounded-xl bg-[#f8f9fb] hover:bg-white focus-within:bg-white focus-within:border-brand-red focus-within:ring-2 focus-within:ring-brand-red/20 flex items-center gap-2.5 px-3.5 transition-all cursor-text">
                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="search" 
                               name="q" 
                               value="{{ request('q') }}" 
                               placeholder="Cari properti, lokasi, atau developer..." 
                               class="w-full bg-transparent border-0 outline-none text-[13px] font-semibold text-brand-navy placeholder:text-gray-400">
                    </label>
                </div>

                <!-- 2. Tipe Properti Selector Button (lg:col-span-3) -->
                <div class="lg:col-span-3 relative" id="type-selector-wrapper">
                    <button type="button" 
                            id="type-selector-trigger" 
                            class="h-11 w-full border rounded-xl px-3.5 flex items-center justify-between text-[13px] font-bold transition-all focus:ring-2 focus:ring-brand-red/20 outline-none {{ count($selectedTypes) > 0 ? 'bg-red-50/80 border-brand-red text-brand-red shadow-xs' : 'bg-[#f8f9fb] hover:bg-white border-brand-line text-brand-navy' }}">
                        <span class="flex items-center gap-2 truncate">
                            <svg class="w-4 h-4 {{ count($selectedTypes) > 0 ? 'text-brand-red' : 'text-gray-500' }} shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            <span id="type-selector-label" class="truncate">
                                @if(count($selectedTypes) === 0)
                                    Semua Tipe Properti
                                @elseif(count($selectedTypes) === 1)
                                    {{ $propertyTypes->firstWhere('id', $selectedTypes[0])?->name ?? '1 Tipe Terpilih' }}
                                @else
                                    {{ count($selectedTypes) }} Tipe Terpilih
                                @endif
                            </span>
                        </span>
                        <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200" id="type-selector-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>

                    <!-- Responsive Modal / Bottom Sheet for Tipe Properti -->
                    <!-- Backdrop Overlay (Mobile only) -->
                    <div id="type-modal-backdrop" class="hidden fixed inset-0 bg-black/60 backdrop-blur-xs z-50 md:hidden transition-opacity"></div>

                    <!-- Modal / Drawer Container -->
                    <div id="type-modal-container" 
                         class="hidden fixed md:absolute z-[60] md:z-40 
                                inset-x-0 bottom-0 md:inset-auto md:left-0 md:top-full md:mt-2 
                                w-full md:w-[460px] max-w-full md:max-w-none
                                bg-white rounded-t-[28px] md:rounded-2xl 
                                shadow-[0_-12px_45px_rgba(0,0,0,0.25)] md:shadow-2xl 
                                border-t md:border border-brand-line 
                                p-5 pb-6 md:pb-5 flex flex-col max-h-[85vh] md:max-h-[480px]">
                        
                        <!-- Mobile Drag Handle -->
                        <div class="md:hidden w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-3 shrink-0"></div>

                        <!-- Modal Header -->
                        <div class="flex items-center justify-between pb-3 border-b border-brand-line shrink-0">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-lg bg-red-50 text-brand-red flex items-center justify-center">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                </span>
                                <span class="text-[13.5px] font-black text-brand-navy">Pilih Tipe Properti</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <button type="button" id="btn-modal-reset" class="text-[11.5px] font-bold text-gray-400 hover:text-brand-red transition-colors px-1">
                                    Reset
                                </button>
                                <button type="button" id="btn-modal-close" class="w-7 h-7 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-500 hover:text-brand-navy flex items-center justify-center text-xs font-bold transition-colors" aria-label="Tutup">
                                    ✕
                                </button>
                            </div>
                        </div>

                        <!-- Search Input inside Modal -->
                        <div class="pt-3 pb-2 shrink-0">
                            <div class="relative">
                                <input type="text" 
                                       id="type-search-box" 
                                       placeholder="Cari tipe properti (misal: Canella, Verona)..." 
                                       autocomplete="off"
                                       class="w-full h-9 pl-8 pr-7 text-[12.5px] font-semibold text-brand-navy bg-[#f8f9fb] border border-brand-line rounded-xl focus:outline-none focus:border-brand-red focus:bg-white transition-all">
                                <svg class="w-3.5 h-3.5 text-gray-400 absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <button type="button" id="btn-clear-search-box" class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 text-xs">✕</button>
                            </div>
                        </div>

                        <!-- Scrollable Checkbox Grid (2 Columns on Desktop & Tablet, 1 on small screens) -->
                        <div id="type-modal-scroll" class="overflow-y-auto flex-1 my-1 pr-1 grid grid-cols-1 sm:grid-cols-2 gap-1.5 select-none [scrollbar-width:thin] [scrollbar-color:#d1d5db_transparent]">
                            @foreach ($sortedTypes as $type)
                                @php $isChecked = in_array($type->id, $selectedTypes); @endphp
                                <label class="type-modal-item flex items-center justify-between p-2.5 rounded-xl border cursor-pointer transition-all {{ $isChecked ? 'bg-red-50/80 border-brand-red/40 text-brand-red font-bold shadow-xs' : 'bg-white border-gray-100 hover:border-gray-200 hover:bg-gray-50 text-[#39445e] font-semibold' }}"
                                       data-name="{{ strtolower($type->name) }}">
                                    <div class="flex items-center gap-2.5 min-w-0 pr-1">
                                        <input type="checkbox" 
                                               name="type[]" 
                                               value="{{ $type->id }}" 
                                               @checked($isChecked)
                                               class="type-modal-cb w-4 h-4 rounded border-gray-300 text-brand-red focus:ring-brand-red/30 cursor-pointer accent-brand-red shrink-0">
                                        <span class="truncate text-[12.5px]">{{ $type->name }}</span>
                                    </div>
                                    @if(isset($type->listings_count) && $type->listings_count > 0)
                                        <span class="text-[10px] {{ $isChecked ? 'text-brand-red' : 'text-gray-400' }} font-bold shrink-0">
                                            ({{ $type->listings_count }})
                                        </span>
                                    @endif
                                </label>
                            @endforeach
                            <p id="type-modal-empty" class="hidden col-span-full text-center py-8 text-[12.5px] text-gray-400 font-medium">
                                Tipe properti tidak ditemukan
                            </p>
                        </div>

                        <!-- Sticky Modal Bottom Action Footer -->
                        <div class="pt-3 border-t border-brand-line flex items-center justify-between gap-3 shrink-0">
                            <div class="text-[12px] font-bold text-gray-500">
                                <span id="modal-selected-count">{{ count($selectedTypes) }}</span> tipe dipilih
                            </div>
                            <button type="submit" 
                                    class="h-10 px-5 rounded-xl bg-brand-red text-white text-[12.5px] font-extrabold hover:bg-brand-red-hover transition-all shadow-md shadow-brand-red/20 flex items-center gap-2">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Terapkan Filter</span>
                            </button>
                        </div>

                    </div>
                </div>

                <!-- 3. Rentang Harga (lg:col-span-2) -->
                <div class="lg:col-span-2">
                    <select name="price_range" 
                            class="h-11 w-full border rounded-xl px-3 text-[13px] font-bold focus:border-brand-red focus:ring-2 focus:ring-brand-red/20 outline-none transition-all cursor-pointer {{ request('price_range') ? 'bg-red-50/70 border-brand-red text-brand-red' : 'bg-[#f8f9fb] hover:bg-white border-brand-line text-brand-navy' }}">
                        <option value="">Semua Harga</option>
                        @foreach ($priceRangeLabels as $rangeKey => $rangeTitle)
                            <option value="{{ $rangeKey }}" @selected(request('price_range') === $rangeKey)>{{ $rangeTitle }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- 4. Kamar Tidur (lg:col-span-1) -->
                <div class="lg:col-span-1">
                    <select name="bedrooms" 
                            class="h-11 w-full border rounded-xl px-2.5 text-[13px] font-bold focus:border-brand-red focus:ring-2 focus:ring-brand-red/20 outline-none transition-all cursor-pointer {{ request('bedrooms') ? 'bg-red-50/70 border-brand-red text-brand-red' : 'bg-[#f8f9fb] hover:bg-white border-brand-line text-brand-navy' }}">
                        <option value="">Kamar</option>
                        @foreach ([1, 2, 3, 4] as $n)
                            <option value="{{ $n }}" @selected((int) request('bedrooms') === $n)>{{ $n }}+ KT</option>
                        @endforeach
                    </select>
                </div>

                <!-- 5. Tombol Cari (lg:col-span-2) -->
                <div class="lg:col-span-2 flex items-center gap-2">
                    <button type="submit" 
                            class="h-11 w-full rounded-xl bg-gradient-to-r from-brand-red to-brand-red-hover text-white text-[13px] font-extrabold hover:opacity-95 transition-all shadow-md shadow-brand-red/20 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <span>Cari</span>
                    </button>
                    @if($totalActiveFilters > 0)
                        <a href="{{ route('listings.index') }}" 
                           class="h-11 px-3 rounded-xl border border-brand-line text-gray-400 hover:text-brand-red hover:border-brand-red flex items-center justify-center transition-colors shrink-0" 
                           title="Hapus Semua Filter">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </a>
                    @endif
                </div>

            </div>

            <!-- Quick Category Strip (Instant 1-Click Access) -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1 [scrollbar-width:none] text-[12px] font-bold select-none pt-1">
                <span class="text-gray-400 text-[11px] shrink-0 mr-1 hidden sm:inline">Kategori Cepat:</span>
                
                <a href="{{ route('listings.index', request()->except(['type', 'page'])) }}" 
                   class="px-3 py-1.5 rounded-full border transition-all shrink-0 {{ count($selectedTypes) === 0 ? 'bg-brand-navy text-white border-brand-navy shadow-xs' : 'bg-white border-brand-line text-[#39445e] hover:border-brand-navy' }}">
                    Semua Properti
                </a>

                @foreach ($mainTypes as $mType)
                    @php 
                        $isMActive = in_array($mType->id, $selectedTypes); 
                        $params = request()->except('page');
                        $params['type'] = [$mType->id];
                    @endphp
                    <a href="{{ route('listings.index', $params) }}" 
                       class="px-3.5 py-1.5 rounded-full border transition-all shrink-0 flex items-center gap-1.5 {{ $isMActive ? 'bg-brand-red text-white border-brand-red shadow-xs' : 'bg-white border-brand-line text-[#39445e] hover:border-brand-red hover:text-brand-red' }}">
                        <span>{{ $mType->name }}</span>
                        @if(isset($mType->listings_count) && $mType->listings_count > 0)
                            <span class="text-[10px] {{ $isMActive ? 'text-white/80' : 'text-gray-400' }}">({{ $mType->listings_count }})</span>
                        @endif
                    </a>
                @endforeach

                <button type="button" 
                        id="btn-open-more-types" 
                        class="px-3.5 py-1.5 rounded-full border border-dashed border-gray-300 text-brand-navy hover:border-brand-red hover:text-brand-red transition-all shrink-0 flex items-center gap-1.5 bg-white">
                    <span>Semua Tipe ({{ $propertyTypes->count() }})</span>
                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
            </div>

            {{-- Hidden sort param to preserve active sorting --}}
            <input type="hidden" name="sort" id="sort-hidden-input" value="{{ request('sort', 'terbaru') }}">
        </form>
    </div>
</section>

<!-- Main Content Area -->
<div class="max-w-[1280px] mx-auto px-4 sm:px-8 pt-6">
    <!-- Breadcrumb & Header Results Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-brand-line/60">
        <div>
            <div class="flex items-center gap-1.5 text-[#6d7890] text-[12px] font-bold mb-1">
                <a href="{{ route('home') }}" class="hover:text-brand-red transition-colors">Beranda</a>
                <span>/</span>
                <span class="text-brand-navy">Listing</span>
            </div>
            <h1 class="text-brand-navy text-[20px] sm:text-[24px] font-black tracking-tight">Properti Dijual di Seluruh Indonesia</h1>
            <p class="text-[#5e6a84] text-[12.5px] font-semibold mt-0.5">Menampilkan {{ $listings->count() }} dari {{ $listings->total() }} properti</p>
        </div>

        <!-- Sort Select on Right Header -->
        <div class="flex items-center gap-2 self-start sm:self-auto shrink-0">
            <span class="text-[12px] font-bold text-gray-400">Urutkan:</span>
            <select id="sort-quick-select" 
                    class="h-9 px-3 rounded-lg border border-brand-line text-[12.5px] font-bold text-brand-navy bg-white hover:border-brand-red focus:border-brand-red focus:ring-1 focus:ring-brand-red outline-none transition-all cursor-pointer">
                <option value="terbaru" @selected(request('sort', 'terbaru') === 'terbaru')>Terbaru</option>
                <option value="harga_asc" @selected(request('sort') === 'harga_asc')>Harga Terendah</option>
                <option value="harga_desc" @selected(request('sort') === 'harga_desc')>Harga Tertinggi</option>
            </select>
        </div>
    </div>

    <!-- Active Filters Chips Strip -->
    @if($totalActiveFilters > 0)
        <div class="flex items-center gap-2 flex-wrap pt-4 pb-1">
            <span class="text-[12px] font-bold text-gray-400 mr-1">Filter Aktif:</span>

            @if(request('q'))
                <a href="{{ route('listings.index', request()->except('q')) }}" 
                   class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[12px] font-bold bg-gray-100 text-brand-navy hover:bg-gray-200 transition-colors">
                    <span>"{{ request('q') }}"</span>
                    <span class="text-gray-400 hover:text-brand-red">✕</span>
                </a>
            @endif

            @foreach ($selectedTypes as $typeId)
                @php $typeName = $propertyTypes->firstWhere('id', $typeId)?->name; @endphp
                @if($typeName)
                    @php
                        $remainingTypes = array_values(array_diff($selectedTypes, [$typeId]));
                        $urlParams = request()->except('type');
                        if (count($remainingTypes) > 0) {
                            $urlParams['type'] = $remainingTypes;
                        }
                    @endphp
                    <a href="{{ route('listings.index', $urlParams) }}" 
                       class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[12px] font-bold bg-red-50 text-brand-red border border-brand-red/20 hover:bg-red-100 transition-colors">
                        <span>{{ $typeName }}</span>
                        <span class="text-brand-red/60 hover:text-brand-red">✕</span>
                    </a>
                @endif
            @endforeach

            @if(request('price_range') && isset($priceRangeLabels[request('price_range')]))
                <a href="{{ route('listings.index', request()->except('price_range')) }}" 
                   class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[12px] font-bold bg-gray-100 text-brand-navy hover:bg-gray-200 transition-colors">
                    <span>Harga: {{ $priceRangeLabels[request('price_range')] }}</span>
                    <span class="text-gray-400 hover:text-brand-red">✕</span>
                </a>
            @endif

            @if(request('bedrooms'))
                <a href="{{ route('listings.index', request()->except('bedrooms')) }}" 
                   class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[12px] font-bold bg-gray-100 text-brand-navy hover:bg-gray-200 transition-colors">
                    <span>{{ request('bedrooms') }}+ KT</span>
                    <span class="text-gray-400 hover:text-brand-red">✕</span>
                </a>
            @endif

            <a href="{{ route('listings.index') }}" 
               class="text-[12px] font-extrabold text-brand-red hover:underline ml-2 transition-all">
                Hapus Semua Filter
            </a>
        </div>
    @endif

    <!-- Full-Width Listing Cards Grid (Spacious 3 Columns) -->
    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($listings as $listing)
            <x-listing-card :listing="$listing" :saved="in_array($listing->id, $savedIds)" />
        @empty
            <div class="col-span-full py-16 text-center bg-brand-soft rounded-2xl border border-brand-line">
                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                <p class="text-brand-navy font-black text-base mb-1">Tidak ada properti yang cocok</p>
                <p class="text-gray-500 text-xs mb-4">Coba sesuaikan kata kunci atau hapus beberapa filter pencarian.</p>
                <a href="{{ route('listings.index') }}" class="inline-flex items-center gap-2 px-5 py-2 rounded-xl bg-brand-red text-white text-[12.5px] font-extrabold hover:bg-brand-red-hover transition-colors shadow-sm">
                    Lihat Semua Properti
                </a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-10">
        {{ $listings->onEachSide(1)->links() }}
    </div>
</div>

<div class="h-16"></div>

@push('scripts')
<style>
    #type-modal-scroll::-webkit-scrollbar {
        width: 4px;
    }
    #type-modal-scroll::-webkit-scrollbar-track {
        background: transparent;
    }
    #type-modal-scroll::-webkit-scrollbar-thumb {
        background-color: #d1d5db;
        border-radius: 4px;
    }
    #type-modal-scroll::-webkit-scrollbar-thumb:hover {
        background-color: #9ca3af;
    }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Modal & Backdrop Elements
    const triggerBtn = document.getElementById('type-selector-trigger');
    const openMoreBtn = document.getElementById('btn-open-more-types');
    const modalContainer = document.getElementById('type-modal-container');
    const backdrop = document.getElementById('type-modal-backdrop');
    const closeBtn = document.getElementById('btn-modal-close');
    const chevron = document.getElementById('type-selector-chevron');

    function openModal() {
        if (!modalContainer) return;
        modalContainer.classList.remove('hidden');
        if (backdrop) backdrop.classList.remove('hidden');
        if (chevron) chevron.style.transform = 'rotate(180deg)';
        if (window.innerWidth < 768) {
            document.body.style.overflow = 'hidden';
        }
        const searchInput = document.getElementById('type-search-box');
        if (searchInput) {
            setTimeout(() => searchInput.focus(), 100);
        }
    }

    function closeModal() {
        if (!modalContainer) return;
        modalContainer.classList.add('hidden');
        if (backdrop) backdrop.classList.add('hidden');
        if (chevron) chevron.style.transform = 'rotate(0deg)';
        document.body.style.overflow = '';
    }

    if (triggerBtn) {
        triggerBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            if (modalContainer.classList.contains('hidden')) {
                openModal();
            } else {
                closeModal();
            }
        });
    }

    if (openMoreBtn) {
        openMoreBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            openModal();
        });
    }

    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (backdrop) backdrop.addEventListener('click', closeModal);

    // Close when clicking outside on desktop
    document.addEventListener('click', function (e) {
        if (window.innerWidth >= 768 && modalContainer && !modalContainer.contains(e.target) && triggerBtn && !triggerBtn.contains(e.target)) {
            closeModal();
        }
    });

    if (modalContainer) {
        modalContainer.addEventListener('click', function (e) {
            e.stopPropagation();
        });
    }

    // Live Instant Search inside Modal
    const searchBox = document.getElementById('type-search-box');
    const clearSearchBtn = document.getElementById('btn-clear-search-box');
    const modalItems = document.querySelectorAll('.type-modal-item');
    const emptyNotice = document.getElementById('type-modal-empty');

    if (searchBox) {
        searchBox.addEventListener('input', function () {
            const query = this.value.toLowerCase().trim();
            let visibleCount = 0;

            if (clearSearchBtn) {
                clearSearchBtn.classList.toggle('hidden', query.length === 0);
            }

            modalItems.forEach(item => {
                const name = item.getAttribute('data-name') || '';
                const match = name.includes(query);
                item.style.display = match ? 'flex' : 'none';
                if (match) visibleCount++;
            });

            if (emptyNotice) {
                emptyNotice.classList.toggle('hidden', visibleCount > 0);
            }
        });

        if (clearSearchBtn) {
            clearSearchBtn.addEventListener('click', function () {
                searchBox.value = '';
                searchBox.dispatchEvent(new Event('input'));
                searchBox.focus();
            });
        }

        // Prevent accidental form submission on Enter inside search box
        searchBox.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const visibleItems = Array.from(modalItems).filter(item => item.style.display !== 'none');
                if (visibleItems.length === 1) {
                    const cb = visibleItems[0].querySelector('input[type="checkbox"]');
                    if (cb) {
                        cb.checked = !cb.checked;
                        cb.dispatchEvent(new Event('change'));
                    }
                }
            }
        });
    }

    // Checkbox Toggle Updates
    const checkboxes = document.querySelectorAll('.type-modal-cb');
    const countSummary = document.getElementById('modal-selected-count');
    const selectorLabel = document.getElementById('type-selector-label');

    function updateCount() {
        const checkedList = Array.from(checkboxes).filter(cb => cb.checked);
        const count = checkedList.length;

        if (countSummary) {
            countSummary.textContent = count;
        }

        if (selectorLabel) {
            if (count === 0) {
                selectorLabel.textContent = 'Semua Tipe Properti';
            } else if (count === 1) {
                const text = checkedList[0].closest('label').querySelector('span').textContent;
                selectorLabel.textContent = text;
            } else {
                selectorLabel.textContent = count + ' Tipe Terpilih';
            }
        }
    }

    checkboxes.forEach(cb => {
        cb.addEventListener('change', function () {
            const parent = this.closest('.type-modal-item');
            if (parent) {
                if (this.checked) {
                    parent.classList.add('bg-red-50/80', 'border-brand-red/40', 'text-brand-red', 'font-bold', 'shadow-xs');
                    parent.classList.remove('bg-white', 'border-gray-100', 'text-[#39445e]');
                } else {
                    parent.classList.remove('bg-red-50/80', 'border-brand-red/40', 'text-brand-red', 'font-bold', 'shadow-xs');
                    parent.classList.add('bg-white', 'border-gray-100', 'text-[#39445e]');
                }
            }
            updateCount();
        });
    });

    // Reset button inside modal
    const resetModalBtn = document.getElementById('btn-modal-reset');
    if (resetModalBtn) {
        resetModalBtn.addEventListener('click', function () {
            checkboxes.forEach(cb => {
                cb.checked = false;
                const parent = cb.closest('.type-modal-item');
                if (parent) {
                    parent.classList.remove('bg-red-50/80', 'border-brand-red/40', 'text-brand-red', 'font-bold', 'shadow-xs');
                    parent.classList.add('bg-white', 'border-gray-100', 'text-[#39445e]');
                }
            });
            if (searchBox) {
                searchBox.value = '';
                searchBox.dispatchEvent(new Event('input'));
            }
            updateCount();
        });
    }

    // Sort select sync
    const sortQuickSelect = document.getElementById('sort-quick-select');
    const sortHiddenInput = document.getElementById('sort-hidden-input');
    const filterForm = document.getElementById('listing-filter-form');

    if (sortQuickSelect && sortHiddenInput && filterForm) {
        sortQuickSelect.addEventListener('change', function () {
            sortHiddenInput.value = this.value;
            filterForm.submit();
        });
    }
});
</script>
@endpush
@endsection
