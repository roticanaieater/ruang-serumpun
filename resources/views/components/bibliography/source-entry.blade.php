@props(['source'])

<article class="bib-entry">
    <p class="chicago-hanging text-[14.5px] sm:text-[15.5px] leading-[1.72] text-serumpun-dark dark:text-[#e8edf2]">

        {{ $source['authors']}},

        @if ($source['source_type'] === 'book_chapter')
            "{{ $source['title']}}."
            In <em>{{ $source['container_title']}}</em>,
            edited by {{ $source['editors']}},
            {{ $source['page_range']}},

        @else 
            <em>{{ $source['title']}}</em>@if (!empty($source['subtitle'])): {{$source['subtitle']}}
            @endif

            @if (!empty($source['edition']))
                {{ $source['edition']}}.
            @endif
        @endif

        @if (!empty($source['publication_place']))
            {{ $source['publication_place']}}:
        @endif

        {{ $source['publisher']}},
        {{ $source['publication_year']}},

        @if (!empty($source['doi']))
            <a 
                href="https;//doi.org/{{ $source['doi']}}"
                target="_blank"
                rel="noopener noreferrer"
                class="ml-1.5 text-[12.5px] text-kelabu-2 dark:text-kelabu-4 underline underline-offset-2">
                DOI
            </a>
        @elseif (!empty($source['url']))
            <a 
                href="{{$source['url']}}"
                target="_blank"
                rel="noopener noreferrer"
                class="ml-1.5 text-[12.5px] text-kelabu-2 dark:text-kelabu-4 underline underline-offset-2"
            >
                Tautan penerbit
            </a>
        @endif
    </p>
</article>