<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Services\NewsApiService;
use App\Services\TranslationService;
class UserDashboardController extends Controller
{
    protected $newsService;
    protected $translationService;
    public function __construct(NewsApiService $newsService, TranslationService $translationService)
    {
        $this->newsService = $newsService;
        $this->translationService = $translationService;
    }
    public function index()
    {
        $userId = Auth::id();
        $total = DB::table('news_analyses')->where('user_id', $userId)->count();
        $real = DB::table('news_analyses')->where('user_id', $userId)->where('result_status', 'real')->count();
        $fake = DB::table('news_analyses')->where('user_id', $userId)->where('result_status', 'fake')->count();
        $uncertain = DB::table('news_analyses')->where('user_id', $userId)->where('result_status', 'uncertain')->count();
        $recent = DB::table('news_analyses')->where('user_id', $userId)->orderBy('created_at', 'desc')->take(5)->get();

        $activeTab = 'general';
        $navRegion = 'international';

        return view('user.dashboard', compact('total', 'real', 'fake', 'uncertain', 'recent', 'activeTab', 'navRegion'));
    }
    public function history()
    {
        $history = DB::table('news_analyses')->where('user_id', Auth::id())->orderBy('created_at', 'desc')->paginate(10);

        $activeTab = 'general';
        $navRegion = 'international';

        return view('user.history', compact('history', 'activeTab', 'navRegion'));
    }
    public function deleteHistory($id)
    {
        DB::table('news_analyses')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->delete();
        return back()->with('success', 'History record deleted successfully.');
    }
    public function profile()
    {
        $activeTab = 'general';
        $navRegion = 'international';

        return view('user.profile', ['user' => Auth::user(), 'activeTab' => $activeTab, 'navRegion' => $navRegion]);
    }
    public function updateProfile(Request $request)
    {
        $user = User::find(Auth::id());
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);
        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();
        return back()->with('success', 'Profile updated successfully.');
    }
    public function showFeedback()
    {
        $activeTab = 'general';
        $navRegion = 'international';

        return view('user.feedback', compact('activeTab', 'navRegion'));
    }
    public function submitFeedback(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comments' => 'required|string',
        ]);
        DB::table('feedback')->insert([
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'suggestions' => $request->suggestions,
            'comments' => $request->comments,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        return back()->with('success', 'Thank you for your feedback!');
    }
    public function news(Request $request)
    {
        $lang = $request->query('lang', 'en');
        $active = $this->newsService->resolveCategory($request->query('category'));

        $articles = $this->newsService->getTrendingNews($active['apiCategory'], 1, $active['region']);
        $news = $this->translationService->translateArticles($articles, $lang)->values();

        $activeTab = $active['key'];
        $navRegion = $active['region'];

        return view('user.news', [
            'news' => $news,
            'categories' => $this->newsService->categories(),
            'active' => $active['key'],
            'lang' => $lang,
            'activeTab' => $activeTab,
            'navRegion' => $navRegion,
        ]);
    }
    public function fetchNews(Request $request)
    {
        $lang = $request->query('lang', 'en');
        $page = (int) $request->query('page', 2);
        $active = $this->newsService->resolveCategory($request->query('category'));

        $news = $this->newsService->getTrendingNews($active['apiCategory'], $page, $active['region']);
        $news = $this->translationService->translateArticles($news, $lang);

        return response()->json(['news' => $news]);
    }
    public function awareness()
    {
        $activeTab = 'general';
        $navRegion = 'international';

        return view('user.awareness', compact('activeTab', 'navRegion'));
    }
}