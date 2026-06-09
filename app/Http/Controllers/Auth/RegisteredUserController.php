<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     * $role: 'customer' atau 'petani'
     */
    public function create(string $role = 'customer'): View
    {
        if ($role === 'petani') {
            return view('auth.register-petani');
        }

        return view('auth.register-customer');
    }

    /**
     * Handle an incoming registration request.
     * $role: 'customer' atau 'petani'
     */
    public function store(Request $request, string $role = 'customer'): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:50', 'min:5'],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'ends_with:@mail.com',
                'max:50',
                'unique:' . User::class,
            ],

            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.string'   => 'Nama harus berupa teks.',
            'name.min'      => 'Nama minimal 5 huruf.',
            'name.max'      => 'Nama maksimal 50 huruf.',

            'email.required'   => 'Email wajib diisi.',
            'email.string'     => 'Email harus berupa teks.',
            'email.lowercase'  => 'Email harus huruf kecil.',
            'email.email'      => 'Format email tidak valid.',
            'email.ends_with'  => 'Email harus menggunakan @mail.com.',
            'email.max'        => 'Email maksimal 50 huruf.',
            'email.unique'     => 'Email sudah digunakan.',

            'password.required'  => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min'       => 'Password minimal 8 karakter.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        if ($role === 'petani') {
            $user->assignRole('Petani');
        } else {
            $user->assignRole('Customer');
        }

        event(new Registered($user));

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil! Silakan login.');
    }
}