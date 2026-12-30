@extends('layouts.main')
@section('title', 'Bibliografi')
@section('content')

<div class="bibliography-page bg-serumpun-bright dark:bg-serumpun-dark">
    <x-bibliography.hero :source-count="$sourceCount"/>
    <div class="lg:hidden">
        {{-- Navigasi alfabet mobile --}}
    </div>

    <main class="bib-paper-surface">

        <div class="max-w-[1380px] mx-auto
                    px-4 sm:px-6 lg:px-10
                    py-10 sm:py-14 lg:py-16">

            <div class="grid grid-cols-1
                        lg:grid-cols-[minmax(0,1fr)_316px]
                        xl:grid-cols-[minmax(0,1fr)_332px]
                        gap-10 lg:gap-12 xl:gap-16
                        items-start">

                {{-- DAFTAR PUSTAKA --}}
                <div class="min-w-0">
                    @forelse ($groupedSources as $letter => $sources)
                        <x-bibliography.source-group :letter="$letter" :sources="$sources"/>
                    @empty
                        <p>Belum ada sumber bibliografi.</p>
                    @endforelse
                </div>

                {{-- SIDEBAR --}}
                <x-bibliography.sidebar />

            </div>

        </div>

    </main>

    {{-- MODAL PEMILIHAN DAERAH --}}
    <x-bibliography.region-modal 
        :indonesia-regions="$indonesiaRegions"
        :malaysia-states="$malaysiaStates"
        :malaysia-federal-territories="$malaysiaFederalTerritories"
        :other-regions="$otherRegions"
    />

    {{-- NOTIFIKASI --}}
    <div id="bib-toast" role="status" aria-live="polite">
    </div>

</div>

@endsection