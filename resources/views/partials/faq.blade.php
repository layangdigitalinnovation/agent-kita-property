{{-- Visible FAQ plus matching FAQPage structured data. Expects $faqs = [question => answer]. --}}
@push('schema')
{!! \App\Support\Schema::faq($faqs) !!}
@endpush

<section class="max-w-[1000px] mx-auto px-8 mb-20">
    <h2 class="text-brand-navy text-[24px] font-black mb-6">Pertanyaan yang Sering Diajukan</h2>
    <div class="space-y-4">
        @foreach ($faqs as $question => $answer)
            <details class="border border-brand-line rounded-2xl p-6" @if ($loop->first) open @endif>
                <summary class="text-brand-navy text-[15px] font-black cursor-pointer">{{ $question }}</summary>
                <p class="text-[#3a455e] text-[14px] font-medium leading-relaxed mt-4">{{ $answer }}</p>
            </details>
        @endforeach
    </div>
</section>
