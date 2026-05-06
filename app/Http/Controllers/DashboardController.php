<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $myIdeas = $user->ideas()->with('user')->orderBy('created_at', 'desc')->get();

        $votedIdeas = Idea::whereIn('id', function ($query) {
            $query->select('idea_id')
                ->from('votes')
                ->where('user_id', Auth::id());
        })->with('user')->get();

        return view('dashboard.index', compact('myIdeas', 'votedIdeas'));
    }
}
