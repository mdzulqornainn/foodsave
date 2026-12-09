<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Food;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $sort = $request->query('sort') === 'newest' ? 'desc' : 'asc';

        $stats = [
            'active_users' => User::where('is_admin', false)->where('is_active', true)->count(),
            'stored' => Food::where('status', 'tersimpan')->count(),
            'saved' => Food::where('status', 'terselamatkan')->count(),
            'wasted' => Food::where('status', 'terbuang')->count(),
        ];

        $users = User::where('is_admin', false)
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->orderBy('created_at', $sort)
            ->orderBy('id', $sort)
            ->paginate(6)
            ->withQueryString();

        return view('admin.dashboard', compact('stats', 'users', 'search', 'sort'));
    }

    public function show(User $user)
    {
        abort_if($user->is_admin, 404);
        $user->load(['foods' => fn ($q) => $q->orderBy('expiry_date')]);

        return view('admin.user-detail', compact('user'));
    }

    public function destroy(User $user)
    {
        abort_if($user->is_admin, 403);
        $user->delete();

        return back()->with('success', "Pengguna {$user->name} berhasil dihapus.");
    }
}
