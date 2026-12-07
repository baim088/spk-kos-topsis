<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePasswordRequest;
use App\Http\Requests\Admin\UpdateProfilRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(Request $request): View
    {
        return view('admin.profil.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(UpdateProfilRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        return redirect()
            ->route('admin.profil.edit')
            ->with('sukses', 'Profil administrator berhasil diperbarui.');
    }

    public function editPassword(Request $request): View
    {
        return view('admin.profil.password', [
            'user' => $request->user(),
        ]);
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $request->user()->update([
            'password' => $validated['password'],
        ]);

        return redirect()
            ->route('admin.password.edit')
            ->with('sukses', 'Kata sandi administrator berhasil diperbarui.');
    }
}
