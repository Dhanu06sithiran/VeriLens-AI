<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $usersCount = DB::table('users')->count();
        $analysesCount = DB::table('news_analyses')->count();
        $fakeCount = DB::table('news_analyses')->where('result_status', 'fake')->count();
        $realCount = DB::table('news_analyses')->where('result_status', 'real')->count();
        $uncertainCount = DB::table('news_analyses')->where('result_status', 'uncertain')->count();
        $feedbackCount = DB::table('feedback')->count();
        
        // Fetch recent activities (last 5 analyses with user info)
        $recentActivities = DB::table('news_analyses')
            ->join('users', 'news_analyses.user_id', '=', 'users.id')
            ->select('news_analyses.*', 'users.name as user_name', 'users.email as user_email')
            ->orderBy('news_analyses.created_at', 'desc')
            ->take(5)
            ->get();
        
        return view('admin.dashboard', compact(
            'usersCount', 'analysesCount', 'fakeCount', 'realCount', 'uncertainCount', 'feedbackCount', 'recentActivities'
        ));
    }

    public function users()
    {
        $users = User::paginate(10);
        return view('admin.users', compact('users'));
    }

    public function feedback()
    {
        $feedbacks = DB::table('feedback')->join('users', 'feedback.user_id', '=', 'users.id')->select('feedback.*', 'users.name as user_name', 'users.email as user_email')->paginate(10);
        return view('admin.feedback', compact('feedbacks'));
    }

    public function analyses()
    {
        $analyses = DB::table('news_analyses')
            ->join('users', 'news_analyses.user_id', '=', 'users.id')
            ->select('news_analyses.*', 'users.name as user_name', 'users.email as user_email')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.analyses', compact('analyses'));
    }
    public function showAnalysis($id)
    {
        $analysis = DB::table('news_analyses')
            ->join('users', 'news_analyses.user_id', '=', 'users.id')
            ->select('news_analyses.*', 'users.name as user_name', 'users.email as user_email')
            ->where('news_analyses.id', $id)
            ->first();

        if (!$analysis) {
            abort(404);
        }

        return view('admin.analysis_show', compact('analysis'));
    }

    public function deleteAnalysis($id)
    {
        DB::table('news_analyses')->where('id', $id)->delete();
        return redirect()->route('admin.analyses')->with('success', 'Analysis record deleted successfully.');
    }
}
