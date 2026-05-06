<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Idea;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Мидлвары определены на уровне маршрутов, конструктор не требуется

    public function index()
    {
        if (!Auth::check() || !auth()->user()->isAdmin()) {
            abort(403, 'Доступ запрещён');
        }
        
        $totalIdeas = Idea::count();
        $ideasByStatus = [
            'new' => Idea::where('status', 'new')->count(),
            'under_review' => Idea::where('status', 'under_review')->count(),
            'approved' => Idea::where('status', 'approved')->count(),
            'rejected' => Idea::where('status', 'rejected')->count(),
        ];
        $totalUsers = User::count();
        $totalComments = Comment::count();
        $totalVotes = Vote::count();

        return view('admin.dashboard', compact(
            'totalIdeas',
            'ideasByStatus',
            'totalUsers',
            'totalComments',
            'totalVotes'
        ));
    }
}
