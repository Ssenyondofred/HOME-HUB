<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Title;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules\Password as PasswordRule;
class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:list-users|view-users|show-users',   ['only' => ['index', 'show']]);
        $this->middleware('permission:create-users', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-users',   ['only' => ['edit', 'update', 'toggleActive']]);
        $this->middleware('permission:delete-users', ['only' => ['destroy']]);
    }

    public function index()
    {
        $users = User::with('roles', 'title')->latest()->get();
        $roles = Role::orderBy('name')->get();

        return view('users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles    = Role::orderBy('name')->get();
        $titles   = Title::orderBy('name')->get();
        // $countries = Country::orderBy('name')->get(); // if needed

        return view('users.create', compact('roles', 'titles'));
    }


public function store(Request $request)
{
    $validated = $request->validate([
        'title_id'     => 'required|exists:titles,id',
        'first_name'   => 'required|string|min:2|max:60',
        'last_name'    => 'required|string|min:2|max:60',
        'gender'       => 'required|in:male,female,other',
        'phone'        => 'required|string|min:9|unique:users,phone',
        'email'        => 'required|email|unique:users,email',
        'date_of_birth'=> 'required|date|before_or_equal:' . now()->subYears(15)->format('Y-m-d'),
        'role'         => 'required|exists:roles,id',
        'address_line' => 'required|string|max:255',

        // Password is REQUIRED on creation
        'password'     => ['required', 'confirmed', PasswordRule::defaults()],
    ]);

    $user = User::create([
        ...$validated,
        'password'   => Hash::make($validated['password']),
        'is_active'  => true,
    ]);

    $user->roles()->sync($validated['role']);

    // Optional: send password reset link instead of showing plain password
    // Password::sendResetLink(['email' => $user->email]);

    if ($request->expectsJson()) {
        return response()->json([
            'message' => 'User created successfully',
            'user'    => $user->load('roles'),
        ]);
    }

    return redirect()->route('users.index')
        ->with('success', 'User created successfully.');
}

public function update(Request $request, User $user)
{
    $validated = $request->validate([
        'title_id'     => 'required|exists:titles,id',
        'first_name'   => 'required|string|min:2|max:60',
        'last_name'    => 'required|string|min:2|max:60',
        'gender'       => 'required|in:male,female,other',
        'phone'        => ['required', 'string', 'min:9', Rule::unique('users')->ignore($user->id)],
        'email'        => ['required', 'email', Rule::unique('users')->ignore($user->id)],
        'date_of_birth'=> 'required|date|before_or_equal:' . now()->subYears(15)->format('Y-m-d'),
        'role'         => 'required|exists:roles,id',
        'address_line' => 'nullable|string|max:255',
        'tag_line'     => 'nullable|string|max:120',

        // Password is OPTIONAL on update
        'password'     => ['nullable', 'min:8', 'confirmed', PasswordRule::defaults()],
    ]);

    // Prepare data — exclude password if not provided
    $updateData = $validated;

    if (!empty($validated['password'])) {
        $updateData['password'] = Hash::make($validated['password']);
    } else {
        // Important: do NOT overwrite password with null/empty
        unset($updateData['password']);
    }

    $user->update($updateData);

    // Always sync roles (even if not changed)
    $user->roles()->sync($validated['role']);

    if ($request->expectsJson()) {
        return response()->json([
            'message' => 'User updated successfully',
            'user'    => $user->load('roles'),
        ]);
    }

    return redirect()->route('users.index')
        ->with('success', 'User updated successfully.');
}

    public function show(User $user)
    {
        $user->load('roles', 'title');

        // if (request()->expectsJson()) {
        //     return response()->json([
        //         'html' => view('users.partials.details', compact('user'))->render()
        //     ]);
        // }

        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $user->load('roles');
        $roles  = Role::orderBy('name')->get();
        $titles = Title::orderBy('name')->get();

        return view('users.edit', compact('user', 'roles', 'titles'));
    }

    

    public function toggleActive(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'activated' : 'deactivated';

        if (request()->expectsJson()) {
            return response()->json([
                'message' => "User {$status} successfully",
                'is_active' => $user->is_active,
                'badge'     => $user->statusBadge(),
            ]);
        }

        return back()->with('success', "User {$status} successfully");
    }

   public function destroy(User $user)
{
    // Optional safety checks
    if ($user->id === auth()->id()) {
        return response()->json(['message' => 'You cannot delete yourself'], 403);
    }

    // Optional: prevent deletion of certain protected users/roles
    if ($user->hasPermission('delete-users')) {
        return response()->json(['message' => 'Cannot delete super administrators'], 403);
    }

    $user->delete();   // or $user->forceDelete() if you use soft deletes

    if (request()->expectsJson()) {
        return response()->json([
            'message' => 'User deleted successfully',
        ]);
    }

    return redirect()->route('users.index')
        ->with('success', 'User deleted successfully');
}



public function toggleStatus(User $user)
    {
        // Safety: prevent self-deactivation if it would lock you out
        if ($user->id === auth()->id() && $user->is_active) {
            if (request()->expectsJson()) {
                return response()->json(['message' => 'You cannot deactivate yourself'], 403);
            }
            return back()->with('error', 'You cannot deactivate yourself');
        }

        // Optional: prevent deactivation of super-admins or specific roles
        // if ($user->hasRole('super-admin')) { ... return forbidden ... }

        $user->is_active = !$user->is_active;
        $user->save();

        $newStatus = $user->is_active ? 'activated' : 'deactivated';

        if (request()->expectsJson()) {
            return response()->json([
                'message'   => "User has been {$newStatus}.",
                'is_active' => $user->is_active,
                // Optional: return new badge HTML if you want dynamic update
                'badge'     => $user->statusBadge(),
            ]);
        }

        return back()->with('success', "User has been {$newStatus}.");
    } 

    
    // Optional – reset password
    public function resetPassword(Request $request, User $user)
    {
        $token = Password::getRepository()->create($user);
        $user->sendPasswordResetNotification($token);

        return response()->json(['message' => 'Password reset link sent.']);
    }
}