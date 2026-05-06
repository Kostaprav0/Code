<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Idea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class IdeaController extends Controller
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
        
        $ideas = Idea::with('user')->get();

        return view('admin.ideas.index', compact('ideas'));
    }

    public function updateStatus(Request $request, Idea $idea)
    {
        $this->checkAdminAccess();
        
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:new,under_review,approved,rejected',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $idea->update($request->only('status'));

        return redirect()->route('admin.ideas.index')->with('success', 'Статус идеи обновлён!');
    }

    public function destroy(Idea $idea)
    {
        $this->checkAdminAccess();
        
        $idea->delete();

        return redirect()->route('admin.ideas.index')->with('success', 'Идея удалена!');
    }
}