<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class TranslationService
{
    /**
     * Translate a single string of text using the MyMemory API.
     * Results are cached for 30 days to avoid re-hitting the API
     * for the same text/language pair (MyMemory free tier has a
     * daily word limit, so caching is important).
     */
    public function translate(string $text, string $targetLang): string
    {
        if (empty(trim($text)) || $targetLang === 'en') {
            return $text;
        }

        $cacheKey = 'translate_' . $targetLang . '_' . md5($text);

        return Cache::remember($cacheKey, now()->addDays(30), function () use ($text, $targetLang) {
            try {
                // MyMemory has a ~500 character limit per request on the free tier.
                $chunk = mb_substr($text, 0, 490);

                $response = Http::timeout(8)->get('https://api.mymemory.translated.net/get', [
                    'q' => $chunk,
                    'langpair' => 'en|' . $targetLang,
                ]);

                if ($response->successful()) {
                    $translated = $response->json()['responseData']['translatedText'] ?? null;
                    if (!empty($translated)) {
                        return $translated;
                    }
                }

                Log::warning('MyMemory translation failed, returning original text', [
                    'lang' => $targetLang,
                    'status' => $response->status(),
                ]);
            } catch (\Exception $e) {
                Log::error('Translation Error: ' . $e->getMessage());
            }

            // Fall back to original text if translation fails for any reason.
            return $text;
        });
    }

    /**
     * Translate a collection/array of news articles (title + description)
     * into the target language. Returns the same structure with
     * translated fields, leaving everything else untouched.
     */
    public function translateArticles($articles, string $targetLang)
    {
        if ($targetLang === 'en') {
            return $articles;
        }

        return collect($articles)->map(function ($article) use ($targetLang) {
            $article['title'] = $this->translate($article['title'] ?? '', $targetLang);
            $article['description'] = $this->translate($article['description'] ?? '', $targetLang);
            return $article;
        });
    }
}