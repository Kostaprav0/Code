<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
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
        
        $users = User::all();

        return view('admin.users.index', compact('users'));
    }

    public function update(Request $request, User $user)
    {
        $this->checkAdminAccess();
        
        $validator = Validator::make($request->all(), [
            'role' => 'required|in:employee,admin',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user->update($request->only('role'));

        return redirect()->route('admin.users.index')->with('success', 'Роль пользователя обновлена!');
    }

    public function destroy(User $user)
    {
        $this->checkAdminAccess();
        
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')->with('error', 'Нельзя удалить самого себя!');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Пользователь удалён!');
    }
}