<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Article;
use App\Models\Listing;
use App\Models\Project;
use App\Models\PropertyType;
use Illuminate\Http\Response;

/**
 * Generates sitemap.xml dynamically so newly published listings, projects, and
 * articles are discoverable by search engines without a manual rebuild.
 * The result is cached briefly to keep crawler traffic cheap.
 */
class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [];

        // Static pages, ordered by importance.
        // Real last-modified dates: listing/project/article hubs change when
        // their newest item changes; static pages change when their view file
        // is edited. A constant "now" teaches crawlers to ignore lastmod.
        $latest = fn ($query) => optional($query->max('updated_at'), fn ($d) => \Illuminate\Support\Carbon::parse($d));
        $viewTime = fn (string $view) => \Illuminate\Support\Carbon::createFromTimestamp(@filemtime(resource_path("views/{$view}.blade.php")) ?: time())->setTimezone(config('app.timezone'));
        $lastListing = $latest(Listing::active());
        $lastProject = $latest(Project::published());
        $lastArticle = $latest(Article::published());
        $newest = collect([$lastListing, $lastProject, $lastArticle, $viewTime('home')])->filter()->max();

        $staticPages = [
            ['loc' => route('home'), 'priority' => '1.0', 'freq' => 'daily', 'mod' => $newest],
            ['loc' => route('listings.index'), 'priority' => '0.9', 'freq' => 'daily', 'mod' => $lastListing ?? $viewTime('listings/index')],
            ['loc' => route('projects.index'), 'priority' => '0.9', 'freq' => 'weekly', 'mod' => $lastProject ?? $viewTime('projects/index')],
            ['loc' => route('titip-properti.create'), 'priority' => '0.8', 'freq' => 'monthly', 'mod' => $viewTime('titip-properti/create')],
            ['loc' => route('kpr.index'), 'priority' => '0.8', 'freq' => 'monthly', 'mod' => $viewTime('kpr/index')],
            ['loc' => route('articles.index'), 'priority' => '0.7', 'freq' => 'weekly', 'mod' => $lastArticle ?? $viewTime('articles/index')],
            ['loc' => route('about.index'), 'priority' => '0.5', 'freq' => 'yearly', 'mod' => $viewTime('about/index')],
        ];

        foreach ($staticPages as $page) {
            $urls[] = [
                'loc' => $page['loc'],
                'lastmod' => $page['mod']->toAtomString(),
                'changefreq' => $page['freq'],
                'priority' => $page['priority'],
            ];
        }

        Listing::active()->select('slug', 'updated_at')->latest('updated_at')->chunk(500, function ($listings) use (&$urls) {
            foreach ($listings as $listing) {
                $urls[] = [
                    'loc' => route('listings.show', $listing->slug),
                    'lastmod' => $listing->updated_at->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }
        });

        Project::published()->select('slug', 'updated_at')->latest('updated_at')->chunk(500, function ($projects) use (&$urls) {
            foreach ($projects as $project) {
                $urls[] = [
                    'loc' => route('projects.show', $project->slug),
                    'lastmod' => $project->updated_at->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.7',
                ];
            }
        });

        Article::published()->select('slug', 'updated_at')->latest('updated_at')->chunk(500, function ($articles) use (&$urls) {
            foreach ($articles as $article) {
                $urls[] = [
                    'loc' => route('articles.show', $article->slug),
                    'lastmod' => $article->updated_at->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.6',
                ];
            }
        });

        // SEO landing pages per area, and per area+type combo (only where at
        // least one active listing exists — an empty landing page has no
        // value to rank and would just dilute crawl budget).
        $propertyTypes = PropertyType::all();
        Area::whereHas('listings', fn ($q) => $q->active())->chunk(200, function ($areas) use (&$urls, $propertyTypes) {
            foreach ($areas as $area) {
                $areaMod = $area->listings()->active()->max('updated_at');
                $urls[] = [
                    'loc' => route('area-landing.show', $area->slug),
                    'lastmod' => \Illuminate\Support\Carbon::parse($areaMod)->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.7',
                ];
                foreach ($propertyTypes as $type) {
                    $typeMod = $area->listings()->active()->where('property_type_id', $type->id)->max('updated_at');
                    if ($typeMod) {
                        $urls[] = [
                            'loc' => route('area-landing.show-type', [$area->slug, $type->slug]),
                            'lastmod' => \Illuminate\Support\Carbon::parse($typeMod)->toAtomString(),
                            'changefreq' => 'weekly',
                            'priority' => '0.6',
                        ];
                    }
                }
            }
        });

        return response()
            ->view('sitemap.index', compact('urls'))
            ->header('Content-Type', 'application/xml');
    }
}
