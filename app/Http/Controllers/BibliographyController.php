<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class BibliographyController extends Controller
{
    public function index(): View
    {
        $sources = [
            [
                'id' => 'SRC-0001',
                'sort_key' => 'Adelaar, K. Alexander',
                'source_type' => 'book_chapter',
                'authors' => 'Adelaar, K. Alexander',
                'title' => 'Structural Diversity in the Malayic Subgroup',
                'container_title' => 'The Austronesian Languages of Asia and Madagascar',
                'editors' => 'Alexander Adelaar and Nikolaus P. Himmelmann',
                'page_range' => '202–226',
                'publication_place' => 'London',
                'publisher' => 'Routledge',
                'publication_year' => 2005,
                'doi' => '10.4324/9780203821121',
                'url' => 'https://www.routledge.com/The-Austronesian-Languages-of-Asia-and-Madagascar/Adelaar-Himmelmann/p/book/9780415681537',
            ],
            [
                'id' => 'SRC-0002',
                'sort_key' => 'Al-Attas, Syed Muhammad Naquib',
                'source_type' => 'book',
                'authors' => 'Al-Attas, Syed Muhammad Naquib',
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
                'authors' => 'Andaya, Barbara Watson, and Leonard Y. Andaya',
                'title' => 'A History of Malaysia',
                'edition' => '3rd ed.',
                'publication_place' => 'London',
                'publisher' => 'Palgrave Macmillan',
                'publication_year' => 2017,
                'url' => 'https://link.springer.com/book/10.1007/978-1-349-94997-7',
            ],
        ];

        $groupedSources = collect($sources)
            -> sortBy('sort_key', SORT_NATURAL | SORT_FLAG_CASE)
            -> groupBy(
                fn (array $source) => mb_strtoupper(
                    mb_substr($source['sort_key'], 0, 1)
                ) 
            );

        $sourceCount = count($sources);

        return view('pages.bibliography', compact(
            'groupedSources',
            'sourceCount',
        ));
    }
}