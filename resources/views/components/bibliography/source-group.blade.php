@props(['letter', 'sources'])

<section 
        id="letter-{{ $letter }}" 
        data-letter-section="{{ $letter }}" 
        class="letter-group grid grid-cols-1 md:grid-cols[88px_minmax(0,1fr)] xl:grid-cols-[104px_minmax(0,1fr)] gao-3 md:gap-6 xl:gap-16 mb-16 md:mb-24 pb-4 scroll-mt-[126px] md:scroll-mt-[100px]">

        <div class="letter-marker md:sticky md:top-[100px] self-start flex items-baseline gap-3 md:block border-b border-kelabu-4/45 dark:border-serumpun-middark md:border-b-0 pb-2 md:pb-0">
            <span class="font-serif font-medium text-5xl sm:text-6xl md:text-[74px] leading-[0.86] text-serumpun-dark dark:text-kelabu-5 select-none">
                {{ $letter }}
            </span>
            <span class="md:hidden text-[11px] font-semibold uppercase tracking-widest text-kelabu-3 dark:text-kelabu-4">
                {{ $sources->count() }} rujukan
            </span>
        </div>
        <div class="references space-y-5 sm:space-y-6 pt-1 md:pt-2">
            @foreach ($sources as $source)
                <x-bibliography.source-entry :source="$source"/>
            @endforeach
        </div>
</section>