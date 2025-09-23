<?php

namespace App\Http\Controllers\Deportista;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user()->load(['team', 'category', 'role']);
        return view('deportista.profile.show', compact('user'));
    }

    public function edit()
    {
        $user = auth()->user()->load(['team', 'category']);
        return view('deportista.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'document' => ['nullable', 'string', 'max:20'],
            'birth_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'position' => ['nullable', 'string', 'max:50'],
            'jersey_number' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $user->update($request->only([
            'name', 'email', 'document', 'birth_date', 
            'address', 'phone', 'position', 'jersey_number'
        ]));

        return redirect()->route('deportista.profile.show')
            ->with('success', 'Perfil actualizado correctamente.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('deportista.profile.show')
            ->with('success', 'Contraseña actualizada correctamente.');
    }
}