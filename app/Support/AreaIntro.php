<?php

namespace App\Support;

use App\Models\Listing;
use App\Models\Project;
use Illuminate\Support\Str;

/** Intro sentence for area landing pages, built only from current database figures. */
class AreaIntro
{
    public static function text($area, $type = null): string
    {
        $place = Str::title(Str::lower(trim($area->name . ($area->city ? ', ' . $area->city : ''))));
        $what = $type ? Str::lower($type->name) : 'rumah';

        $filter = fn ($query) => $query->where('area_id', $area->id)
            ->when($type, fn ($q) => $q->where('property_type_id', $type->id));

        $listings = $filter(Listing::active())->get(['price', 'land_area']);
        $projects = $filter(Project::published())->count();

        $facts = [];
        if ($listings->isNotEmpty()) {
            $rupiah = fn ($v) => 'Rp ' . number_format($v, 0, ',', '.');
            $range = function ($values, $format) {
                $min = $values->min();
                $max = $values->max();

                return $min == $max ? $format($min) : $format($min) . ' sampai ' . $format($max);
            };
            $text = $listings->count() . ' listing';
            $prices = $listings->pluck('price')->filter();
            if ($prices->isNotEmpty()) {
                $text .= ($prices->min() == $prices->max() ? ' seharga ' : ' dengan harga ') . $range($prices, $rupiah);
            }
            $lands = $listings->pluck('land_area')->filter();
            if ($lands->isNotEmpty()) {
                $text .= ' dan luas tanah ' . $range($lands, fn ($v) => (float) $v . ' m²');
            }
            $facts[] = $text;
        }
        if ($projects) {
            $facts[] = $projects . ' project perumahan';
        }

        $intro = "Temukan {$what} dijual di {$place}. ";
        $intro .= $facts
            ? 'Saat ini tersedia ' . implode(', serta ', $facts) . '. '
            : 'Saat ini belum ada listing yang tayang. ';

        return $intro . 'Tim Agent Kita Property siap membantu jadwal survei dan konsultasi KPR.';
    }
}
