<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Builds the schema.org JSON-LD blocks used across public pages.
 * Empty values are dropped so crawlers never see null or "" fields.
 */
class Schema
{
    public static function organization(): string
    {
        $phone = preg_replace('/\D/', '', (string) setting('office_phone', '0896-8078-1999'));

        return self::script([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'RealEstateAgent',
                    '@id' => self::orgId(),
                    'name' => 'Agent Kita Property',
                    'alternateName' => ['KITA Property', 'AKP'],
                    'legalName' => 'PT. Cipta kreativitas persada',
                    'url' => url('/'),
                    'logo' => asset('images/akp-logo.png'),
                    'image' => asset('images/akp-logo.png'),
                    'description' => 'Platform properti untuk jual, beli, titip properti, project baru, dan simulasi KPR di kawasan Jabodetabek.',
                    'telephone' => $phone ? '+62' . ltrim(preg_replace('/^62/', '', $phone), '0') : null,
                    'email' => setting('contact_email', 'ciptakreativitaspersada@gmail.com'),
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => 'Jl. Raya amd babakan pocis no. 2, Rt. 003/001, Kel. Bakti Jaya, kec. Setu',
                        'addressLocality' => 'Tangerang Selatan',
                        'addressRegion' => 'Banten',
                        'addressCountry' => 'ID',
                    ],
                    'openingHours' => 'Mo-Su 08:00-20:00',
                    'areaServed' => ['Jakarta', 'Tangerang', 'Tangerang Selatan', 'Bekasi', 'Depok', 'Bogor'],
                    'sameAs' => array_values(array_filter(array_map(
                        fn ($key) => setting($key),
                        ['instagram_url', 'facebook_url', 'tiktok_url', 'youtube_url', 'twitter_url']
                    ))),
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => url('/') . '#website',
                    'url' => url('/'),
                    'name' => 'Agent Kita Property',
                    'inLanguage' => 'id-ID',
                    'publisher' => ['@id' => self::orgId()],
                ],
            ],
        ]);
    }

    public static function listing($listing): string
    {
        $typeName = Str::upper((string) optional($listing->propertyType)->name);
        $type = match ($typeName) {
            'RUMAH' => 'SingleFamilyResidence',
            'APARTEMEN' => 'Apartment',
            'KONTRAKAN' => 'House',
            default => 'Place',
        };
        $url = route('listings.show', $listing);

        $property = [
            '@type' => $type,
            'name' => $listing->title,
            'address' => self::address($listing->area, $listing->address),
            'additionalProperty' => array_values(array_filter([
                self::area('Luas Tanah', $listing->land_area),
                $type === 'Place' ? self::area('Luas Bangunan', $listing->building_area) : null,
            ])),
        ];
        if ($type !== 'Place') {
            $property['numberOfBedrooms'] = $listing->bedrooms ?: null;
            $property['numberOfBathroomsTotal'] = $listing->bathrooms ?: null;
            $property['floorSize'] = $listing->building_area
                ? ['@type' => 'QuantitativeValue', 'value' => (float) $listing->building_area, 'unitCode' => 'MTK']
                : null;
        }

        $images = collect([$listing->cover_image])
            ->merge($listing->images->pluck('path'))
            ->filter()->unique()
            ->map(fn ($path) => asset('storage/' . $path))
            ->values()->all();

        return self::script([
            '@context' => 'https://schema.org',
            '@type' => 'RealEstateListing',
            'name' => $listing->title,
            'url' => $url,
            'description' => self::clean($listing->description),
            'datePosted' => optional($listing->published_at ?? $listing->created_at)->toIso8601String(),
            'dateModified' => optional($listing->updated_at)->toIso8601String(),
            'image' => $images,
            'mainEntity' => $property,
            'offers' => $listing->price ? [
                '@type' => 'Offer',
                'price' => (int) $listing->price,
                'priceCurrency' => 'IDR',
                'availability' => 'https://schema.org/' . ($listing->status === 'active' ? 'InStock' : 'SoldOut'),
                'url' => $url,
                'seller' => ['@id' => self::orgId()],
            ] : null,
        ]);
    }

    public static function project($project): string
    {
        $url = route('projects.show', $project);
        $developer = optional($project->developer)->name;

        return self::script([
            '@context' => 'https://schema.org',
            '@type' => 'RealEstateListing',
            'name' => $project->name,
            'url' => $url,
            'description' => self::clean($project->description),
            'datePosted' => optional($project->published_at ?? $project->created_at)->toIso8601String(),
            'dateModified' => optional($project->updated_at)->toIso8601String(),
            'image' => $project->cover_image ? asset('storage/' . $project->cover_image) : null,
            'mainEntity' => [
                '@type' => 'Residence',
                'name' => $project->name,
                'address' => self::address($project->area),
            ],
            'offers' => $project->price_from ? [
                '@type' => 'AggregateOffer',
                'lowPrice' => (int) $project->price_from,
                'priceCurrency' => 'IDR',
                'url' => $url,
                'offeredBy' => $developer ? ['@type' => 'Organization', 'name' => $developer] : null,
            ] : null,
        ]);
    }

    /** ItemList for index pages; $route is the detail route name. */
    public static function itemList($items, string $route, string $nameField = 'title'): string
    {
        $offset = method_exists($items, 'firstItem') ? max(0, (int) $items->firstItem() - 1) : 0;
        $list = method_exists($items, 'items') ? collect($items->items()) : collect($items);

        if ($list->isEmpty()) {
            return '';
        }

        return self::script([
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'itemListElement' => $list->values()->map(fn ($item, $i) => [
                '@type' => 'ListItem',
                'position' => $offset + $i + 1,
                'name' => $item->{$nameField},
                'url' => route($route, $item),
            ])->all(),
        ]);
    }

    /** FAQPage; the same questions must be visible on the page. */
    public static function faq(array $faqs): string
    {
        return self::script([
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($faqs)->map(fn ($answer, $question) => [
                '@type' => 'Question',
                'name' => $question,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer],
            ])->values()->all(),
        ]);
    }

    private static function orgId(): string
    {
        return url('/') . '#organization';
    }

    private static function address($area, ?string $street = null): array
    {
        return [
            '@type' => 'PostalAddress',
            'streetAddress' => $street,
            'addressLocality' => optional($area)->name,
            'addressRegion' => optional($area)->city,
            'addressCountry' => 'ID',
        ];
    }

    private static function area(string $label, $value): ?array
    {
        return $value ? ['@type' => 'PropertyValue', 'name' => $label, 'value' => (float) $value, 'unitCode' => 'MTK'] : null;
    }

    private static function clean(?string $text): ?string
    {
        $text = (string) $text;
        for ($i = 0; $i < 3; $i++) {
            $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
        $text = preg_replace('/[\s\x{00A0}]+/u', ' ', str_replace('*', '', strip_tags(str_replace('<', ' <', $text))));

        return Str::limit(trim((string) $text), 500) ?: null;
    }

    private static function prune(array $data): array
    {
        $isList = array_is_list($data);
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = $value = self::prune($value);
            }
            if ($value === null || $value === '' || $value === []) {
                unset($data[$key]);
            }
        }

        return $isList ? array_values($data) : $data;
    }

    private static function script(array $data): string
    {
        // JSON_HEX_TAG keeps user-entered text from closing the script element.
        return '<script type="application/ld+json">'
            . json_encode(self::prune($data), JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
            . "</script>\n";
    }
}
