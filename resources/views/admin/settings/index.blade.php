@extends('backend.layout')
@section('title', 'Pengaturan Website — Agent Kita Property')

@section('content')
<div class="flex flex-col md:flex-row justify-between md:items-center gap-4 mb-6">
    <div>
        <h1 class="text-brand-navy text-[22px] font-black">Pengaturan Website</h1>
        <p class="text-[13px] text-gray-500 font-medium">Kelola informasi kontak, alamat kantor, dan tautan media sosial resmi Agent Kita Property.</p>
    </div>
</div>

@if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-800 p-4 rounded-xl mb-6 font-bold flex items-center gap-3">
        <svg class="w-5 h-5 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        <span>{{ session('success') }}</span>
    </div>
@endif

<form action="{{ route('admin.settings.update') }}" method="POST" class="bg-white border border-brand-line rounded-2xl p-6 sm:p-8 space-y-8 max-w-3xl shadow-sm">
    @csrf
    @method('PUT')

    <!-- Section 1: Kontak & Kantor -->
    <div>
        <h3 class="text-base font-black text-brand-navy border-b border-brand-line pb-3 flex items-center gap-2.5">
            <svg class="w-5 h-5 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
            Pengaturan Kontak & Kantor
        </h3>

        <div class="mt-5 space-y-5">
            <div>
                <label class="block text-sm font-bold text-brand-navy mb-1.5">Nomor WhatsApp CS (Utama)</label>
                <p class="text-[12px] text-gray-500 mb-2">Semua tombol "Hubungi via WhatsApp" di website akan mengarah ke nomor ini. Gunakan format kode negara (contoh: 6289680781999).</p>
                <input type="text" name="whatsapp_number" value="{{ $settings['whatsapp_number'] ?? '' }}" class="w-full border border-brand-line rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-red/20 focus:border-brand-red transition-all" placeholder="6289680781999" required>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-bold text-brand-navy mb-1.5">Nomor Telepon Kantor</label>
                    <input type="text" name="office_phone" value="{{ $settings['office_phone'] ?? '0896-8078-1999' }}" class="w-full border border-brand-line rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-red/20 focus:border-brand-red transition-all" placeholder="0896-8078-1999">
                </div>

                <div>
                    <label class="block text-sm font-bold text-brand-navy mb-1.5">Email Kontak Resmi</label>
                    <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}" class="w-full border border-brand-line rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-red/20 focus:border-brand-red transition-all" placeholder="ciptakreativitaspersada@gmail.com" required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-brand-navy mb-1.5">Alamat Kantor</label>
                <textarea name="office_address" rows="3" class="w-full border border-brand-line rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-red/20 focus:border-brand-red transition-all" placeholder="Alamat lengkap kantor...">{{ $settings['office_address'] ?? '' }}</textarea>
            </div>
        </div>
    </div>

    <!-- Section 2: Media Sosial -->
    <div class="pt-2">
        <div class="border-b border-brand-line pb-3">
            <h3 class="text-base font-black text-brand-navy flex items-center gap-2.5">
                <svg class="w-5 h-5 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                Tautan Media Sosial (Footer)
            </h3>
            <p class="text-[12px] text-gray-500 mt-1">Tautan media sosial resmi yang akan ditampilkan pada footer di bawah "Hubungi Kami". Kosongkan jika tautan belum tersedia.</p>
        </div>

        <div class="mt-5 space-y-4">
            <!-- Facebook -->
            <div>
                <label class="flex items-center gap-2 text-sm font-bold text-brand-navy mb-1.5">
                    <span class="w-6 h-6 rounded-md bg-[#1877F2] text-white flex items-center justify-center shrink-0 shadow-sm">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </span>
                    <span>Tautan Facebook</span>
                </label>
                <input type="url" name="facebook_url" value="{{ $settings['facebook_url'] ?? '' }}" class="w-full border border-brand-line rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-red/20 focus:border-brand-red transition-all" placeholder="https://facebook.com/agentkitaproperty">
            </div>

            <!-- Instagram -->
            <div>
                <label class="flex items-center gap-2 text-sm font-bold text-brand-navy mb-1.5">
                    <span class="w-6 h-6 rounded-md bg-gradient-to-tr from-[#f09433] via-[#dc2743] to-[#bc1888] text-white flex items-center justify-center shrink-0 shadow-sm">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </span>
                    <span>Tautan Instagram</span>
                </label>
                <input type="url" name="instagram_url" value="{{ $settings['instagram_url'] ?? '' }}" class="w-full border border-brand-line rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-red/20 focus:border-brand-red transition-all" placeholder="https://instagram.com/agentkitaproperty">
            </div>

            <!-- TikTok -->
            <div>
                <label class="flex items-center gap-2 text-sm font-bold text-brand-navy mb-1.5">
                    <span class="w-6 h-6 rounded-md bg-black text-white flex items-center justify-center shrink-0 shadow-sm border border-gray-800">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1.04-.1z"/></svg>
                    </span>
                    <span>Tautan TikTok</span>
                </label>
                <input type="url" name="tiktok_url" value="{{ $settings['tiktok_url'] ?? '' }}" class="w-full border border-brand-line rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-red/20 focus:border-brand-red transition-all" placeholder="https://tiktok.com/@agentkitaproperty">
            </div>

            <!-- Twitter / X -->
            <div>
                <label class="flex items-center gap-2 text-sm font-bold text-brand-navy mb-1.5">
                    <span class="w-6 h-6 rounded-md bg-black text-white flex items-center justify-center shrink-0 shadow-sm border border-gray-800">
                        <svg class="w-3 h-3 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </span>
                    <span>Tautan Twitter / X</span>
                </label>
                <input type="url" name="twitter_url" value="{{ $settings['twitter_url'] ?? '' }}" class="w-full border border-brand-line rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-red/20 focus:border-brand-red transition-all" placeholder="https://twitter.com/agentkitaproperty">
            </div>

            <!-- YouTube -->
            <div>
                <label class="flex items-center gap-2 text-sm font-bold text-brand-navy mb-1.5">
                    <span class="w-6 h-6 rounded-md bg-[#FF0000] text-white flex items-center justify-center shrink-0 shadow-sm">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    </span>
                    <span>Tautan YouTube</span>
                </label>
                <input type="url" name="youtube_url" value="{{ $settings['youtube_url'] ?? '' }}" class="w-full border border-brand-line rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-red/20 focus:border-brand-red transition-all" placeholder="https://youtube.com/@agentkitaproperty">
            </div>
        </div>
    </div>

    <!-- Submit Button -->
    <div class="flex justify-end border-t border-brand-line pt-6">
        <button type="submit" class="h-11 px-7 rounded-xl bg-brand-red text-white text-[13px] font-extrabold hover:bg-brand-red-hover transition-all shadow-md hover:shadow-brand-red/25 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span>Simpan Pengaturan</span>
        </button>
    </div>
</form>
@endsection
