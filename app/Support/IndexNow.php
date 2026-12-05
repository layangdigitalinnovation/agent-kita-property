<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Tells IndexNow engines (Bing, Yahoo via Bing, Yandex, Seznam, Naver) that
 * pages changed. Failures are only logged: saving content must never break.
 */
class IndexNow
{
    /** Public by design; must match public/{KEY}.txt. */
    private const KEY = '6e2658ef84a7154c8783c46eb247c6b6';

    public static function submit(array $urls): void
    {
        $urls = array_values(array_unique(array_filter($urls)));
        if (! $urls || ! app()->environment('production')) {
            return;
        }

        try {
            $base = rtrim((string) config('app.url'), '/');
            $response = Http::timeout(8)->post('https://api.indexnow.org/indexnow', [
                'host' => parse_url($base, PHP_URL_HOST),
                'key' => self::KEY,
                'keyLocation' => $base . '/' . self::KEY . '.txt',
                'urlList' => $urls,
            ]);
            if ($response->failed()) {
                Log::warning('IndexNow rejected', ['status' => $response->status(), 'urls' => $urls]);
            }
        } catch (\Throwable $e) {
            Log::warning('IndexNow failed: ' . $e->getMessage(), ['urls' => $urls]);
        }
    }
}
