<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index(Request $request)
    {
        $query = User::query();
        if ($search = $request->input('search')) {
            $query->where('surname', 'like', "%$search%")
                  ->orWhere('first_name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
        }

        $users = $query->paginate(10);

        if ($request->ajax()) {
            return view('admin.users-grid', compact('users'))->render();
        }

        return view('admin.users', compact('users'));
    }

    public function delete(Request $request)
    {
        $request->validate(['id' => 'required|exists:users,id']);
        $user = User::findOrFail($request->id);

        if ($user->id === auth()->id()) {
            return response()->json(['error' => 'Cannot delete your own account.'], 403);
        }

        $user->delete();
        return response()->json(['success' => 'User deleted successfully.']);
    }

    public function toggleStatus(Request $request)
    {
        $request->validate(['id' => 'required|exists:users,id']);
        $user = User::findOrFail($request->id);

        if ($user->id === auth()->id()) {
            return response()->json(['error' => 'Cannot deactivate your own account.'], 403);
        }

        $user->active = !$user->active;
        $user->save();

        return response()->json(['success' => 'User status updated successfully.', 'active' => $user->active]);
    }
}