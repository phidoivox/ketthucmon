<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        // Filters
        if ($request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('username', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('id', $search)
                  ->orWhere('ip', 'like', "%$search%");
            });
        }

        if ($request->filled('role')) {
            $query->where('level', $request->role);
        }

        if ($request->status === 'active') {
            $query->where('ban', 0);
        } elseif ($request->status === 'banned') {
            $query->where('ban', 1);
        }

        $users = $query->latest()->paginate(20)->withQueryString();

        // Stats
        $stats = [
            'total' => User::count(),
            'money' => User::sum('money'),
            'active' => User::where('ban', 0)->count(),
            'banned' => User::where('ban', 1)->count(),
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    /**
     * AJAX endpoint for fetching user data
     */
    public function show(User $user)
    {
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'money' => $user->money,
                    'level' => $user->level,
                    'ban' => $user->ban,
                    'ban_reason' => $user->lydo_ban,
                ]
            ]);
        }
        return abort(404);
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        if ($request->ajax() || $request->wantsJson()) {
             $data = $request->all();

             
             // Map legacy field name if needed, but our model uses lydo_ban
             if ($request->has('ban_reason')) {
                 $data['lydo_ban'] = $request->ban_reason;
             }

             $user->update($data);
             return response()->json(['success' => true, 'message' => 'Cập nhật thành công!']);
        }

        $request->validate([
            'email' => 'required|email|unique:users,email,' . $user->id,
            'money' => 'required|numeric|min:0',
            'level' => 'required|numeric',
        ]);

        $data = $request->only(['email', 'money', 'level', 'ban', 'lydo_ban']);
        


        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Cập nhật người dùng thành công!');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Bạn không thể xóa chính mình!']);
            }
            return back()->with('error', 'Bạn không thể xóa chính mình!');
        }
        $user->delete();
        
        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Đã xóa người dùng.']);
        }
        return back()->with('success', 'Đã xóa người dùng.');
    }
}
