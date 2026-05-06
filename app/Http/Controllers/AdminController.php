<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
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

        return view('admin.users', compact('users'));
    }

    public function create()
    {
        $this->checkAdminAccess();
        
        return view('admin.create-user');
    }

    public function store(Request $request)
    {
        $this->checkAdminAccess();
        
        $request->validate([
            'username' => 'required|string|min:3|max:191|unique:users',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|min:8',
            'role' => 'required|in:user,admin',
        ]);

        User::create([
            'username' => $request->input('username'),
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
            'role' => $request->input('role'),
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Пользователь успешно создан!');
    }

    public function destroy(User $user)
    {
        $this->checkAdminAccess();
        
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')->with('error', 'Нельзя удалить самого себя.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Пользователь удалён.');
    }
}