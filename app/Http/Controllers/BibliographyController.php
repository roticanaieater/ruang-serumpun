<?php

namespace App\Http\Controllers;

use App\Models\Region;
use Illuminate\Contracts\View\View;
use App\Services\Bibliography\ChicagoNotesBibliographyFormatter;

class BibliographyController extends Controller
{
    public function index(ChicagoNotesBibliographyFormatter $formatter): View
    {
        $sources = [
            [
                'id' => 'SRC-0001',
                'sort_key' => 'Adelaar, K. Alexander',
                'source_type' => 'book_chapter',

                'contributors' => [
                    [
                        'given' => 'K. Alexander',
                        'family' => 'Adelaar',
                        'role' => 'author',
                    ],
                ],

                'title' => 'Structural Diversity in the Malayic Subgroup',
                'container_title' => 'The Austronesian Languages of Asia and Madagascar',

                'editors' => [
                    ['given' => 'Alexander', 'family' => 'Adelaar'],
                    ['given' => 'Nikolaus P.', 'family' => 'Himmelmann'],
                ],

                'page_range' => '202–226',
                'publisher' => 'Routledge',
                'publication_place' => 'London',
                'publication_year' => 2005,
                'doi' => '10.4324/9780203821121',
                'url' => 'https://www.routledge.com/The-Austronesian-Languages-of-Asia-and-Madagascar/Adelaar-Himmelmann/p/book/9780415681537',
            ],

            [
                'id' => 'SRC-0002',
                'sort_key' => 'Al-Attas, Syed Muhammad Naquib',
                'source_type' => 'book',

                'contributors' => [
                    [
                        'given' => 'Syed Muhammad Naquib',
                        'family' => 'Al-Attas',
                        'role' => 'author',
                    ],
                ],

                'title' => 'Islam dalam Sejarah dan Kebudayaan Melayu',
                'publication_place' => 'Bangi',
                'publisher' => 'Penerbit Universiti Kebangsaan Malaysia',
                'publication_year' => 1972,
                'url' => 'https://www.worldcat.org/search?q=Islam+dalam+Sejarah+dan+Kebudayaan+Melayu+Al-Attas',
            ],

            [
                'id' => 'SRC-0003',
                'sort_key' => 'Andaya, Barbara Watson',
                'source_type' => 'book',

                'contributors' => [
                    [
                        'given' => 'Barbara Watson',
                        'family' => 'Andaya',
                        'role' => 'author',
                    ],
                    [
                        'given' => 'Leonard Y.',
                        'family' => 'Andaya',
                        'role' => 'author',
                    ],
                ],

                'title' => 'A History of Malaysia',
                'edition' => '3rd ed.',
                'publication_place' => 'London',
                'publisher' => 'Palgrave Macmillan',
                'publication_year' => 2017,
                'url' => 'https://link.springer.com/book/10.1007/978-1-349-94997-7',
            ],

            [
                'id' => 'SRC-0004',
                'sort_key' => 'Andaya, Leonard Y. 1981',
                'source_type' => 'book',

                'contributors' => [
                    [
                        'given' => 'Leonard Y.',
                        'family' => 'Andaya',
                        'role' => 'author',
                    ],
                ],

                'title' => 'The Heritage of Arung Palakka',
                'subtitle' => 'A History of South Sulawesi (Celebes) in the Seventeenth Century',
                'publication_place' => 'The Hague',
                'publisher' => 'Martinus Nijhoff',
                'publication_year' => 1981,
                'doi' => '10.1163/9789004287228',
                'url' => 'https://brill.com/display/title/23332',
            ],

            // Contoh tambahan: artikel jurnal dari prototipe.
            [
                'id' => 'SRC-0010',
                'sort_key' => 'Borschberg, Peter',
                'source_type' => 'journal_article',

                'contributors' => [
                    [
                        'given' => 'Peter',
                        'family' => 'Borschberg',
                        'role' => 'author',
                    ],
                ],

                'title' => 'Ethnicity, Language and Culture in Melaka after the Transition from Portuguese to Dutch Rule',
                'container_title' => 'Journal of the Malaysian Branch of the Royal Asiatic Society',
                'volume' => '83',
                'issue' => '2',
                'page_range' => '93–117',
                'publication_year' => 2010,
                'doi' => '10.1353/ras.2010.0005',
                'url' => 'https://www.jstor.org/stable/41493782',
            ],

            // Contoh tambahan: arsip dari prototipe.
            [
                'id' => 'SRC-0021',
                'sort_key' => 'Hikayat Banjar',
                'source_type' => 'archive',

                'title' => 'Hikayat Banjar: A Study in Malay Historiography',

                'editors' => [
                    ['given' => 'J. J.', 'family' => 'Ras'],
                ],

                'publisher' => 'Martinus Nijhoff / KITLV',
                'publication_year' => 1968,
                'archive_code' => 'Bibliotheca Indonesica No. 1',
                'url' => 'https://brill.com/display/title/23390',
            ],
        ];

        $source = collect($sources)
            ->map(function (array $source) use ($formatter) {
                $source['formatted_citation'] = $formatter->format($source);
                return $source;
            })
            ->sortBy('sort_key', SORT_NATURAL | SORT_FLAG_CASE);

        $groupedSources = $source->groupBy(
                fn(array $source) => mb_strtoupper(
                    mb_substr($source['sort_key'], 0, 1)
                )
            );

        // fetching all the active and selectable regions
        $regionGroups = Region::query()
            ->where('is_active', true)
            ->where('is_selectable', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->groupBy('region_group');

        $indonesiaRegions = $regionGroups->get('indonesia', collect());

        $malaysiaRegions = $regionGroups->get('malaysia', collect());

        $malaysiaStates = $malaysiaRegions
            ->where('region_type', 'province')
            ->values();

        $malaysiaFederalTerritories  = $malaysiaRegions
            ->where('region_type', 'federal_territory')
            ->values();

        $otherRegions = $regionGroups->get('lainnya', collect());

        $sourceCount = count($sources);

        return view('pages.bibliography', compact(
            'groupedSources',
            'sourceCount',
            'indonesiaRegions',
            'malaysiaStates',
            'malaysiaFederalTerritories',
            'otherRegions',
        ));
    }
}
