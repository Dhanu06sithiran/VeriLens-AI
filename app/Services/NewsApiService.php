<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class NewsApiService
{
    /**
     * How long a fetched page of news stays cached before we're willing to
     * call the News API again for that exact category/region/page. This is
     * the main defence against exhausting API request limits: no matter how
     * many visitors load the portal, the real API is only hit once per
     * category per this window.
     */
    private const CACHE_MINUTES = 20;

    /**
     * The six category buttons shown on the Live News Portal. Each maps to
     * the underlying NewsAPI "category" value and the "region" needed to
     * fetch it correctly. Kept in one place so every controller/view stays
     * in sync with what NewsApiService actually knows how to fetch.
     */
    public function categories(): array
    {
        return [
            'srilanka'  => ['label' => 'Sri Lanka', 'icon' => '🇱🇰', 'apiCategory' => 'general',  'region' => 'srilanka'],
            'india'     => ['label' => 'India',     'icon' => '🇮🇳', 'apiCategory' => 'general',  'region' => 'india'],
            'sports'    => ['label' => 'Sports',    'icon' => '⚽', 'apiCategory' => 'sports',   'region' => 'international'],
            'world'     => ['label' => 'World',     'icon' => '🌍', 'apiCategory' => 'world',    'region' => 'international'],
            'business'  => ['label' => 'Business',  'icon' => '💼', 'apiCategory' => 'business', 'region' => 'international'],
            'corporate' => ['label' => 'Corporate', 'icon' => '🏢', 'apiCategory' => 'corporate','region' => 'international'],
        ];
    }

    /**
     * Resolve a category button key (e.g. "sports") to its apiCategory/region
     * pair, falling back to Sri Lanka if an unknown key is passed in.
     */
    public function resolveCategory(?string $key): array
    {
        $categories = $this->categories();
        $key = $key && isset($categories[$key]) ? $key : 'srilanka';

        return array_merge(['key' => $key], $categories[$key]);
    }

    public function getTrendingNews(string $category = 'general', int $page = 1, string $region = 'international')
    {
        $cacheKey = "news:{$region}:{$category}:{$page}";

        // Cache::remember means the real News API is only ever called once
        // per category/region/page within the cache window — every other
        // request (from any user) during that window is served for free.
        return Cache::remember($cacheKey, now()->addMinutes(self::CACHE_MINUTES), function () use ($category, $page, $region) {
            return $this->fetchFromApi($category, $page, $region);
        });
    }

    private function fetchFromApi(string $category, int $page, string $region)
    {
        $apiKey = config('services.newsapi.key');

        if (empty($apiKey)) {
            return $this->getMockTrendingNews($category, $page, $region);
        }

        try {
            $endpoint = 'https://newsapi.org/v2/top-headlines';
            $params = [
                'pageSize' => 12,
                'page' => $page,
                'apiKey' => $apiKey,
            ];

            // These two tab categories don't map to real NewsAPI "category" values —
            // they need the /v2/everything endpoint with different search logic
            // so they show genuinely different content instead of falling back to "general".
            $needsEverything = in_array($category, ['latest', 'world']);

            if ($region === 'srilanka' || $region === 'india') {
                // Sri Lanka AND India both use /everything — top-headlines only reliably
                // supports country=us on the free/Developer NewsAPI plan (country=lk and
                // country=in return empty/blocked results), so we search by topic instead.
                $endpoint = 'https://newsapi.org/v2/everything';
                $place = $region === 'india' ? 'India' : 'Sri Lanka';
                $topic = match ($category) {
                    'latest', 'world', 'general' => $place,
                    'corporate' => $place . ' technology business',
                    default => $place . ' ' . $category,
                };
                $params['q'] = $topic;
                $params['sortBy'] = $category === 'latest' ? 'publishedAt' : 'relevancy';
                $params['language'] = 'en';

            } elseif ($needsEverything) {
                // Latest / World tabs — broader, time-sorted search (region is already
                // handled above for srilanka/india; this branch only runs for the
                // default "international" region).
                $endpoint = 'https://newsapi.org/v2/everything';
                $params['q'] = match ($category) {
                    'latest' => 'world OR breaking OR news',
                    default => 'world',
                };
                $params['sortBy'] = $category === 'latest' ? 'publishedAt' : 'relevancy';
                $params['language'] = 'en';

            } else {
                // Global / international — real NewsAPI top-headlines categories
                $params['country'] = 'us';
                $params['category'] = $category === 'corporate' ? 'technology' : $category;
            }

            $response = Http::get($endpoint, $params);

            if ($response->successful()) {
                $articles = collect($response->json()['articles'] ?? []);
                if ($articles->isNotEmpty()) {
                    return $articles;
                }
            } else {
                Log::warning('NewsAPI non-200 response', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            }
        } catch (\Exception $e) {
            Log::error('NewsAPI Error: ' . $e->getMessage());
        }

        // Fall back to mock news (labelled clearly) instead of an empty page
        return $this->getMockTrendingNews($category, $page, $region);
    }

    private function getMockTrendingNews($category, $page, $region)
    {
        $mockNews = [];
        $start = ($page - 1) * 12 + 1;
        $end = $start + 11;

        for ($i = $start; $i <= $end; $i++) {
            $mockNews[] = [
                'title' => "Mock {$region} Headline $i — " . ucfirst($category),
                'description' => "This is a mock description for '{$category}' category ({$region} region). Configure a valid NEWSAPI_KEY in .env to see real news.",
                'source' => ['name' => 'Mock News Network'],
                'url' => "https://example.com/news/{$category}/$i",
                'urlToImage' => null,
                'publishedAt' => now()->subHours(rand(1, 48))->toIso8601String(),
            ];
        }

        return collect($mockNews);
    }
}