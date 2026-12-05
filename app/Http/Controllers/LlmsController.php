<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Listing;
use App\Models\Project;
use Illuminate\Http\Response;

/**
 * /llms.txt: a plain-text (Markdown) summary of the site for AI assistants.
 * Generated from the database so new listings appear automatically.
 */
class LlmsController extends Controller
{
    public function index(): Response
    {
        $phone = setting('office_phone', '0896-8078-1999');
        $email = setting('contact_email', 'ciptakreativitaspersada@gmail.com');
        $one = fn ($v) => trim(preg_replace('/[\s\[\]]+/u', ' ', (string) $v));

        $out = [
            '# Agent Kita Property (KITA Property)',
            '',
            '> Agen dan platform properti di Jabodetabek: jual, beli, titip properti, project baru, dan simulasi KPR. Dikelola oleh PT. Cipta kreativitas persada, berdiri sejak 2022.',
            '',
            '## Informasi perusahaan',
            '',
            '- Nama legal: PT. Cipta kreativitas persada',
            '- Alamat kantor: Jl. Raya amd babakan pocis no. 2, Rt. 003/001, Kel. Bakti Jaya, Kec. Setu, Tangerang Selatan, Banten',
            "- Telepon / WhatsApp: {$phone}",
            "- Email: {$email}",
            '- Jam operasional: Senin - Minggu, 08.00 - 20.00 WIB',
            '- Area layanan: Jakarta, Tangerang, Tangerang Selatan, Bekasi, Depok, Bogor',
            '',
            '## Halaman utama',
            '',
            '- [Listing properti](' . route('listings.index') . '): properti yang sedang dijual',
            '- [Project baru](' . route('projects.index') . '): perumahan dan project dari developer',
            '- [Titip properti](' . route('titip-properti.create') . '): titip jual properti milik sendiri',
            '- [Kalkulator KPR](' . route('kpr.index') . '): simulasi cicilan, syarat pengajuan, bank rekanan',
            '- [Artikel](' . route('articles.index') . ')',
            '- [Tentang kami](' . route('about.index') . ')',
        ];

        $listings = Listing::active()->with('area')->latest('updated_at')->limit(100)->get();
        if ($listings->isNotEmpty()) {
            array_push($out, '', '## Listing aktif', '');
            foreach ($listings as $l) {
                $facts = array_filter([
                    optional($l->area)->name ? $l->area->name . ', ' . $l->area->city : null,
                    $l->price ? $l->formatted_price : null,
                    $l->land_area ? "LT {$l->land_area} m2" : null,
                    $l->building_area ? "LB {$l->building_area} m2" : null,
                    $l->bedrooms ? "{$l->bedrooms} kamar tidur" : null,
                    $l->bathrooms ? "{$l->bathrooms} kamar mandi" : null,
                ]);
                $out[] = '- [' . $one($l->title) . '](' . route('listings.show', $l) . '): ' . implode('; ', $facts);
            }
        }

        $projects = Project::published()->with(['area', 'developer'])->latest('updated_at')->limit(100)->get();
        if ($projects->isNotEmpty()) {
            array_push($out, '', '## Project', '');
            foreach ($projects as $p) {
                $facts = array_filter([
                    optional($p->area)->name ? $p->area->name . ', ' . $p->area->city : null,
                    optional($p->developer)->name ? 'developer ' . $p->developer->name : null,
                    $p->price_from ? 'harga mulai ' . $p->formatted_price_from : null,
                ]);
                $out[] = '- [' . $one($p->name) . '](' . route('projects.show', $p) . '): ' . implode('; ', $facts);
            }
        }

        $articles = Article::published()->latest('published_at')->limit(50)->get();
        if ($articles->isNotEmpty()) {
            array_push($out, '', '## Artikel', '');
            foreach ($articles as $a) {
                $out[] = '- [' . $one($a->title) . '](' . route('articles.show', $a) . ')';
            }
        }

        return response(implode("\n", $out) . "\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
