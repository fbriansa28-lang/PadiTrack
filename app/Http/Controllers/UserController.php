<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware():array
    {
        return [
            new Middleware('permission:view user', only: ['index']),
            new Middleware('permission:edit user', only: ['edit']),
            new Middleware('permission:delete user', only: ['destroy']),
        ];
    }

    public function index()
    {
        $users = User::with('roles')->paginate(10);
        return view('managemenuser.user.index', compact('users'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        if ($user->hasRole('Admin')) {
            return redirect()->route('users.index')
                ->with('error', 'Admin tidak bisa diedit!');
        }

        $roles    = Role::orderBy('name')->get();
        $hasRoles = $user->roles->pluck('id');

        return view('managemenuser.user.edit', compact('user', 'roles', 'hasRoles'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($user->hasRole('Admin')) {
            return redirect()->route('users.index')
                ->with('error', 'Admin tidak bisa diubah!');
        }

        $validator = Validator::make($request->all(), [
            'name'  => 'required|min:3',
            'email' => 'required|email|unique:users,email,' . $id . ',id',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        $user->syncRoles($request->role);

        return redirect()->route('users.index')
            ->with('success', 'User berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'User tidak ditemukan'
            ]);
        }

        if ($user->hasRole('Admin')) {
            return response()->json([
                'status'  => false,
                'message' => 'Akun tidak bisa dihapus!'
            ]);
        }

        $user->delete();

        return response()->json([
            'status'  => true,
            'message' => 'User berhasil dihapus'
        ]);
    }
}