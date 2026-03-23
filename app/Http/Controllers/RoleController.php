<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:show-roles',   ['only' => ['index', 'show']]);
        $this->middleware('permission:create-roles', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-roles',   ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete-roles', ['only' => ['destroy']]);
    }

    public function index()
    {
        $roles = Role::withCount('users', 'permissions')->get();
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::orderBy('name')->get();
        return view('roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|min:3|max:255|unique:roles,name',
            'permissions' => 'required|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role = Role::create(['name' => $validated['name']]);
        $role->syncPermissions($validated['permissions']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Role created successfully',
                'role'    => $role->load('permissions'),
            ]);
        }

        return redirect()->route('roles.index')
            ->with('success', 'Role created successfully.');
    }

    public function show(string $id)
    {
        $role = Role::with('permissions', 'users')->findOrFail($id);
        $modalContent = view('roles.details', compact('role'))->render();
        return response()->json(['html' => $modalContent]);
    }

    public function edit(string $id)
    {
        $role = Role::with('permissions')->findOrFail($id);
        $permissions = Permission::orderBy('name')->get();
        return view('roles.edit', compact('role', 'permissions'));
    }

    public function update(Request $request, string $id)
    {
        $role = Role::findOrFail($id);

        $validated = $request->validate([
            'name'        => ['required', 'min:3', 'max:255', Rule::unique('roles')->ignore($role->id)],
            'permissions' => 'required|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role->update(['name' => $validated['name']]);
        $role->syncPermissions($validated['permissions']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Role updated successfully',
                'role'    => $role->load('permissions'),
            ]);
        }

        return redirect()->route('roles.index')
            ->with('success', 'Role updated successfully.');
    }

    public function destroy(string $id)
    {
        $role = Role::findOrFail($id);

        // Prevent deletion if users are assigned
        if ($role->users()->exists()) {
            if (request()->expectsJson()) {
                return response()->json([
                    'message' => 'Cannot delete role because it is assigned to one or more users.',
                ], 422);
            }
            return back()->with('error', 'Cannot delete role because it is assigned to one or more users.');
        }

        $role->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Role deleted successfully']);
        }

        return redirect()->route('roles.index')
            ->with('success', 'Role deleted successfully.');
    }
}