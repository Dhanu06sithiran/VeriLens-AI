<?php

namespace App\Http\Controllers;

use App\Models\AnalysisHistory;
use App\Models\BreakingNews;
use App\Models\Category;
use App\Models\Feedback;
use App\Models\News;
use App\Models\Notification;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $users = User::count();
        $analyses = AnalysisHistory::count();
        $fake = AnalysisHistory::where('result', 'Fake')->count();
        $real = AnalysisHistory::where('result', 'Real')->count();
        $feedback = Feedback::count();
        $accuracy = $analyses ? round(($real / $analyses) * 100, 2) : 0;
        return view('admin.dashboard', compact('users', 'analyses', 'fake', 'real', 'feedback', 'accuracy'));
    }

    public function users()
    {
        return view('admin.users', ['users' => User::latest()->paginate(10)]);
    }

    public function deleteUser(User $user)
    {
        $user->delete();
        return back()->with('success', 'User deleted.');
    }

    public function news()
    {
        return view('admin.news', ['news' => News::latest()->paginate(10)]);
    }

    public function storeNews(Request $request)
    {
        $data = $request->validate([
            'title' => ['required'],
            'content' => ['required'],
            'category_id' => ['required'],
            'status' => ['required'],
        ]);
        News::create($data);
        return back()->with('success', 'News saved.');
    }

    public function categories()
    {
        return view('admin.categories', ['categories' => Category::all()]);
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'unique:categories']]);
        Category::create($data);
        return back()->with('success', 'Category saved.');
    }

    public function feedback()
    {
        return view('admin.feedback', ['feedback' => Feedback::latest()->paginate(10)]);
    }

    public function deleteFeedback(Feedback $feedback)
    {
        $feedback->delete();
        return back()->with('success', 'Feedback deleted.');
    }

    public function notifications()
    {
        return view('admin.notifications', ['notifications' => Notification::latest()->paginate(10)]);
    }

    public function storeNotification(Request $request)
    {
        $data = $request->validate(['title' => ['required'], 'message' => ['required']]);
        Notification::create($data);
        return back()->with('success', 'Notification saved.');
    }

    public function breakingNews()
    {
        return view('admin.breaking', ['breaking' => BreakingNews::latest()->paginate(10)]);
    }

    public function storeBreakingNews(Request $request)
    {
        $data = $request->validate(['title' => ['required'], 'content' => ['required']]);
        BreakingNews::create($data);
        return back()->with('success', 'Breaking news saved.');
    }

    public function history()
    {
        return view('admin.history', ['history' => AnalysisHistory::latest()->paginate(10)]);
    }

    public function deleteHistory(AnalysisHistory $history)
    {
        $history->delete();
        return back()->with('success', 'History deleted.');
    }

    public function exportUsers()
    {
        $pdf = Pdf::loadView('reports.users', ['users' => User::all()]);
        return $pdf->download('users-report.pdf');
    }

    public function exportAnalyses()
    {
        $pdf = Pdf::loadView('reports.analyses', ['history' => AnalysisHistory::all()]);
        return $pdf->download('analysis-report.pdf');
    }
}
