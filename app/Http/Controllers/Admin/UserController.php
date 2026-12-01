<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index', ['users' => User::with('roles')->orderBy('name')->paginate(25), 'roles' => Role::with('permissions')->orderBy('label')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:190'], 'email' => ['required', 'email', 'max:190', 'unique:users,email'], 'password' => ['required', 'string', 'min:12'], 'role_id' => ['required', 'exists:roles,id']]);
        $user = User::create(['name' => $data['name'], 'email' => $data['email'], 'password' => Hash::make($data['password']), 'email_verified_at' => now()]);
        $user->roles()->sync([$data['role_id']]);
        AuditLog::create(['user_id' => auth()->id(), 'action' => 'admin-user.created', 'subject_type' => User::class, 'subject_id' => $user->id, 'ip_address' => $request->ip()]);
        return back()->with('success', 'Administrator account created. Share the password securely and ask the user to change it after sign-in.');
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate(['role_id' => ['required', Rule::exists('roles', 'id')]]);
        $newRole = Role::findOrFail($data['role_id']);
        if ($user->hasRole('super-administrator') && $newRole->name !== 'super-administrator' && User::whereHas('roles', fn ($query) => $query->where('name', 'super-administrator'))->count() <= 1) {
            return back()->withErrors(['role_id' => 'At least one Super Administrator must remain assigned.']);
        }
        $user->roles()->sync([$newRole->id]);
        AuditLog::create(['user_id' => auth()->id(), 'action' => 'admin-user.role-updated', 'subject_type' => User::class, 'subject_id' => $user->id, 'metadata' => ['role' => $newRole->name], 'ip_address' => $request->ip()]);
        return back()->with('success', 'Administrator role updated.');
    }
}
