<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
use App\Services\AuditLogService;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = User::with('roles')
        ->orderByRaw("
            CASE role
                WHEN 'super_admin' THEN 1
                WHEN 'manager' THEN 2
                WHEN 'salesperson' THEN 3
                ELSE 4
            END
        ")
        ->orderBy('id', 'asc')
        ->paginate(20);

        $roles = Role::orderBy('name')->get();

        return view('admin.users.index', compact('users', 'roles'));
    }

        // Edit User Form
    public function edit($id)
    {
        $user = User::with('roles')->findOrFail($id);

        if ($user->role === 'super_admin') {
            abort(403, 'Super Admin account cannot be edited here.');
        }

        $roles = Role::whereIn('slug', [
            'manager',
            'salesperson',
        ])->orderBy('name')->get();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    // Update User
    public function update(Request $request, $id)
    {
        $user = User::with('roles')->findOrFail($id);

        // Protect Super Admin account
        if ($user->role === 'super_admin') {
            abort(403, 'Super Admin account cannot be edited here.');
        }

        // Prevent self-deactivation
        if ((int) $user->id === (int) auth()->id()
            && $request->status === 'inactive') {
            return back()->withErrors([
                'status' => 'You cannot deactivate your own account.',
            ])->withInput();
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => [
                'required',
                'string',
                'max:20',
                'unique:users,phone,' . $user->id,
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
                'unique:users,email,' . $user->id,
            ],
            'role' => ['required', 'in:manager,salesperson'],
            'status' => ['required', 'in:active,inactive'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $oldValues = [
            'name' => $user->name,
            'phone' => $user->phone,
            'email' => $user->email,
            'role' => $user->role,
            'status' => $user->status,
        ];

        DB::transaction(function () use ($user, $validated, $oldValues) {

            $role = Role::where('slug', $validated['role'])->firstOrFail();

            $user->name = $validated['name'];
            $user->phone = $validated['phone'];
            $user->email = $validated['email'] ?? null;
            $user->role = $role->slug;
            $user->status = $validated['status'];

            // Update password only when a new password is provided
            if (!empty($validated['password'])) {
                $user->password = $validated['password'];
                $user->must_change_password = true;
            }

            $user->save();

            // Sync assigned staff role
            $user->roles()->sync([
                $role->id => [
                    'assigned_by' => auth()->id(),
                ],
            ]);

            AuditLogService::log(
                'user.updated',
                'user',
                $user->id,
                'User account updated',
                $oldValues,
                [
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'email' => $user->email,
                    'role' => $user->role,
                    'status' => $user->status,
                    'password_changed' => !empty($validated['password']),
                ]
            );
        });

        return redirect()->route('admin.users')
            ->with('success', 'User updated successfully.');
    }

        // Delete User
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Prevent deleting own account
        if ((int) $user->id === (int) auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        // Protect Super Admin accounts
        if ($user->role === 'super_admin' || $user->roles()->where('slug', 'super_admin')->exists()) {
            return back()->with('error', 'Super Admin accounts cannot be deleted.');
        }

        DB::transaction(function () use ($user) {

            AuditLogService::log(
                'user.deleted',
                'user',
                $user->id,
                'User account deleted',
                [
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'email' => $user->email,
                    'role' => $user->role,
                    'status' => $user->status,
                ],
                null
            );

            $user->roles()->detach();
            $user->directPermissions()->detach();

            $user->delete();
        });

        return redirect()->route('admin.users')
            ->with('success', 'User deleted successfully.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:manager,salesperson'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($validated) {

            $role = Role::where('slug', $validated['role'])->firstOrFail();

            $user = User::create([
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'] ?? null,
                'role' => $role->slug,
                'status' => 'active',
                'password' => $validated['password'],
                'must_change_password' => true,
            ]);

            $user->roles()->attach($role->id, [
                'assigned_by' => auth()->id(),
            ]);

            AuditLogService::log(
                'user.created',
                'user',
                $user->id,
                'New staff account created',
                null,
                [
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'email' => $user->email,
                    'role' => $user->role,
                    'status' => $user->status,
                ]
            );
        });

        return redirect()->route('admin.users')
            ->with('success', 'Staff account created successfully.');
    }
}
