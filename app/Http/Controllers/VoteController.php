<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use App\Models\Vote;
use Illuminate\Support\Facades\Auth;

class VoteController extends Controller
{
    public function vote(Idea $idea)
    {
        $this->authorize('vote', $idea);

        $existingVote = Vote::where('idea_id', $idea->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existingVote) {
            return redirect()->back()->with('error', 'Вы уже проголосовали за эту идею!');
        }

        Vote::create([
            'idea_id' => $idea->id,
            'user_id' => Auth::id(),
        ]);

        $idea->increment('votes_count');

        return redirect()->back()->with('success', 'Спасибо за ваш голос!');
    }
}