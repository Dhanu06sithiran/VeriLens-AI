<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AiAnalysisService;
use App\Services\OcrService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AnalysisController extends Controller
{
    protected $aiService;
    protected $ocrService;
    protected $urlScraper;

    public function __construct(AiAnalysisService $aiService, OcrService $ocrService, \App\Services\UrlScraperService $urlScraper)
    {
        $this->aiService = $aiService;
        $this->ocrService = $ocrService;
        $this->urlScraper = $urlScraper;
    }

    public function showAnalyzeForm()
    {
        return view('user.analyze');
    }

    public function analyzeUrl(Request $request)
    {
        $request->validate(['url' => 'required|url']);

        $startTime = microtime(true);
        // Scrape real content using modular UrlScraperService
        $scrapedText = $this->urlScraper->extractContent($request->url);

        $result = $this->aiService->analyze($scrapedText);
        $timeTaken = round((microtime(true) - $startTime) * 1000);

        return $this->saveAndRespond($request->url, 'url', $result, $timeTaken);
    }

    public function analyzeText(Request $request)
    {
        $request->validate(['text' => 'required|string|min:10']);

        $startTime = microtime(true);
        $result = $this->aiService->analyze($request->text);
        $timeTaken = round((microtime(true) - $startTime) * 1000);

        return $this->saveAndRespond(substr($request->text, 0, 200), 'text', $result, $timeTaken);
    }

    public function analyzeImage(Request $request)
    {
        $request->validate(['image' => 'required|image|mimes:jpeg,png,jpg|max:2048']);

        $startTime = microtime(true);
        $path = $request->file('image')->store('uploads', 'public');   // 👈 disk explicitly 'public'
        $fullImagePath = storage_path('app/public/' . $path);          // 👈 matching path

        $extractedText = $this->ocrService->extractText($fullImagePath);

        $result = $this->aiService->analyze($extractedText);
        $timeTaken = round((microtime(true) - $startTime) * 1000);

        $displayContent = !empty(trim($extractedText))
            ? $extractedText
            : 'Image: ' . basename($path) . ' (No text could be extracted)';

        return $this->saveAndRespond($displayContent, 'image', $result, $timeTaken);
    }

    private function saveAndRespond($content, $type, $result, $timeMs)
    {
        $id = DB::table('news_analyses')->insertGetId([
            'user_id' => Auth::id(),
            'input_type' => $type,
            'input_content' => $content,
            'result_status' => $result['result_status'],
            'is_news' => $result['is_news'] ?? true,
            'real_percentage' => $result['real_percentage'],
            'fake_percentage' => $result['fake_percentage'],
            'confidence_level' => $result['confidence_level'],
            'accuracy_level' => $result['accuracy_level'],
            'ai_explanation' => $result['ai_explanation'],
            'detected_keywords' => $result['detected_keywords'],
            'analysis_time_ms' => $timeMs,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return response()->json(['id' => $id]);
    }

    public function showResult($id)
    {
        $analysis = DB::table('news_analyses')->where('id', $id)->where('user_id', Auth::id())->first();
        if (!$analysis) abort(404);

        return view('user.result', compact('analysis'));
    }
}