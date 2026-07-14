<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\NewsApiService;
use Illuminate\Support\Facades\DB;

class PublicController extends Controller
{
    protected $newsService;

    public function __construct(NewsApiService $newsService)
    {
        $this->newsService = $newsService;
    }

    public function news(Request $request)
    {
        $active = $this->newsService->resolveCategory($request->query('category'));

        $news = $this->newsService
            ->getTrendingNews($active['apiCategory'], 1, $active['region'])
            ->values();

        return view('public.news', [
            'news' => $news,
            'categories' => $this->newsService->categories(),
            'active' => $active['key'],
        ]);
    }

    public function awareness()
    {
        $posts = DB::table('awareness_posts')->where('is_published', true)->orderBy('created_at', 'desc')->get();
        return view('public.awareness', compact('posts'));
    }

    public function about()
    {
        return view('public.about');
    }
}
