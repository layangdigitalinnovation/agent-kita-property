@extends('layouts.app')

@section('title', 'Artikel & Insight — Agent Kita Property')
@section('meta_description', 'Artikel, tips, dan insight seputar membeli rumah, investasi properti, dan pengajuan KPR di Indonesia dari tim Agent Kita Property.')

@push('schema')
{!! \App\Support\Schema::itemList($articles, 'articles.show', 'title') !!}
@endpush

@section('content')
<section class="max-w-[1280px] mx-auto px-8 pt-11">
    <h1 class="text-brand-navy text-[26px] font-black mb-8">Artikel & Insight</h1>
    <div class="grid grid-cols-1 min-[700px]:grid-cols-2 min-[1000px]:grid-cols-3 gap-6">
        @foreach ($articles as $article)
            <a href="{{ route('articles.show', $article) }}" class="group block bg-white border border-brand-line rounded-2xl overflow-hidden p-3 shadow-sm hover:shadow-md hover:border-brand-red/30 transition-all flex flex-col h-full">
                <div class="relative aspect-[1.7/1] rounded-xl overflow-hidden mb-3 bg-brand-soft shrink-0">
                    <img loading="lazy" decoding="async" src="{{ $article->cover_image ? asset('storage/'.$article->cover_image) : asset('images/placeholder-property.jpg') }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute left-3 top-3 h-6 px-3 bg-white/95 backdrop-blur rounded-full flex items-center text-[10px] font-black text-brand-red uppercase shadow-sm">{{ $article->category ?? 'Berita' }}</div>
                </div>
                <div class="flex flex-col flex-1 px-1 pb-1">
                    <h3 class="text-brand-navy text-[15px] font-extrabold leading-snug mb-2 group-hover:text-brand-red transition-colors line-clamp-2">{{ $article->title }}</h3>
                    <p class="text-brand-muted text-[13px] leading-relaxed line-clamp-2 mb-3">{{ $article->excerpt }}</p>
                    <time datetime="{{ $article->published_at?->toDateString() }}" class="text-[11.5px] font-bold text-[#7a8399] mt-auto">{{ $article->published_at?->translatedFormat('d M Y') }}</time>
                </div>
            </a>
        @endforeach
    </div>
    <div class="mt-8">{{ $articles->links() }}</div>
</section>
<div class="h-16"></div>
@endsection
