<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class UrlScraperService
{
    /**
     * Extracts readable text and metadata from a given news URL.
     * Uses a dedicated URL_API_KEY if configured, otherwise falls back to native DOM scraping.
     */
    public function extractContent(string $url): string
    {
        $apiKey = env('URL_API_KEY');

        if (!empty($apiKey)) {
            // Example configuration for an external Article Extractor API (e.g. Diffbot, ExtractorAPI)
            try {
                $response = Http::get('https://extractorapi.com/api/v1/extractor', [
                    'apikey' => $apiKey,
                    'url' => $url
                ]);
                
                if ($response->successful()) {
                    $data = $response->json();
                    return ($data['title'] ?? '') . "\n\n" . ($data['text'] ?? '');
                }
            } catch (\Exception $e) {
                Log::error("URL API Error: " . $e->getMessage());
            }
        }

        // Fallback: Native lightweight DOM Scraping
        return $this->nativeScrape($url);
    }

    private function nativeScrape(string $url): string
    {
        try {
            $html = Http::timeout(10)->get($url)->body();
            
            if (empty($html)) return "Failed to retrieve URL content.";

            // Suppress DOM parsing warnings for malformed HTML
            libxml_use_internal_errors(true);
            $dom = new \DOMDocument();
            $dom->loadHTML($html);
            libxml_clear_errors();

            $xpath = new \DOMXPath($dom);
            
            // Extract Title
            $titleNode = $xpath->query('//title')->item(0);
            $title = $titleNode ? $titleNode->nodeValue : 'No Title Found';

            // Extract all paragraph text (most news articles store content in <p> tags)
            $paragraphs = $xpath->query('//p');
            $content = [];
            foreach ($paragraphs as $p) {
                $text = trim($p->nodeValue);
                if (strlen($text) > 40) { // filter out short UI snippets
                    $content[] = $text;
                }
            }

            return "Title: " . $title . "\n\nContent:\n" . implode("\n\n", array_slice($content, 0, 15));

        } catch (\Exception $e) {
            Log::error('Native Scrape Error: ' . $e->getMessage());
            return "Failed to parse the URL content due to security blocks or invalid formatting.";
        }
    }
}
