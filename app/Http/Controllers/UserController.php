<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /**
     * List all users with optional role filter.
     */
    public function index(Request $request)
    {
        $query = User::query()
            ->withCount('createdTickets')
            ->orderBy('name');

        if (in_array((string) $request->role, User::roleValues(), true)) {
            $query->where('role', (int) $request->role);
        }

        return view('users.index', [
            'users' => $query->paginate(15)->withQueryString(),
            'roles' => User::roleLabels(),
            'role' => $request->role,
        ]);
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        return view('users.create', [
            'roles' => User::roleLabels(),
        ]);
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:users,name'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(User::roleValues())],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => (int) $data['role'],
            'password' => $data['password'],
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'User "'.$data['name'].'" created.');
    }

    /**
     * Show the form for editing a user.
     */
    public function edit(User $user)
    {
        return view('users.edit', [
            'user' => $user,
            'roles' => User::roleLabels(),
        ]);
    }

    /**
     * Update the given user.
     */
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('users', 'name')->ignore($user->id)],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(User::roleValues())],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        // Prevent administrators from accidentally locking themselves out.
        if ($user->is($request->user()) && (int) $data['role'] !== User::ROLE_ADMIN) {
            return back()
                ->withInput()
                ->withErrors(['role' => 'You cannot remove your own administrator role.']);
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role = (int) $data['role'];

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();

        return redirect()
            ->route('users.index')
            ->with('success', 'User "'.$user->name.'" updated.');
    }

    /**
     * Delete the given user.
     */
    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['user' => 'You cannot delete your own account.']);
        }

        $name = $user->name;
        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'User "'.$name.'" deleted.');
    }
}
