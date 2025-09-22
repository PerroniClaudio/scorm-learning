<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use App\Models\UserCourseEnrollment;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    use AuthorizesRequests;

    public function dashboard(Request $request)
    {
        // Check authorization
        if (! $request->user()->hasRole('admin')) {
            abort(403, 'Accesso negato. Solo gli amministratori possono accedere a questa sezione.');
        }

        $stats = [
            'total_users' => User::count(),
            'total_courses' => Course::count(),
            'total_enrollments' => UserCourseEnrollment::count(),
            'active_courses' => Course::where('is_active', true)->count(),
            'recent_users' => User::latest()->take(5)->get(),
            'recent_courses' => Course::with('creator')->latest()->take(5)->get(),
            'recent_enrollments' => UserCourseEnrollment::with(['user', 'course'])
                ->latest()
                ->take(10)
                ->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function users(Request $request)
    {
        // Check authorization
        if (! $request->user()->hasRole('admin')) {
            abort(403, 'Accesso negato.');
        }

        $query = User::with('roles');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Role filter
        if ($request->filled('role')) {
            $query->role($request->role);
        }

        $users = $query->paginate(20)->withQueryString();
        $roles = Role::all();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function userEdit(Request $request, User $user)
    {
        // Check authorization
        if (! $request->user()->hasRole('admin')) {
            abort(403, 'Accesso negato.');
        }

        $user->load('roles');
        $roles = Role::all();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function userUpdate(Request $request, User $user)
    {
        // Check authorization
        if (! $request->user()->hasRole('admin')) {
            abort(403, 'Accesso negato.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'roles' => 'array',
            'roles.*' => 'exists:roles,name',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // Sync roles
        if ($request->has('roles')) {
            $user->syncRoles($request->roles);
        } else {
            $user->syncRoles([]);
        }

        return redirect()
            ->route('admin.users.edit', $user)
            ->with('success', 'Utente aggiornato con successo.');
    }

    public function userDestroy(Request $request, User $user)
    {
        // Check authorization
        if (! $request->user()->hasRole('admin')) {
            abort(403, 'Accesso negato.');
        }

        if ($user->id === $request->user()->id) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Non puoi eliminare il tuo account.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Utente eliminato con successo.');
    }
}
