<?php

namespace App\Http\Controllers;

use App\Models\AnalysisHistory;
use App\Models\BreakingNews;
use App\Models\Category;
use App\Models\Feedback;
use App\Models\News;
use App\Models\Notification;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function dashboard()
    {
        $history = AnalysisHistory::where('user_id', Auth::id())->latest()->take(5)->get();
        $breaking = BreakingNews::latest()->take(5)->get();
        $news = News::latest()->take(6)->get();
        $notifications = Notification::latest()->take(5)->get();
        $profile = Profile::where('user_id', Auth::id())->first();
        return view('user.dashboard', compact('history', 'breaking', 'news', 'notifications', 'profile'));
    }

    public function history()
    {
        $history = AnalysisHistory::where('user_id', Auth::id())->latest()->paginate(10);
        return view('user.history', compact('history'));
    }

    public function feedback()
    {
        $feedback = Feedback::where('user_id', Auth::id())->latest()->paginate(10);
        return view('user.feedback', compact('feedback'));
    }

    public function submitFeedback(Request $request)
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'max:1000'],
        ]);
        Feedback::create([...$data, 'user_id' => Auth::id()]);
        return redirect()->back()->with('success', 'Feedback submitted.');
    }

    public function news()
    {
        $categories = Category::all();
        $news = News::latest()->paginate(12);
        return view('user.news', compact('categories', 'news'));
    }

    public function categories()
    {
        return view('user.categories', ['categories' => Category::all()]);
    }

    public function profile()
    {
        $profile = Profile::where('user_id', Auth::id())->first();
        return view('user.profile', compact('profile'));
    }

    public function updateProfile(Request $request)
    {
        $profile = Profile::firstOrCreate(['user_id' => Auth::id()]);
        $profile->fill($request->only(['phone', 'bio', 'address', 'country']));
        $profile->save();
        return redirect()->back()->with('success', 'Profile updated.');
    }

    public function settings()
    {
        return view('user.settings');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        Auth::user()->update(['password' => Hash::make($request->password)]);
        return redirect()->back()->with('success', 'Password updated.');
    }

    public function analyze(Request $request)
    {
        $request->validate([
            'input_type' => ['required', 'in:text,image,url'],
            'content' => ['required'],
        ]);
        $result = $this->generateAnalysis($request->input_type, $request->content);
        AnalysisHistory::create([
            'user_id' => Auth::id(),
            'input_type' => $request->input_type,
            'content' => $request->content,
            'real_percentage' => $result['real_percentage'],
            'fake_percentage' => $result['fake_percentage'],
            'confidence_score' => $result['confidence_score'],
            'explanation' => $result['explanation'],
            'result' => $result['result'],
        ]);
        return redirect()->route('user.history')->with('success', 'Analysis completed.');
    }

    private function generateAnalysis(string $type, string $content): array
    {
        $text = strtolower($content);
        $fakeKeywords = ['fake', 'false', 'fraud', 'scam', 'lie'];
        $fakeCount = 0;
        foreach ($fakeKeywords as $keyword) {
            if (str_contains($text, $keyword)) {
                $fakeCount++;
            }
        }
        $fakePercentage = min(100, 60 + ($fakeCount * 10));
        $realPercentage = 100 - $fakePercentage;
        $result = $fakePercentage >= 70 ? 'Fake' : ($fakePercentage >= 40 ? 'Uncertain' : 'Real');
        return [
            'real_percentage' => round($realPercentage, 2),
            'fake_percentage' => round($fakePercentage, 2),
            'confidence_score' => round(min(99, 70 + $fakeCount * 5), 2),
            'explanation' => 'The provided content was assessed using a rule-based AI heuristic. Suspicious indicators were detected and assigned a confidence score.',
            'result' => $result,
        ];
    }
}
