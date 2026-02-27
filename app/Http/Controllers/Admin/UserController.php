<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function index()
    {
        $users = User::query()
            ->whereIn('role', ['master_admin', 'ceo', 'marketing', 'pelanggan'])
            ->latest()
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        // HANYA master_admin boleh membuat ceo/marketing
        $roles = ['ceo', 'marketing'];

        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $rolesAllowed = ['ceo', 'marketing'];

        $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255','unique:users,email'],
            'password' => ['required','confirmed', Rules\Password::defaults()],
            'role' => ['required','in:'.implode(',', $rolesAllowed)],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil dibuat.');
    }
}