<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // GET /users
    public function index()
    {
        return response()->json(
            User::with('provider')->paginate(15)
        );
    }

    // POST /users
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'type'     => ['required', Rule::in(['admin', 'provider', 'user'])],
            'phone'    => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'type'     => $request->type,
            'phone'    => $request->phone,
        ]);

        return response()->json($user, 201);
    }

    // GET /users/{id}
    public function show($id)
    {
        return User::with('provider')->findOrFail($id);
    }

    // PUT /users/{id}
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'     => 'sometimes|string|max:255',
            'email'    => ['sometimes','email', Rule::unique('users')->ignore($user->id)],
            'password' => 'sometimes|string|min:6',
            'type'     => ['sometimes', Rule::in(['admin', 'provider', 'user'])],
            'phone'    => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        $user->update([
            'name'     => $request->name ?? $user->name,
            'email'    => $request->email ?? $user->email,
            'type'     => $request->type ?? $user->type,
            'phone'    => $request->phone ?? $user->phone,
            'is_active' => $request->is_active ?? $user->is_active,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        return response()->json($user);
    }

    // DELETE /users/{id}
    public function destroy($id)
    {
        User::findOrFail($id)->delete();

        return response()->json(['message' => 'User deleted successfully']);
    }
}
