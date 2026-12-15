<?php

namespace App\Http\Controllers;

use App\Http\Requests\AccountRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function edit(Request $request): View
    {
        return view('account.edit', ['user' => $request->user()]);
    }

    public function update(AccountRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['current_password']);

        // Password hanya diubah jika diisi
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
            $request->session()->regenerate();
        }

        $request->user()->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}