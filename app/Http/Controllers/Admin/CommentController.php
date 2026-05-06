<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    private function checkAdminAccess()
    {
        if (!Auth::check() || !auth()->user()->isAdmin()) {
            abort(403, 'Доступ запрещён');
        }
    }

    public function index()
    {
        $this->checkAdminAccess();
        
        $comments = Comment::with('user', 'idea')->get();

        return view('admin.comments.index', compact('comments'));
    }

    public function destroy(Comment $comment)
    {
        $this->checkAdminAccess();
        
        $comment->delete();

        return redirect()->back()->with('success', 'Комментарий удалён!');
    }
}