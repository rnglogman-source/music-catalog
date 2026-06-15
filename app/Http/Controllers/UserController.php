<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $this->requireAdmin();
        $users = User::withCount(['albums', 'ratings'])->latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        $this->requireAdmin();
        $request->validate(['role' => 'required|in:user,admin']);
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Nevar mainīt savas tiesības.');
        }
        $user->update(['role' => $request->input('role')]);
        return back()->with('success', "Loma mainīta uz \"{$request->input('role')}\".");
    }

    public function destroy(User $user)
    {
        $this->requireAdmin();
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Nevar dzēst sevi.');
        }
        $user->delete();
        return back()->with('success', 'Lietotājs dzēsts.');
    }

    private function requireAdmin(): void
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Nepietiekamas tiesības.');
        }
    }
}