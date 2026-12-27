@props(['source'])

@php
    $doi = $source['doi'] ?? null;

    $sourceUrl = $doi
        ? 'https://doi.org/' . str_replace('%2F', '/', rawurlencode($doi))
        : ($source['url'] ?? null);

    $isValidSourceUrl = is_string($sourceUrl)
        && preg_match('/^https?:\/\//i', $sourceUrl);
@endphp

<article class="bib-entry" data-entry-id="{{ $source['id'] }}">
    <p class="chicago-hanging text-[14.5px] sm:text-[15.5px] leading-[1.72] text-serumpun-dark dark:text-[#e8edf2]">

        {{ $source['formatted_citation']}},

        @if ($isValidSourceUrl)
            <a
                href="{{ $sourceUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                title="Buka sumber asli: {{ $sourceUrl }}"
                class="ml-1.5 inline-flex indent-0 text-[12.5px] text-kelabu-2 dark:text-kelabu-4 hover:text-kuning-2 dark:hover:text-serumpun-yellow underline underline-offset-2 break-all transition-colors"
            >
                {{ $doi ? $sourceUrl : 'Tautan sumber' }}
            </a>
        @endif
    </p>
</article>