<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Http\Requests\MerchantProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('merchant.profile', ['merchant' => $request->user()->merchant]);
    }

    public function update(MerchantProfileRequest $request): RedirectResponse
    {
        $request->user()->merchant->update($request->validated());

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
