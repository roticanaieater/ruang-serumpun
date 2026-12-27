<?php

namespace App\Services\Bibliography;

use Illuminate\Support\HtmlString;
use InvalidArgumentException;

class ChicagoNotesBibliographyFormatter
{
    /**
     * Mengubah metadata sumber menjadi sitasi Chicago NB.
     */
    public function format(array $source): HtmlString
    {
        $type = $source['source_type'] ?? '';
        $supportedTypes = [
            'book',
            'book_chapter',
            'journal_article',
            'archive',
        ];

        if (! in_array($type, $supportedTypes, true)) {
            throw new InvalidArgumentException("Jenis sumber '{$type}' belum didukung formatter.");
        }

        $parts = [];

        $title = $this->formatFullTitle($source);

        $authors = $this->formatPersonList(
            $source['contributors'] ?? [],
            true
        );

        switch ($$type) {
            case 'journal_article':
                $parts[] = '“'
                    . $this->ensurePeriod($title)
                    . '”';

                $journalMeta = '<em>'
                    . $this->required($source, 'container_title')
                    . '</em>';

                if (! empty($source['volume'])) {
                    $journalMeta .= ' '
                        . $this->escape($source['volume']);
                }
                if (! empty($source['issue'])) {
                    $journalMeta .= ' '
                        . $this->escape($source['issue']);
                }
                if (! empty($source['publication_year'])) {
                    $journalMeta .= ' '
                        . $this->escape($source['publication_year']);
                }
                if (! empty($source['page_range'])) {
                    $journalMeta .= ' '
                        . $this->escape($source['page_range']);
                }

                $parts[] = $this->ensurePeriod($journalMeta);

                break;

            case 'book_chapter':
                $parts[] = '“'
                    . $this->ensurePeriod($title)
                    . '”';

                $container = 'In <em>'
                    . $this->required($source, 'container_title')
                    . '<em>';

                if (! empty($source['editors'])) {
                    $editors = $this->formatPersonList(
                        $source['editors'],
                        false
                    );

                    if ($editors !== '') {
                        $container .= ', edited by ' . $editors;
                    }
                }

                $parts[] = $this->ensurePeriod($container);

                $publication = $this->formatPublication($source);

                if ($publication !== '') {
                    $parts[] = $this->ensurePeriod($publication);
                }

                break;

            case 'archive':
                $parts[] = '<em>'
                    . $this->formatPersonList(
                        $source['editors'],
                        false
                    );

                if (! empty($source['editors'])) {
                    $editors = $this->formatPersonList(
                        $source['editors'],
                        false
                    );

                    if ($editors !== '') {
                        $parts[] = $this->ensurePeriod(
                            'Edited by ' . $editors
                        );
                    }
                }

                $archiveMeta = array_filter([
                    $source['archive_code'] ?? null,
                    $source['publisher'] ?? null,
                    $source['publication_year'] ?? null,
                ]);

                if (! empty($archiveMeta)) {
                    $parts[] = $this->ensurePeriod(
                        $this->escape(implode(', ', $archiveMeta))
                    );
                }

                break;

            case 'book':
                $parts[] = '<em>'
                    . $this->ensurePeriod($title)
                    . '</em>';

                if (! empty($source['edition'])) {
                    $parts[] = $this->ensurePeriod(
                        $this->escape($source['edition'])
                    );
                }

                if (! empty($source['editors'])) {
                    $editors = $this->formatPersonList(
                        $source['editors'],
                        false
                    );

                    if ($editors !== '') {
                        $parts[] = $this->ensurePeriod(
                            'Edited by ' . $editors
                        );
                    }
                }

                if (! empty($source['translators'])) {
                    $translators = $this->formatPersonList(
                        $source['translators'],
                        false
                    );

                    if ($translators !== '') {
                        $parts[] =  $this->ensurePeriod(
                            'Translated by ' . $translators
                        );
                    }
                }

                $publication = $this->formatPublication($source);

                if ($publication !== '') {
                    $parts[] = $this->ensurePeriod($publication);
                }

                break;
        }

        return new HtmlString(
            implode(' ', array_filter($parts))
        );
    }

    /**
     * Menggabungkan judul dan subjudul.
     */
    private function formatFullTitle(array $source): string
    {
        $title = $this->required($source, 'title');

        if (! empty($source['subtitle'])) {
            $title .= ': ' . $this->escape($source['subtitle']);
        }

        return $title;
    }


    /**
     * Mengatur urutan nama penulis, editor, dan penerjemah.
     */
    private function formatPersonList(
        array $people,
        bool $invertFirst
    ): string {
        $people = array_values(
            array_filter($people, 'is_array')
        );

        if (empty($people)) {
            return '';
        }

        // Chicago edisi ke-18:
        // maksimal enam nama; jika lebih, tiga nama pertama + et al.
        $useEtAl = count($people) > 6;

        if ($useEtAl) {
            $people = array_slice($people, 0, 3);
        }

        $names = [];

        foreach ($people as $index => $person) {

            // Nama tunggal Nusantara dapat ditulis langsung.
            if (! empty($person['display_name'])) {
                $names[] = $this->escape(
                    $person['display_name']
                );

                continue;
            }

            $given = trim($person['given'] ?? '');
            $family = trim($person['family'] ?? '');

            if ($invertFirst && $index === 0 && $family !== '') {
                $name = $family;

                if ($given !== '') {
                    $name .= ', ' . $given;
                }
            } else {
                $name = trim($given . ' ' . $family);
            }

            if ($name !== '') {
                $names[] = $this->escape($name);
            }
        }

        if (empty($names)) {
            return '';
        }

        if ($useEtAl) {
            return implode(', ', $names) . ', et al.';
        }

        if (count($names) === 1) {
            return $names[0];
        }

        if (count($names) === 2) {
            $separator = $invertFirst ? ', and ' : ' and ';

            return $names[0] . $separator . $names[1];
        }

        $lastName = array_pop($names);

        return implode(', ', $names) . ', and ' . $lastName;
    }


    /**
     * Informasi penerbit dan tahun.
     */
    private function formatPublication(array $source): string
    {
        $publication = array_filter([
            $source['publisher'] ?? null,
            $source['publication_year'] ?? null,
        ]);

        return $this->escape(
            implode(', ', $publication)
        );
    }


    /**
     * Menambahkan titik jika belum ada tanda baca penutup.
     */
    private function ensurePeriod(string $text): string
    {
        $text = trim($text);

        if ($text === '') {
            return '';
        }

        if (preg_match('/[.?!…]$/u', $text)) {
            return $text;
        }

        return $text . '.';
    }


    /**
     * Memastikan data metadata tidak menjadi HTML mentah.
     */
    private function escape(mixed $value): string
    {
        return e((string) $value);
    }


    /**
     * Memastikan metadata wajib tersedia.
     */
    private function required(array $source, string $field): string
    {
        $value = trim((string) ($source[$field] ?? ''));

        if ($value === '') {
            throw new InvalidArgumentException(
                "Metadata '{$field}' wajib diisi."
            );
        }

        return $this->escape($value);
    }
}
