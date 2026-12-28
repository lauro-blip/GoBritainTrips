<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use App\Support\AdminRoles;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminUserController extends Controller
{
    public function index()
    {
        return view('admin.users.index', ['users' => AdminUser::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.users.form', ['user' => new AdminUser(['role' => 'editor'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['username'] = filled($data['username'] ?? null) ? trim($data['username']) : null;
        AdminUser::create($data);

        return redirect()->route('admin.users.index')->with('status', 'User added.');
    }

    public function edit(AdminUser $user)
    {
        return view('admin.users.form', ['user' => $user]);
    }

    public function update(Request $request, AdminUser $user)
    {
        $data = $request->validate($this->rules($user));
        $data['username'] = filled($data['username'] ?? null) ? trim($data['username']) : null;
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        // The last Admin cannot be demoted: nobody would be able to manage the site any more.
        if ($user->isAdmin() && $data['role'] !== 'admin' && AdminUser::where('role', 'admin')->count() <= 1) {
            return back()->withInput()->withErrors(['role' => 'This is the last Admin. Make someone else an Admin first.']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('status', 'User saved.');
    }

    public function destroy(Request $request, AdminUser $user)
    {
        if ($user->id === $request->user('admin')->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        if ($user->isAdmin() && AdminUser::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'You cannot delete the last Admin.');
        }
        $user->delete();

        return redirect()->route('admin.users.index')->with('status', 'User removed.');
    }

    private function rules(?AdminUser $user = null): array
    {
        $username = [
            'nullable', 'min:3', 'max:40', 'regex:/^[\pL\pN][\pL\pN _.\-]*$/u',
            // Case-insensitive, so "DG Lauro" and "dg lauro" cannot both exist.
            function (string $attr, $value, \Closure $fail) use ($user) {
                $q = AdminUser::whereRaw('lower(username) = ?', [mb_strtolower(trim((string) $value))]);
                if ($user) {
                    $q->where('id', '!=', $user->id);
                }
                if ($q->exists()) {
                    $fail('That username is already taken.');
                }
            },
        ];

        return [
            'name' => ['required', 'max:100'],
            'email' => ['required', 'email', $user ? Rule::unique('admin_users', 'email')->ignore($user->id) : 'unique:admin_users,email'],
            'username' => $username,
            'role' => ['required', Rule::in(AdminRoles::keys())],
            'password' => [$user ? 'nullable' : 'required', Password::min(10)],
        ];
    }
}
